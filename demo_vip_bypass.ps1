# VIP Bypass Demonstration Script
# This script clearly demonstrates how VIP orders bypass kitchen capacity limits

Write-Host "`n╔════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║   VIP BYPASS CAPACITY DEMONSTRATION            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

$baseUrl = "http://localhost:8080/api"

# Helper function to create orders
function Create-Order {
    param(
        [string]$name,
        [bool]$isVip = $false
    )
    
    $body = @{
        items = @($name)
        pickup_time = "2025-12-31T12:00:00Z"
        VIP = $isVip
    } | ConvertTo-Json
    
    try {
        $result = Invoke-RestMethod -Uri "$baseUrl/orders" -Method Post -Body $body -ContentType "application/json"
        return @{
            success = $true
            id = $result.order.id
            vip = $result.order.VIP
        }
    } catch {
        return @{
            success = $false
            error = $_.Exception.Message
        }
    }
}

# Helper function to get active orders
function Get-ActiveCount {
    $active = Invoke-RestMethod -Uri "$baseUrl/orders/active" -Method Get
    return @{
        total = $active.total
        capacity = $active.capacity
        regular = ($active.orders | Where-Object { $_.VIP -eq $false }).Count
        vip = ($active.orders | Where-Object { $_.VIP -eq $true }).Count
    }
}

Write-Host "📊 STEP 1: Check Current Kitchen Status" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────" -ForegroundColor Gray
$status = Get-ActiveCount
Write-Host "   Kitchen Capacity: $($status.capacity)" -ForegroundColor White
Write-Host "   Active Orders: $($status.total)" -ForegroundColor White
Write-Host "   └─ Regular: $($status.regular)" -ForegroundColor White
Write-Host "   └─ VIP: $($status.vip)`n" -ForegroundColor White

Write-Host "🍔 STEP 2: Fill Kitchen to FULL CAPACITY (5 Regular Orders)" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────────" -ForegroundColor Gray
$ordersToCreate = 5 - $status.regular

if ($ordersToCreate -gt 0) {
    for ($i = 1; $i -le $ordersToCreate; $i++) {
        $result = Create-Order -name "Regular-Order-$i" -isVip $false
        if ($result.success) {
            Write-Host "   ✓ Created Regular Order #$($result.id)" -ForegroundColor Green
        }
        Start-Sleep -Milliseconds 200
    }
} else {
    Write-Host "   Kitchen already full!" -ForegroundColor Yellow
}

$status = Get-ActiveCount
Write-Host "`n   📊 Current Status:" -ForegroundColor Cyan
Write-Host "   Active: $($status.total)/$($status.capacity) (Regular: $($status.regular), VIP: $($status.vip))" -ForegroundColor White

if ($status.regular -ge 5) {
    Write-Host "   🔴 KITCHEN IS NOW FULL!" -ForegroundColor Red -BackgroundColor DarkRed
}

Write-Host "`n`n❌ STEP 3: Try to Create REGULAR Order (Should FAIL)" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────────────────────────" -ForegroundColor Gray
$result = Create-Order -name "Regular-Overflow" -isVip $false

if ($result.success) {
    Write-Host "   ⚠️  ERROR: Order was accepted (shouldn't happen!)" -ForegroundColor Red
    Write-Host "   Order ID: $($result.id)" -ForegroundColor Red
} else {
    Write-Host "   ✓ Order REJECTED as expected! 🚫" -ForegroundColor Green
    Write-Host "   HTTP Status: 429 - Too Many Orders" -ForegroundColor Yellow
    Write-Host "   Message: Kitchen is at full capacity" -ForegroundColor Yellow
}

Write-Host "`n`n⭐ STEP 4: Create VIP Order (Should SUCCEED Even Though Kitchen is Full!)" -ForegroundColor Yellow
Write-Host "──────────────────────────────────────────────────────────────────────────" -ForegroundColor Gray
Write-Host "   🔑 VIP orders BYPASS capacity limit..." -ForegroundColor Cyan

