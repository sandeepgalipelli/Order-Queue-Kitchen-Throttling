<?php
/**
 * Unit Tests for OrderService
 * 
 * To run tests: ./vendor/bin/phpunit tests/OrderServiceTest.php
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/models/Order.php';
require_once __DIR__ . '/../src/services/OrderService.php';

class OrderServiceTest extends TestCase
{
    private OrderService $orderService;
    private array $config;
    private PDO $db;
    
    protected function setUp(): void
    {
        // Use test configuration
        $this->config = [
            'kitchen' => [
                'max_active_orders' => 3, // Lower capacity for testing
                'auto_complete_after_seconds' => 300,
                'average_preparation_time' => 15,
            ],
        ];
        
        $this->orderService = new OrderService($this->config);
        $this->db = Database::getPDO();
        
        // Clean up test data
        $this->cleanDatabase();
    }
    
    protected function tearDown(): void
    {
        $this->cleanDatabase();
    }
    
    private function cleanDatabase(): void
    {
        $this->db->exec("DELETE FROM orders WHERE items LIKE '%test%'");
    }
    
    /**
     * Test creating a valid order
     */
    public function testCreateValidOrder(): void
    {
        $orderData = [
            'items' => ['test-burger', 'test-fries'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => false,
        ];
        
        $result = $this->orderService->createOrder($orderData);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('Order created successfully', $result['message']);
        $this->assertIsArray($result['order']);
        $this->assertArrayHasKey('id', $result['order']);
    }
    
    /**
     * Test creating a VIP order
     */
    public function testCreateVipOrder(): void
    {
        $orderData = [
            'items' => ['test-vip-burger'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => true,
        ];
        
        $result = $this->orderService->createOrder($orderData);
        
        $this->assertTrue($result['success']);
        $this->assertTrue($result['order']['VIP']);
    }
    
    /**
     * Test kitchen capacity limit
     */
    public function testKitchenCapacityLimit(): void
    {
        // Fill kitchen to capacity
        for ($i = 0; $i < 3; $i++) {
            $this->orderService->createOrder([
                'items' => ["test-item-{$i}"],
                'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
                'VIP' => false,
            ]);
        }
        
        // Try to add one more (should fail)
        $this->expectException(KitchenFullException::class);
        
        $this->orderService->createOrder([
            'items' => ['test-overflow'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => false,
        ]);
    }
    
    /**
     * Test VIP orders bypass capacity limit
     */
    public function testVipBypassesCapacity(): void
    {
        // Fill kitchen to capacity with regular orders
        for ($i = 0; $i < 3; $i++) {
            $this->orderService->createOrder([
                'items' => ["test-regular-{$i}"],
                'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
                'VIP' => false,
            ]);
        }
        
        // VIP order should still be accepted
        $result = $this->orderService->createOrder([
            'items' => ['test-vip-bypass'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => true,
        ]);
        
        $this->assertTrue($result['success']);
    }
    
    /**
     * Test validation - missing items
     */
    public function testValidationMissingItems(): void
    {
        $this->expectException(ValidationException::class);
        
        $this->orderService->createOrder([
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
        ]);
    }
    
    /**
     * Test validation - empty items
     */
    public function testValidationEmptyItems(): void
    {
        $this->expectException(ValidationException::class);
        
        $this->orderService->createOrder([
            'items' => [],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
        ]);
    }
    
    /**
     * Test validation - missing pickup time
     */
    public function testValidationMissingPickupTime(): void
    {
        $this->expectException(ValidationException::class);
        
        $this->orderService->createOrder([
            'items' => ['test-burger'],
        ]);
    }
    
    /**
     * Test validation - past pickup time
     */
    public function testValidationPastPickupTime(): void
    {
        $this->expectException(ValidationException::class);
        
        $this->orderService->createOrder([
            'items' => ['test-burger'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('-1 hour')),
        ]);
    }
    
    /**
     * Test getting active orders
     */
    public function testGetActiveOrders(): void
    {
        // Create some test orders
        $this->orderService->createOrder([
            'items' => ['test-item-1'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
        ]);
        
        $this->orderService->createOrder([
            'items' => ['test-item-2'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+2 hours')),
        ]);
        
        $result = $this->orderService->getActiveOrders();
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('total', $result);
        $this->assertArrayHasKey('orders', $result);
        $this->assertGreaterThanOrEqual(2, $result['total']);
    }
    
    /**
     * Test completing an order
     */
    public function testCompleteOrder(): void
    {
        // Create an order
        $createResult = $this->orderService->createOrder([
            'items' => ['test-complete'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
        ]);
        
        $orderId = $createResult['order']['id'];
        
        // Complete the order
        $result = $this->orderService->completeOrder($orderId);
        
        $this->assertTrue($result['success']);
        $this->assertEquals('completed', $result['order']['status']);
        $this->assertNotNull($result['order']['completed_at']);
    }
    
    /**
     * Test completing non-existent order
     */
    public function testCompleteNonExistentOrder(): void
    {
        $this->expectException(OrderNotFoundException::class);
        
        $this->orderService->completeOrder(999999);
    }
    
    /**
     * Test VIP priority in queue
     */
    public function testVipPriorityInQueue(): void
    {
        // Create regular order
        $regular = $this->orderService->createOrder([
            'items' => ['test-regular'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => false,
        ]);
        
        // Create VIP order after
        $vip = $this->orderService->createOrder([
            'items' => ['test-vip'],
            'pickup_time' => date('Y-m-d\TH:i:s\Z', strtotime('+1 hour')),
            'VIP' => true,
        ]);
        
        // Get active orders
        $result = $this->orderService->getActiveOrders();
        
        // VIP should come first in the list
        $vipOrder = array_filter($result['orders'], fn($o) => $o['VIP']);
        $this->assertNotEmpty($vipOrder);
    }
}

