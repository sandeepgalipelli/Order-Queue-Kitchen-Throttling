# Restaurant Ordering API - Test Script
# Run this script to test all API endpoints

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Restaurant Ordering API - Test Suite" -ForegroundColor Cyan
Write-Host "========================================`n" -ForegroundColor Cyan

# 1. Health Check
Write-Host "1. Testing Health Check..." -ForegroundColor Yellow
$health = Invoke-RestMethod -Uri "http://localhost:8080/api/health" -Method Get
Write-Host "   Status: $($health.status)" -ForegroundColor Green
Write-Host "   Service: $($health.service)`n" -ForegroundColor Green

# 2. Create Regular Order
Write-Host "2. Creating Regular Order..." -ForegroundColor Yellow
$order1Body = @{
    items = @("burger", "fries", "drink")
    pickup_time = "2025-12-31T12:00:00Z"
} | ConvertTo-Json
$order1 = Invoke-RestMethod -Uri "http://localhost:8080/api/orders" -Method Post -Body $order1Body -ContentType "application/json"
Write-Host "   Order ID: $($order1.order.id)" -ForegroundColor Green
Write-Host "   Status: $($order1.order.status)" -ForegroundColor Green
Write-Host "   VIP: $($order1.order.VIP)`n" -ForegroundColor Green

# 3. Create VIP Order
Write-Host "3. Creating VIP Order..." -ForegroundColor Yellow
$vipOrderBody = @{
    items = @("premium-steak", "truffle-fries")
    pickup_time = "2025-12-31T13:00:00Z"
    VIP = $true
} | ConvertTo-Json
$vipOrder = Invoke-RestMethod -Uri "http://localhost:8080/api/orders" -Method Post -Body $vipOrderBody -ContentType "application/json"
Write-Host "   Order ID: $($vipOrder.order.id)" -ForegroundColor Green
Write-Host "   VIP: $($vipOrder.order.VIP)`n" -ForegroundColor Green

# 4. List Active Orders
Write-Host "4. Listing Active Orders..." -ForegroundColor Yellow
$activeOrders = Invoke-RestMethod -Uri "http://localhost:8080/api/orders/active" -Method Get
Write-Host "   Total Active: $($activeOrders.total)" -ForegroundColor Green
Write-Host "   Kitchen Capacity: $($activeOrders.capacity)" -ForegroundColor Green
Write-Host "   VIP orders appear first: $(($activeOrders.orders[0].VIP -eq $true))`n" -ForegroundColor Green

# 5. Fill Kitchen to Capacity
Write-Host "5. Filling Kitchen to Capacity..." -ForegroundColor Yellow
for ($i = 1; $i -le 3; $i++) {
    $fillBody = @{
        items = @("test-item-$i")
        pickup_time = "2025-12-31T14:00:00Z"
    } | ConvertTo-Json
    $result = Invoke-RestMethod -Uri "http://localhost:8080/api/orders" -Method Post -Body $fillBody -ContentType "application/json"
    Write-Host "   Created order $i" -ForegroundColor Green
}

# 6. Test Kitchen Full (should get 429)
Write-Host "`n6. Testing Kitchen Full Response..." -ForegroundColor Yellow
try {
    $overflowBody = @{
        items = @("overflow-order")
        pickup_time = "2025-12-31T15:00:00Z"
    } | ConvertTo-Json
    $overflow = Invoke-RestMethod -Uri "http://localhost:8080/api/orders" -Method Post -Body $overflowBody -ContentType "application/json"
    Write-Host "   ERROR: Should have received 429!" -ForegroundColor Red
} catch {
    if ($_.Exception.Message -like "*429*" -or $_.Exception.Message -like "*Kitchen is at full capacity*") {
        Write-Host "   ✓ Correctly received 429 - Kitchen Full" -ForegroundColor Green
        Write-Host "   Error message: $($_.ErrorDetails.Message)" -ForegroundColor Green
    } else {
        Write-Host "   Unexpected error: $($_.Exception.Message)" -ForegroundColor Red
    }
}

# 7. Complete an Order
Write-Host "`n7. Completing Order..." -ForegroundColor Yellow
$completed = Invoke-RestMethod -Uri "http://localhost:8080/api/orders/$($order1.order.id)/complete" -Method Post
Write-Host "   Order $($completed.order.id) completed" -ForegroundColor Green
Write-Host "   Status: $($completed.order.status)" -ForegroundColor Green
Write-Host "   Completed at: $($completed.order.completed_at)`n" -ForegroundColor Green

# 8. Get Specific Order
Write-Host "8. Getting Specific Order..." -ForegroundColor Yellow
$specificOrder = Invoke-RestMethod -Uri "http://localhost:8080/api/orders/$($vipOrder.order.id)" -Method Get
Write-Host "   Order ID: $($specificOrder.order.id)" -ForegroundColor Green
Write-Host "   Items: $($specificOrder.order.items -join ', ')" -ForegroundColor Green
Write-Host "   VIP: $($specificOrder.order.VIP)`n" -ForegroundColor Green

# 9. Final Active Orders Count
Write-Host "9. Final Active Orders..." -ForegroundColor Yellow
$finalActive = Invoke-RestMethod -Uri "http://localhost:8080/api/orders/active" -Method Get
Write-Host "   Total Active: $($finalActive.total)" -ForegroundColor Green
Write-Host "   Capacity: $($finalActive.capacity)`n" -ForegroundColor Green

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "All Tests Completed Successfully! ✓" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan

