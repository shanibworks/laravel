# Comprehensive API Test Script
$baseUrl = "http://127.0.0.1:8000/api/v1"
$token = $null
$adminToken = $null
$results = @()

function Test-Endpoint {
    param(
        [string]$Name,
        [string]$Method,
        [string]$Url,
        [object]$Headers,
        [object]$Body,
        [int]$ExpectedStatus
    )
    
    try {
        $params = @{
            Uri = $Url
            Method = $Method
            Headers = $Headers
            ContentType = "application/json"
        }
        
        if ($Body) {
            $params.Body = ($Body | ConvertTo-Json -Depth 10)
        }
        
        $response = Invoke-RestMethod @params
        $status = 200
        $success = $true
    } catch {
        $status = $_.Exception.Response.StatusCode.value__
        $success = $false
        try {
            $stream = $_.Exception.Response.GetResponseStream()
            $reader = New-Object System.IO.StreamReader($stream)
            $response = $reader.ReadToEnd() | ConvertFrom-Json
        } catch {
            $response = $_.Exception.Message
        }
    }
    
    $result = [PSCustomObject]@{
        Name = $Name
        Method = $Method
        Url = $Url
        Status = $status
        Expected = $ExpectedStatus
        Pass = ($status -eq $ExpectedStatus)
        Response = $response
    }
    
    $global:results += $result
    return $result
}

# Start fresh
Write-Host "`n=== Starting Comprehensive API Tests ===`n" -ForegroundColor Cyan

# 1. Test Home (Public)
$r = Test-Endpoint -Name "Home" -Method "GET" -Url "$baseUrl/home" -Headers @{} -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /home - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 2. Register Test User
$userBody = @{
    name = "Test User"
    email = "test@example.com"
    password = "password123"
    password_confirmation = "password123"
    phone = "1234567890"
}
$r = Test-Endpoint -Name "Register" -Method "POST" -Url "$baseUrl/auth/register" -Headers @{} -Body $userBody -ExpectedStatus 201
Write-Host "[$($r.Status)] POST /auth/register - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})
if ($r.Pass -and $r.Response.data.token) {
    $token = $r.Response.data.token
    Write-Host "  Token acquired: $($token.Substring(0,20))..." -ForegroundColor Yellow
}

# 3. Login
$loginBody = @{
    email = "test@example.com"
    password = "password123"
}
$r = Test-Endpoint -Name "Login" -Method "POST" -Url "$baseUrl/auth/login" -Headers @{} -Body $loginBody -ExpectedStatus 200
Write-Host "[$($r.Status)] POST /auth/login - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})
if ($r.Pass -and $r.Response.data.token) {
    $token = $r.Response.data.token
}

$authHeaders = @{ "Authorization" = "Bearer $token" }

# 4. Get Profile
$r = Test-Endpoint -Name "Get Profile" -Method "GET" -Url "$baseUrl/auth/profile" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /auth/profile - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 5. Update Profile
$updateBody = @{ name = "Updated Test User" }
$r = Test-Endpoint -Name "Update Profile" -Method "POST" -Url "$baseUrl/auth/profile" -Headers $authHeaders -Body $updateBody -ExpectedStatus 200
Write-Host "[$($r.Status)] POST /auth/profile - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 6. Get Categories (Public)
$r = Test-Endpoint -Name "List Categories" -Method "GET" -Url "$baseUrl/categories" -Headers @{} -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /categories - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 7. Get Products (Public)
$r = Test-Endpoint -Name "List Products" -Method "GET" -Url "$baseUrl/products" -Headers @{} -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /products - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 8. Add to Cart
$cartBody = @{ product_id = 1; quantity = 2 }
$r = Test-Endpoint -Name "Add to Cart" -Method "POST" -Url "$baseUrl/cart" -Headers $authHeaders -Body $cartBody -ExpectedStatus 201
Write-Host "[$($r.Status)] POST /cart - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 9. Get Cart
$r = Test-Endpoint -Name "Get Cart" -Method "GET" -Url "$baseUrl/cart" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /cart - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 10. Add to Wishlist
$wishBody = @{ product_id = 1 }
$r = Test-Endpoint -Name "Add to Wishlist" -Method "POST" -Url "$baseUrl/wishlist" -Headers $authHeaders -Body $wishBody -ExpectedStatus 201
Write-Host "[$($r.Status)] POST /wishlist - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 11. Get Wishlist
$r = Test-Endpoint -Name "Get Wishlist" -Method "GET" -Url "$baseUrl/wishlist" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /wishlist - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 12. Create Address
$addrBody = @{
    label = "Home"
    address_line1 = "123 Main St"
    address_line2 = "Apt 4"
    city = "New York"
    state = "NY"
    postal_code = "10001"
    country = "USA"
    is_default = $true
}
$r = Test-Endpoint -Name "Create Address" -Method "POST" -Url "$baseUrl/addresses" -Headers $authHeaders -Body $addrBody -ExpectedStatus 201
Write-Host "[$($r.Status)] POST /addresses - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})
$addressId = if ($r.Pass -and $r.Response.data.id) { $r.Response.data.id } else { 1 }

# 13. Get Addresses
$r = Test-Endpoint -Name "List Addresses" -Method "GET" -Url "$baseUrl/addresses" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /addresses - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 14. Create Order
$orderBody = @{
    address_id = $addressId
    notes = "Test order"
}
$r = Test-Endpoint -Name "Create Order" -Method "POST" -Url "$baseUrl/orders" -Headers $authHeaders -Body $orderBody -ExpectedStatus 201
Write-Host "[$($r.Status)] POST /orders - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})
$orderId = if ($r.Pass -and $r.Response.data.id) { $r.Response.data.id } else { 1 }

# 15. Get Orders
$r = Test-Endpoint -Name "List Orders" -Method "GET" -Url "$baseUrl/orders" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /orders - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 16. Get Single Order
$r = Test-Endpoint -Name "Show Order" -Method "GET" -Url "$baseUrl/orders/$orderId" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] GET /orders/$orderId - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 17. Logout
$r = Test-Endpoint -Name "Logout" -Method "POST" -Url "$baseUrl/auth/logout" -Headers $authHeaders -ExpectedStatus 200
Write-Host "[$($r.Status)] POST /auth/logout - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# 18. Test Unauthenticated (should fail)
$r = Test-Endpoint -Name "Unauthenticated Access" -Method "GET" -Url "$baseUrl/auth/profile" -Headers @{} -ExpectedStatus 401
Write-Host "[$($r.Status)] GET /auth/profile (no auth) - $($r.Pass)" -ForegroundColor $(if($r.Pass){'Green'}else{'Red'})

# Summary
Write-Host "`n=== Test Summary ===" -ForegroundColor Cyan
$passed = ($results | Where-Object Pass).Count
$total = $results.Count
Write-Host "Passed: $passed / $total" -ForegroundColor $(if($passed -eq $total){'Green'}else{'Yellow'})

if ($passed -eq $total) {
    Write-Host "`nAll tests passed! API is fully operational with MySQL.`n" -ForegroundColor Green
} else {
    Write-Host "`nSome tests failed. Details:" -ForegroundColor Red
    $results | Where-Object { -not $_.Pass } | ForEach-Object {
        Write-Host "  FAIL: $($_.Name) - Status: $($_.Status)" -ForegroundColor Red
    }
    Write-Host ""
}