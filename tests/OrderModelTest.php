<?php
/**
 * Unit Tests for Order Model
 * 
 * To run tests: ./vendor/bin/phpunit tests/OrderModelTest.php
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/models/Order.php';

class OrderModelTest extends TestCase
{
    private PDO $db;
    
    protected function setUp(): void
    {
        $this->db = Database::getPDO();
        $this->cleanDatabase();
    }
    
    protected function tearDown(): void
    {
        $this->cleanDatabase();
    }
    
    private function cleanDatabase(): void
    {
        $this->db->exec("DELETE FROM orders WHERE items LIKE '%test-model%'");
    }
    
    /**
     * Test creating and saving an order
     */
    public function testCreateOrder(): void
    {
        $order = new Order();
        $order->items = ['test-model-burger', 'test-model-fries'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->is_vip = false;
        
        $result = $order->save();
        
        $this->assertTrue($result);
        $this->assertNotNull($order->id);
        $this->assertGreaterThan(0, $order->id);
    }
    
    /**
     * Test finding an order by ID
     */
    public function testFindOrder(): void
    {
        // Create an order
        $order = new Order();
        $order->items = ['test-model-find'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->save();
        
        $orderId = $order->id;
        
        // Find the order
        $found = Order::find($orderId);
        
        $this->assertNotNull($found);
        $this->assertEquals($orderId, $found->id);
        $this->assertEquals(['test-model-find'], $found->items);
    }
    
    /**
     * Test find returns null for non-existent order
     */
    public function testFindNonExistent(): void
    {
        $order = Order::find(999999);
        $this->assertNull($order);
    }
    
    /**
     * Test getting active orders
     */
    public function testGetActiveOrders(): void
    {
        // Create active order
        $order1 = new Order();
        $order1->items = ['test-model-active-1'];
        $order1->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order1->status = 'active';
        $order1->save();
        
        // Create completed order
        $order2 = new Order();
        $order2->items = ['test-model-completed'];
        $order2->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order2->status = 'completed';
        $order2->save();
        
        $activeOrders = Order::getActive();
        
        $this->assertIsArray($activeOrders);
        
        // Check that only active orders are returned
        foreach ($activeOrders as $order) {
            $this->assertEquals('active', $order->status);
        }
    }
    
    /**
     * Test counting active orders
     */
    public function testCountActiveOrders(): void
    {
        $initialCount = Order::countActive();
        
        // Create two active orders
        $order1 = new Order();
        $order1->items = ['test-model-count-1'];
        $order1->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order1->save();
        
        $order2 = new Order();
        $order2->items = ['test-model-count-2'];
        $order2->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order2->save();
        
        $newCount = Order::countActive();
        
        $this->assertEquals($initialCount + 2, $newCount);
    }
    
    /**
     * Test completing an order
     */
    public function testCompleteOrder(): void
    {
        $order = new Order();
        $order->items = ['test-model-complete'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->save();
        
        $this->assertEquals('active', $order->status);
        
        $order->complete();
        
        $this->assertEquals('completed', $order->status);
        $this->assertNotNull($order->completed_at);
    }
    
    /**
     * Test updating an order
     */
    public function testUpdateOrder(): void
    {
        $order = new Order();
        $order->items = ['test-model-update'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->save();
        
        $orderId = $order->id;
        
        // Update items
        $order->items = ['test-model-updated', 'extra-item'];
        $order->save();
        
        // Fetch again
        $updated = Order::find($orderId);
        
        $this->assertEquals(['test-model-updated', 'extra-item'], $updated->items);
    }
    
    /**
     * Test VIP flag
     */
    public function testVipFlag(): void
    {
        $order = new Order();
        $order->items = ['test-model-vip'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->is_vip = true;
        $order->save();
        
        $found = Order::find($order->id);
        
        $this->assertTrue($found->is_vip);
    }
    
    /**
     * Test toArray method
     */
    public function testToArray(): void
    {
        $order = new Order();
        $order->items = ['test-model-array'];
        $order->pickup_time = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $order->is_vip = true;
        $order->save();
        
        $array = $order->toArray();
        
        $this->assertIsArray($array);
        $this->assertArrayHasKey('id', $array);
        $this->assertArrayHasKey('items', $array);
        $this->assertArrayHasKey('pickup_time', $array);
        $this->assertArrayHasKey('VIP', $array);
        $this->assertArrayHasKey('status', $array);
        $this->assertTrue($array['VIP']);
    }
}

