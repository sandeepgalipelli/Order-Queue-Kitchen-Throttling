<?php
/**
 * Order Service - Business Logic
 */

class OrderService
{
    private array $config;
    
    public function __construct(array $config)
    {
        $this->config = $config;
    }
    
    /**
     * Create a new order
     * 
     * @throws Exception
     */
    public function createOrder(array $data): array
    {
        // Validate input
        $this->validateOrderData($data);
        
        $isVip = $data['VIP'] ?? false;
        
        // Check kitchen capacity (VIP orders bypass this check)
        if (!$isVip && !$this->hasKitchenCapacity()) {
            $nextAvailable = $this->suggestNextPickupTime();
            
            throw new KitchenFullException(
                'Kitchen is at full capacity',
                ['next_available_time' => $nextAvailable]
            );
        }
        
        // Create order
        $order = new Order();
        $order->items = $data['items'];
        $order->pickup_time = $this->formatPickupTime($data['pickup_time']);
        $order->is_vip = $isVip;
        $order->status = 'active';
        
        if (!$order->save()) {
            throw new Exception('Failed to create order');
        }
        
        return [
            'success' => true,
            'order' => $order->toArray(),
            'message' => 'Order created successfully',
        ];
    }
    
    /**
     * Get all active orders (with VIP priority)
     */
    public function getActiveOrders(): array
    {
        $orders = Order::getActive();
        
        return [
            'total' => count($orders),
            'capacity' => $this->config['kitchen']['max_active_orders'],
            'orders' => array_map(fn($order) => $order->toArray(), $orders),
        ];
    }
    
    /**
     * Complete an order
     * 
     * @throws Exception
     */
    public function completeOrder(int $orderId): array
    {
        $order = Order::find($orderId);
        
        if (!$order) {
            throw new OrderNotFoundException('Order not found');
        }
        
        if ($order->status === 'completed') {
            return [
                'success' => true,
                'message' => 'Order already completed',
                'order' => $order->toArray(),
            ];
        }
        
        $order->complete();
        
        return [
            'success' => true,
            'message' => 'Order completed successfully',
            'order' => $order->toArray(),
        ];
    }
    
    /**
     * Check if kitchen has capacity for more orders
     */
    private function hasKitchenCapacity(): bool
    {
        $activeCount = Order::countActive(excludeVip: true);
        $maxCapacity = $this->config['kitchen']['max_active_orders'];
        
        return $activeCount < $maxCapacity;
    }
    
    /**
     * Suggest next available pickup time
     */
    private function suggestNextPickupTime(): string
    {
        $prepTime = $this->config['kitchen']['average_preparation_time'];
        return Order::getEstimatedCompletionTime($prepTime);
    }
    
    /**
     * Validate order data
     * 
     * @throws Exception
     */
    private function validateOrderData(array $data): void
    {
        if (empty($data['items']) || !is_array($data['items'])) {
            throw new ValidationException('Items are required and must be an array');
        }
        
        if (empty($data['pickup_time'])) {
            throw new ValidationException('Pickup time is required');
        }
        
        // Validate pickup time format
        $timestamp = strtotime($data['pickup_time']);
        if ($timestamp === false) {
            throw new ValidationException('Invalid pickup time format. Use ISO 8601 format');
        }
        
        // Check if pickup time is in the future
        if ($timestamp < time()) {
            throw new ValidationException('Pickup time must be in the future');
        }
    }
    
    /**
     * Format pickup time to MySQL datetime format
     */
    private function formatPickupTime(string $pickupTime): string
    {
        $timestamp = strtotime($pickupTime);
        return date('Y-m-d H:i:s', $timestamp);
    }
    
    /**
     * Auto-complete old orders (for background processing)
     */
    public function autoCompleteOldOrders(): int
    {
        $seconds = $this->config['kitchen']['auto_complete_after_seconds'];
        $cutoffTime = date('Y-m-d H:i:s', time() - $seconds);
        
        $db = Database::getPDO();
        $stmt = $db->prepare("
            UPDATE orders 
            SET status = 'completed', 
                completed_at = NOW() 
            WHERE status = 'active' 
            AND created_at < ?
        ");
        
        $stmt->execute([$cutoffTime]);
        
        return $stmt->rowCount();
    }
}

/**
 * Custom Exceptions
 */
class KitchenFullException extends Exception
{
    private array $details;
    
    public function __construct(string $message, array $details = [])
    {
        parent::__construct($message);
        $this->details = $details;
    }
    
    public function getDetails(): array
    {
        return $this->details;
    }
}

class OrderNotFoundException extends Exception {}

class ValidationException extends Exception {}