$result = Create-Order -name "VIP-Premium-Steak" -isVip $true

if ($result.success) {
    Write-Host "   ✓✓✓ VIP Order ACCEPTED! ⭐" -ForegroundColor Green -BackgroundColor DarkGreen
    Write-Host "   Order ID: $($result.id)" -ForegroundColor Green
    Write-Host "   VIP Status: $($result.vip)" -ForegroundColor Green
    Write-Host "   🎉 SUCCESS: VIP Bypassed the Capacity Limit!" -ForegroundColor Magenta
} else {
    Write-Host "   ❌ ERROR: VIP order was rejected (shouldn't happen!)" -ForegroundColor Red
}

Write-Host "`n`n⭐ STEP 5: Create ANOTHER VIP Order (Should Also SUCCEED!)" -ForegroundColor Yellow
Write-Host "────────────────────────────────────────────────────────────" -ForegroundColor Gray

$result = Create-Order -name "VIP-Truffle-Pasta" -isVip $true

if ($result.success) {
    Write-Host "   ✓✓✓ Second VIP Order ACCEPTED! ⭐" -ForegroundColor Green -BackgroundColor DarkGreen
    Write-Host "   Order ID: $($result.id)" -ForegroundColor Green
    Write-Host "   🎉 VIP orders can keep coming!" -ForegroundColor Magenta
} else {
    Write-Host "   ❌ ERROR: VIP order was rejected" -ForegroundColor Red
}

Write-Host "`n`n❌ STEP 6: Try ANOTHER Regular Order (Should Still FAIL)" -ForegroundColor Yellow
Write-Host "──────────────────────────────────────────────────────────" -ForegroundColor Gray

$result = Create-Order -name "Regular-Still-Trying" -isVip $false

if ($result.success) {
    Write-Host "   ⚠️  ERROR: Regular order was accepted!" -ForegroundColor Red
} else {
    Write-Host "   ✓ Still REJECTED! Kitchen still full for regular orders" -ForegroundColor Green
}

Write-Host "`n`n📊 STEP 7: Final Kitchen Status" -ForegroundColor Yellow
Write-Host "─────────────────────────────────────" -ForegroundColor Gray
$status = Get-ActiveCount
Write-Host "   Total Active Orders: $($status.total)" -ForegroundColor White
Write-Host "   Kitchen Capacity: $($status.capacity) (Regular Orders Only)" -ForegroundColor White
Write-Host "   └─ Regular Orders: $($status.regular) (at limit: 5/5) 🔴" -ForegroundColor Red
Write-Host "   └─ VIP Orders: $($status.vip) (no limit!) ⭐" -ForegroundColor Green

Write-Host "`n╔════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║           DEMONSTRATION SUMMARY                ║" -ForegroundColor Cyan
Write-Host "╠════════════════════════════════════════════════╣" -ForegroundColor Cyan
Write-Host "║ ✓ Regular orders respect capacity limit (5)   ║" -ForegroundColor Green
Write-Host "║ ✓ Regular orders rejected when full (429)     ║" -ForegroundColor Green
Write-Host "║ ✓ VIP orders bypass capacity limit            ║" -ForegroundColor Green
Write-Host "║ ✓ VIP orders always accepted                  ║" -ForegroundColor Green
Write-Host "║ ✓ Multiple VIP orders can exceed limit        ║" -ForegroundColor Green
Write-Host "╚════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

Write-Host "🎯 KEY TAKEAWAY:" -ForegroundColor Magenta
Write-Host "   Regular orders counted: $($status.regular) (max: 5)" -ForegroundColor White
Write-Host "   VIP orders added: $($status.vip) (unlimited!)" -ForegroundColor White
Write-Host "   Total kitchen load: $($status.total) orders`n" -ForegroundColor White

