@echo off
set BASE_URL=http://127.0.0.1:8000/api/v1
set TOKEN=

echo ============================================================
echo 1. GET /api/v1/home
echo ============================================================
curl.exe -s "%BASE_URL%/home"
echo.

echo ============================================================
echo 2. POST /api/v1/auth/register
echo ============================================================
curl.exe -s -X POST "%BASE_URL%/auth/register" -H "Content-Type: application/json" -d @register.json
echo.

echo ============================================================
echo 3. POST /api/v1/auth/login
echo ============================================================
curl.exe -s -X POST "%BASE_URL%/auth/login" -H "Content-Type: application/json" -d @login.json > login_response.txt
type login_response.txt
echo.

echo ============================================================
echo 4. GET /api/v1/categories
echo ============================================================
curl.exe -s "%BASE_URL%/categories"
echo.

echo ============================================================
echo 5. GET /api/v1/products
echo ============================================================
curl.exe -s "%BASE_URL%/products"
echo.

echo ============================================================
echo 6. GET /api/v1/products/slug/test
echo ============================================================
curl.exe -s "%BASE_URL%/products/slug/test"
echo.

echo ============================================================
echo All public endpoints tested.
echo ============================================================
echo.
echo NOTE: For authenticated endpoints, run the PowerShell script.
echo ============================================================