# Restaurant Ordering API Documentation

## Overview

This is a RESTful API for managing restaurant orders with kitchen capacity management and VIP priority support.

**Base URL:** `http://localhost:8080/api`

**Version:** 1.0.0

---

## Table of Contents

1. [API Endpoints](#api-endpoints)
2. [Business Rules](#business-rules)
3. [Data Models](#data-models)
4. [Error Handling](#error-handling)
5. [Examples](#examples)

---

## API Endpoints

### 1. Health Check

Check if the API is running.

**Endpoint:** `GET /health`

**Response:**
```json
{
  "status": "ok",
  "timestamp": "2025-09-26T12:00:00Z",
  "service": "Restaurant Ordering API"
}
```

---

### 2. Create Order

Create a new order. VIP orders bypass kitchen capacity limits.

**Endpoint:** `POST /orders`

**Request Headers:**
```
Content-Type: application/json
```

**Request Body:**
```json
{
  "items": ["burger", "fries", "drink"],
  "pickup_time": "2025-09-26T12:30:00Z",
  "VIP": false
}
```

**Field Descriptions:**

| Field | Type | Required | Description |
|-------|------|----------|-------------|
| items | array | Yes | Array of item names |
| pickup_time | string | Yes | ISO 8601 datetime (must be future) |
| VIP | boolean | No | VIP status (default: false) |

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Order created successfully",
  "order": {
    "id": 123,
    "items": ["burger", "fries", "drink"],
    "pickup_time": "2025-09-26 12:30:00",
    "VIP": false,
    "status": "active",
    "created_at": "2025-09-26 11:00:00",
    "updated_at": "2025-09-26 11:00:00",
    "completed_at": null
  }
}
```

**Error Response (429 Too Many Orders):**
```json
{
  "error": true,
  "message": "Kitchen is at full capacity",
  "details": {
    "next_available_time": "2025-09-26T12:45:00Z"
  }
}
```

**Error Response (400 Bad Request):**
```json
{
  "error": true,
  "message": "Items are required and must be an array"
}
```

---

### 3. List Active Orders

Get all currently active orders (being prepared). Orders are sorted with VIP orders first.

**Endpoint:** `GET /orders/active`

**Response (200 OK):**
```json
{
  "total": 3,
  "capacity": 5,
  "orders": [
    {
      "id": 124,
      "items": ["premium-burger"],
      "pickup_time": "2025-09-26 12:45:00",
      "VIP": true,
      "status": "active",
      "created_at": "2025-09-26 11:15:00",
      "updated_at": "2025-09-26 11:15:00",
      "completed_at": null
    },
    {
      "id": 123,
      "items": ["burger", "fries"],
      "pickup_time": "2025-09-26 12:30:00",
      "VIP": false,
      "status": "active",
      "created_at": "2025-09-26 11:00:00",
      "updated_at": "2025-09-26 11:00:00",
      "completed_at": null
    }
  ]
}
```

---

### 4. Get Order by ID

Retrieve a specific order by its ID.

**Endpoint:** `GET /orders/{id}`

**Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| id | integer | Order ID |

**Success Response (200 OK):**
```json
{
  "success": true,
  "order": {
    "id": 123,
    "items": ["burger", "fries"],
    "pickup_time": "2025-09-26 12:30:00",
    "VIP": false,
    "status": "active",
    "created_at": "2025-09-26 11:00:00",
    "updated_at": "2025-09-26 11:00:00",
    "completed_at": null
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "error": true,
  "message": "Order not found"
}
```

---

### 5. Complete Order

Mark an order as completed and free up kitchen capacity.

**Endpoint:** `POST /orders/{id}/complete`

**Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| id | integer | Order ID |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Order completed successfully",
  "order": {
    "id": 123,
    "items": ["burger", "fries"],
    "pickup_time": "2025-09-26 12:30:00",
    "VIP": false,
    "status": "completed",
    "created_at": "2025-09-26 11:00:00",
    "updated_at": "2025-09-26 12:30:00",
    "completed_at": "2025-09-26 12:30:00"
  }
}
```

**Error Response (404 Not Found):**
```json
{
  "error": true,
  "message": "Order not found"
}
```

---

## Business Rules

### Kitchen Capacity

- **Default Capacity:** 5 active orders (configurable via `KITCHEN_CAPACITY` environment variable)
- **Active Order:** An order with status "active"
- **Capacity Check:** Only applies to non-VIP orders
- **VIP Bypass:** VIP orders always bypass capacity limits

### Order Status Flow

```
Created → Active → Completed
```

- **active:** Order is being prepared
- **completed:** Order is ready/picked up

### VIP Priority

- VIP orders bypass kitchen capacity limits
- VIP orders appear first in the active orders list
- VIP orders are prioritized in processing queue

### Pickup Time Validation

- Must be in ISO 8601 format
- Must be in the future
- System suggests next available time if kitchen is full

### Auto-Completion

- Orders can be auto-completed after a configured time period
- Run `php src/cron.php` to trigger auto-completion
- Default: 5 minutes (300 seconds)

---

## Data Models

### Order Object

```json
{
  "id": 123,
  "items": ["item1", "item2"],
  "pickup_time": "2025-09-26 12:30:00",
  "VIP": false,
  "status": "active",
  "created_at": "2025-09-26 11:00:00",
  "updated_at": "2025-09-26 11:00:00",
  "completed_at": null
}
```

**Field Types:**

| Field | Type | Values | Description |
|-------|------|--------|-------------|
| id | integer | - | Unique order identifier |
| items | array | - | List of ordered items |
| pickup_time | string | datetime | When order should be ready |
| VIP | boolean | true/false | VIP status |
| status | string | active, completed, cancelled | Current order status |
| created_at | string | datetime | Order creation time |
| updated_at | string | datetime | Last update time |
| completed_at | string/null | datetime | Completion time (null if not completed) |

---

## Error Handling

### HTTP Status Codes

| Code | Description | When |
|------|-------------|------|
| 200 | OK | Successful GET/POST |
| 201 | Created | Order successfully created |
| 400 | Bad Request | Invalid input data |
| 404 | Not Found | Resource not found |
| 429 | Too Many Orders | Kitchen at capacity |
| 500 | Internal Server Error | Server error |

### Error Response Format

All errors follow this format:

```json
{
  "error": true,
  "message": "Human-readable error message",
  "details": {
    "additional": "context"
  }
}
```

---

## Examples

### Example 1: Create Regular Order

**Request:**
```bash
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "items": ["cheeseburger", "fries", "cola"],
    "pickup_time": "2025-09-26T13:00:00Z"
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Order created successfully",
  "order": {
    "id": 1,
    "items": ["cheeseburger", "fries", "cola"],
    "pickup_time": "2025-09-26 13:00:00",
    "VIP": false,
    "status": "active",
    "created_at": "2025-09-26 12:00:00",
    "updated_at": "2025-09-26 12:00:00",
    "completed_at": null
  }
}
```

---

### Example 2: Create VIP Order

**Request:**
```bash
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "items": ["premium-steak", "truffle-fries"],
    "pickup_time": "2025-09-26T13:30:00Z",
    "VIP": true
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Order created successfully",
  "order": {
    "id": 2,
    "items": ["premium-steak", "truffle-fries"],
    "pickup_time": "2025-09-26 13:30:00",
    "VIP": true,
    "status": "active",
    "created_at": "2025-09-26 12:05:00",
    "updated_at": "2025-09-26 12:05:00",
    "completed_at": null
  }
}
```

---

### Example 3: Kitchen at Capacity

**Request:**
```bash
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "items": ["burger"],
    "pickup_time": "2025-09-26T13:45:00Z"
  }'
```

**Response (429):**
```json
{
  "error": true,
  "message": "Kitchen is at full capacity",
  "details": {
    "next_available_time": "2025-09-26T14:00:00Z"
  }
}
```

---

### Example 4: List Active Orders

**Request:**
```bash
curl http://localhost:8080/api/orders/active
```

**Response:**
```json
{
  "total": 2,
  "capacity": 5,
  "orders": [
    {
      "id": 2,
      "items": ["premium-steak", "truffle-fries"],
      "pickup_time": "2025-09-26 13:30:00",
      "VIP": true,
      "status": "active",
      "created_at": "2025-09-26 12:05:00",
      "updated_at": "2025-09-26 12:05:00",
      "completed_at": null
    },
    {
      "id": 1,
      "items": ["cheeseburger", "fries", "cola"],
      "pickup_time": "2025-09-26 13:00:00",
      "VIP": false,
      "status": "active",
      "created_at": "2025-09-26 12:00:00",
      "updated_at": "2025-09-26 12:00:00",
      "completed_at": null
    }
  ]
}
```

---

### Example 5: Complete Order

**Request:**
```bash
curl -X POST http://localhost:8080/api/orders/1/complete
```

**Response:**
```json
{
  "success": true,
  "message": "Order completed successfully",
  "order": {
    "id": 1,
    "items": ["cheeseburger", "fries", "cola"],
    "pickup_time": "2025-09-26 13:00:00",
    "VIP": false,
    "status": "completed",
    "created_at": "2025-09-26 12:00:00",
    "updated_at": "2025-09-26 13:00:15",
    "completed_at": "2025-09-26 13:00:15"
  }
}
```

---

### Example 6: Get Specific Order

**Request:**
```bash
curl http://localhost:8080/api/orders/2
```

**Response:**
```json
{
  "success": true,
  "order": {
    "id": 2,
    "items": ["premium-steak", "truffle-fries"],
    "pickup_time": "2025-09-26 13:30:00",
    "VIP": true,
    "status": "active",
    "created_at": "2025-09-26 12:05:00",
    "updated_at": "2025-09-26 12:05:00",
    "completed_at": null
  }
}
```

---

## Configuration

### Environment Variables

Configure the API behavior using these environment variables in `.env`:

```env
# Database
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=myapp
DB_USERNAME=root
DB_PASSWORD=root_password

# Kitchen Configuration
KITCHEN_CAPACITY=5
AUTO_COMPLETE_SECONDS=300
```

### Kitchen Configuration

| Variable | Default | Description |
|----------|---------|-------------|
| KITCHEN_CAPACITY | 5 | Maximum active orders |
| AUTO_COMPLETE_SECONDS | 300 | Auto-complete orders after (seconds) |

---

## Testing

### Running Unit Tests

```bash
# Install dependencies
docker exec -it php-apache-app composer install

# Run all tests
docker exec -it php-apache-app composer test

# Run specific test
docker exec -it php-apache-app ./vendor/bin/phpunit tests/OrderServiceTest.php
```

### Manual Testing with cURL

```bash
# Health check
curl http://localhost:8080/api/health

# Create order
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{"items":["burger"],"pickup_time":"2025-12-31T12:00:00Z"}'

# List active orders
curl http://localhost:8080/api/orders/active

# Complete order
curl -X POST http://localhost:8080/api/orders/1/complete
```

---

## Background Processing

### Auto-Complete Cron Job

To automatically complete old orders, set up a cron job:

```bash
# Run every minute
* * * * * docker exec php-apache-app php /var/www/html/cron.php
```

Or run manually:
```bash
docker exec -it php-apache-app php /var/www/html/cron.php
```

---

## Support

For issues or questions, please refer to the main README.md file.

