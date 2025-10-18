<?php
/**
 * Order Model
 */

class Order
{
    public ?int $id = null;
    public array $items = [];
    public string $pickup_time;
    public bool $is_vip = false;
    public string $status = 'active';
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $completed_at = null;
    
    private PDO $db;
    
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getPDO();
    }
    
    /**
     * Save the order to database
     */
    public function save(): bool
    {
        if ($this->id) {
            return $this->update();
        }
        
        return $this->create();
    }
    
    /**
     * Create new order
     */
    private function create(): bool
    {
        $sql = "INSERT INTO orders (items, pickup_time, is_vip, status) 
                VALUES (:items, :pickup_time, :is_vip, :status)";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            'items' => json_encode($this->items),
            'pickup_time' => $this->pickup_time,
            'is_vip' => $this->is_vip ? 1 : 0,
            'status' => $this->status,
        ]);
        
        if ($result) {
            $this->id = (int)$this->db->lastInsertId();
        }
        
        return $result;
    }
    
    /**
     * Update existing order
     */
    private function update(): bool
    {
        $sql = "UPDATE orders 
                SET items = :items, 
                    pickup_time = :pickup_time, 
                    is_vip = :is_vip, 
                    status = :status,
                    completed_at = :completed_at
                WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'items' => json_encode($this->items),
            'pickup_time' => $this->pickup_time,
            'is_vip' => $this->is_vip ? 1 : 0,
            'status' => $this->status,
            'completed_at' => $this->completed_at,
            'id' => $this->id,
        ]);
    }
    
    /**
     * Find order by ID
     */
    public static function find(int $id): ?Order
    {
        $db = Database::getPDO();
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        
        $data = $stmt->fetch();
        
        if (!$data) {
            return null;
        }
        
        return self::fromArray($data);
    }
    
    /**
     * Get all active orders
     */
    public static function getActive(): array
    {
        $db = Database::getPDO();
        $stmt = $db->query("
            SELECT * FROM orders 
            WHERE status = 'active' 
            ORDER BY is_vip DESC, created_at ASC
        ");
        
        $orders = [];
        while ($row = $stmt->fetch()) {
            $orders[] = self::fromArray($row);
        }
        
        return $orders;
    }
    
    /**
     * Count active orders (excluding VIP if specified)
     */
    public static function countActive(bool $excludeVip = false): int
    {
        $db = Database::getPDO();
        
        $sql = "SELECT COUNT(*) FROM orders WHERE status = 'active'";
        if ($excludeVip) {
            $sql .= " AND is_vip = 0";
        }
        
        return (int)$db->query($sql)->fetchColumn();
    }
    
    /**
     * Mark order as completed
     */
    public function complete(): bool
    {
        $this->status = 'completed';
        $this->completed_at = date('Y-m-d H:i:s');
        return $this->update();
    }
    
    /**
     * Create Order instance from array
     */
    public static function fromArray(array $data): Order
    {
        $order = new self();
        $order->id = (int)$data['id'];
        $order->items = json_decode($data['items'], true) ?? [];
        $order->pickup_time = $data['pickup_time'];
        $order->is_vip = (bool)$data['is_vip'];
        $order->status = $data['status'];
        $order->created_at = $data['created_at'];
        $order->updated_at = $data['updated_at'];
        $order->completed_at = $data['completed_at'];
        
        return $order;
    }
    
    /**
     * Convert order to array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'items' => $this->items,
            'pickup_time' => $this->pickup_time,
            'VIP' => $this->is_vip,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'completed_at' => $this->completed_at,
        ];
    }
    
    /**
     * Get estimated completion time for active orders
     */
    public static function getEstimatedCompletionTime(int $prepTimeMinutes = 15): ?string
    {
        $db = Database::getPDO();
        $stmt = $db->query("
            SELECT pickup_time 
            FROM orders 
            WHERE status = 'active' 
            ORDER BY pickup_time DESC 
            LIMIT 1
        ");
        
        $lastPickupTime = $stmt->fetchColumn();
        
        if (!$lastPickupTime) {
            // No active orders, return current time + prep time
            return date('Y-m-d\TH:i:s\Z', strtotime("+{$prepTimeMinutes} minutes"));
        }
        
        // Return last pickup time + prep time
        return date('Y-m-d\TH:i:s\Z', strtotime($lastPickupTime . " +{$prepTimeMinutes} minutes"));
    }
}

