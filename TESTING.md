# Testing Guide

## Running Tests

### Automated Test Script

Run the PowerShell test script to test all endpoints:

```powershell
.\test_api.ps1
```

This will test:
- Health check
- Creating regular orders
- Creating VIP orders
- Listing active orders
- Kitchen capacity enforcement
- Completing orders
- And more!

### Unit Tests

Run PHPUnit tests inside the container:

```bash
# Run all tests
docker exec php-apache-app composer test

# Run specific test file
docker exec php-apache-app ./vendor/bin/phpunit tests/OrderServiceTest.php
docker exec php-apache-app ./vendor/bin/phpunit tests/OrderModelTest.php

# Run with coverage (requires xdebug)
docker exec php-apache-app composer test-coverage
```

### Manual Testing with cURL

#### Health Check
```bash
curl http://localhost:8080/api/health
```

#### Create Regular Order
```bash
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "items": ["burger", "fries"],
    "pickup_time": "2025-12-31T12:00:00Z"
  }'
```

#### Create VIP Order
```bash
curl -X POST http://localhost:8080/api/orders \
  -H "Content-Type: application/json" \
  -d '{
    "items": ["premium-steak"],
    "pickup_time": "2025-12-31T13:00:00Z",
    "VIP": true
  }'
```

#### List Active Orders
```bash
curl http://localhost:8080/api/orders/active
```

#### Complete Order
```bash
curl -X POST http://localhost:8080/api/orders/1/complete
```

#### Get Specific Order
```bash
curl http://localhost:8080/api/orders/1
```

### Testing Kitchen Capacity

1. Create 5 regular orders (fills kitchen)
2. Try to create a 6th regular order
3. Should receive 429 response with next_available_time
4. VIP orders should still go through

### Testing Auto-Complete

Run the cron job manually:

```bash
docker exec php-apache-app php cron.php
```

This will auto-complete orders older than the configured time (default: 5 minutes).

## Test Data Files

Sample JSON files for testing:

**test_order.json:**
```json
{
  "items": ["burger", "fries", "drink"],
  "pickup_time": "2025-12-31T12:00:00Z"
}
```

**test_vip_order.json:**
```json
{
  "items": ["premium-steak", "truffle-fries"],
  "pickup_time": "2025-12-31T13:00:00Z",
  "VIP": true
}
```

## Expected Responses

### Success (201 Created)
```json
{
  "success": true,
  "message": "Order created successfully",
  "order": {
    "id": 1,
    "items": ["burger", "fries"],
    "pickup_time": "2025-12-31 12:00:00",
    "VIP": false,
    "status": "active",
    "created_at": "2025-10-18 11:00:00",
    "updated_at": "2025-10-18 11:00:00",
    "completed_at": null
  }
}
```

### Kitchen Full (429)
```json
{
  "error": true,
  "message": "Kitchen is at full capacity",
  "details": {
    "next_available_time": "2025-12-31T12:15:00Z"
  }
}
```

### Validation Error (400)
```json
{
  "error": true,
  "message": "Items are required and must be an array"
}
```

### Not Found (404)
```json
{
  "error": true,
  "message": "Order not found"
}
```

## Troubleshooting Tests

### Tests Fail with Database Error
```bash
# Check if orders table exists
docker exec mysql-db mysql -uroot -proot_password myapp -e "SHOW TABLES;"

# Recreate the table if needed
Get-Content init.sql | docker exec -i mysql-db mysql -uroot -proot_password myapp
```

### PHPUnit Not Found
```bash
# Install composer dependencies
docker exec php-apache-app composer install
```

### API Returns 404
- Check that containers are running: `docker-compose ps`
- Check Apache is serving files: `curl http://localhost:8080`
- Check .htaccess is working: `docker exec php-apache-app cat /var/www/html/.htaccess`

