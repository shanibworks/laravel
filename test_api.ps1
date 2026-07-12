# Test Script for Laravel API
$baseUrl = "http://127.0.0.1:8000/api/v1"
$token = ""

Write-Host "=== 1. Testing GET /api/v1/home ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/home" -Method GET -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 2. Testing POST /api/v1/auth/register ===" -ForegroundColor Cyan
$body = @{
    name = "Test User"
    email = "testuser@example.com"
    password = "password123"
    password_confirmation = "password123"
    phone = "1234567890"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/register" -Method POST -Body $body -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
    $data = $response.Content | ConvertFrom-Json
    $token = $data.data.token
    Write-Host "TOKEN: $token" -ForegroundColor Yellow
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
    $stream = $_.Exception.Response.GetResponseStream()
    $reader = New-Object System.IO.StreamReader($stream)
    Write-Host $reader.ReadToEnd() -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 3. Testing POST /api/v1/auth/login ===" -ForegroundColor Cyan
$body = @{
    email = "testuser@example.com"
    password = "password123"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/login" -Method POST -Body $body -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
    $data = $response.Content | ConvertFrom-Json
    $token = $data.data.token
    Write-Host "TOKEN: $token" -ForegroundColor Yellow
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
    $stream = $_.Exception.Response.GetResponseStream()
    $reader = New-Object System.IO.StreamReader($stream)
    Write-Host $reader.ReadToEnd() -ForegroundColor Red
}
Write-Host ""

$headers = @{
    "Authorization" = "Bearer $token"
    "Content-Type" = "application/json"
}

Write-Host "=== 4. Testing GET /api/v1/auth/profile ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/profile" -Method GET -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 5. Testing POST /api/v1/auth/profile (Update Profile) ===" -ForegroundColor Cyan
$body = @{
    name = "Updated User"
    phone = "0987654321"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/profile" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 6. Testing POST /api/v1/auth/change-password ===" -ForegroundColor Cyan
$body = @{
    current_password = "password123"
    new_password = "newpassword123"
    new_password_confirmation = "newpassword123"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/change-password" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 7. Testing POST /api/v1/auth/logout ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/logout" -Method POST -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 8. Testing GET /api/v1/categories ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/categories" -Method GET -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 9. Testing GET /api/v1/products ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/products" -Method GET -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 10. Testing POST /api/v1/auth/login (re-login for token) ===" -ForegroundColor Cyan
$body = @{
    email = "testuser@example.com"
    password = "newpassword123"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/auth/login" -Method POST -Body $body -ContentType "application/json" -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
    $data = $response.Content | ConvertFrom-Json
    $token = $data.data.token
    Write-Host "NEW TOKEN: $token" -ForegroundColor Yellow
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

$headers = @{
    "Authorization" = "Bearer $token"
    "Content-Type" = "application/json"
}

Write-Host "=== 11. Testing POST /api/v1/cart ===" -ForegroundColor Cyan
$body = @{
    product_id = 1
    quantity = 2
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/cart" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 12. Testing GET /api/v1/cart ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/cart" -Method GET -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 13. Testing POST /api/v1/wishlist ===" -ForegroundColor Cyan
$body = @{
    product_id = 1
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/wishlist" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 14. Testing GET /api/v1/wishlist ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/wishlist" -Method GET -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 15. Testing POST /api/v1/addresses ===" -ForegroundColor Cyan
$body = @{
    label = "Home"
    address_line1 = "123 Main St"
    address_line2 = "Apt 4"
    city = "New York"
    state = "NY"
    postal_code = "10001"
    country = "USA"
    is_default = $true
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/addresses" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 16. Testing GET /api/v1/addresses ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/addresses" -Method GET -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 17. Testing POST /api/v1/orders ===" -ForegroundColor Cyan
$body = @{
    address_id = 1
    notes = "Leave at door"
} | ConvertTo-Json
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/orders" -Method POST -Body $body -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 18. Testing GET /api/v1/orders ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/orders" -Method GET -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 19. Testing DELETE /api/v1/cart (clear cart) ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/cart" -Method DELETE -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== 20. Testing DELETE /api/v1/wishlist/1 ===" -ForegroundColor Cyan
try {
    $response = Invoke-WebRequest -Uri "$baseUrl/wishlist/1" -Method DELETE -Headers $headers -UseBasicParsing
    Write-Host $response.Content -ForegroundColor Green
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

Write-Host "=== All Tests Completed ===" -ForegroundColor Green