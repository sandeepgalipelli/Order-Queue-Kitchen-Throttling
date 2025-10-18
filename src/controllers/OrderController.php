<?php
/**
 * Order Controller - API Endpoints
 */

class OrderController
{
    private OrderService $orderService;
    
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    
    /**
     * POST /orders
     * Create a new order
     */
    public function create(): void
    {
        try {
            $data = Router::getJsonInput();
            
            if (!$data) {
                Router::sendError(400, 'Request body is required');
            }
            
            $result = $this->orderService->createOrder($data);
            
            Router::sendJson($result, 201);
            
        } catch (ValidationException $e) {
            Router::sendError(400, $e->getMessage());
            
        } catch (KitchenFullException $e) {
            Router::sendError(429, $e->getMessage(), $e->getDetails());
            
        } catch (Exception $e) {
            Router::sendError(500, 'Internal server error: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /orders/active
     * List all active orders
     */
    public function listActive(): void
    {
        try {
            $result = $this->orderService->getActiveOrders();
            Router::sendJson($result);
            
        } catch (Exception $e) {
            Router::sendError(500, 'Internal server error: ' . $e->getMessage());
        }
    }
    
    /**
     * POST /orders/{id}/complete
     * Mark order as completed
     */
    public function complete(string $id): void
    {
        try {
            if (!is_numeric($id)) {
                Router::sendError(400, 'Invalid order ID');
            }
            
            $result = $this->orderService->completeOrder((int)$id);
            Router::sendJson($result);
            
        } catch (OrderNotFoundException $e) {
            Router::sendError(404, $e->getMessage());
            
        } catch (Exception $e) {
            Router::sendError(500, 'Internal server error: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /orders/{id}
     * Get specific order (bonus feature)
     */
    public function show(string $id): void
    {
        try {
            if (!is_numeric($id)) {
                Router::sendError(400, 'Invalid order ID');
            }
            
            $order = Order::find((int)$id);
            
            if (!$order) {
                Router::sendError(404, 'Order not found');
            }
            
            Router::sendJson([
                'success' => true,
                'order' => $order->toArray(),
            ]);
            
        } catch (Exception $e) {
            Router::sendError(500, 'Internal server error: ' . $e->getMessage());
        }
    }
    
    /**
     * GET /health
     * Health check endpoint
     */
    public function health(): void
    {
        Router::sendJson([
            'status' => 'ok',
            'timestamp' => date('Y-m-d\TH:i:s\Z'),
            'service' => 'Restaurant Ordering API',
        ]);
    }
}

