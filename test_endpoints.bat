@echo off
chcp 65001 >nul
set BASE=http://127.0.0.1:8000/api/v1

echo === Testing APIs with MySQL ===
echo.

echo [1] GET Home
curl.exe -s -o nul -w "HTTP %%{http_code}\n" %BASE%/home

echo [2] POST Register
curl.exe -s -X POST %BASE%/auth/register -H "Content-Type: application/json" -d @register.json -o nul -w "HTTP %%{http_code}\n"

echo [3] POST Login
curl.exe -s -X POST %BASE%/auth/login -H "Content-Type: application/json" -d @login.json -o nul -w "HTTP %%{http_code}\n"

echo [4] GET Categories
curl.exe -s -o nul -w "HTTP %%{http_code}\n" %BASE%/categories

echo [5] GET Products
curl.exe -s -o nul -w "HTTP %%{http_code}\n" %BASE%/products

echo [6] GET Cart (no auth - should 401)
curl.exe -s -o nul -w "HTTP %%{http_code}\n" %BASE%/cart

echo.
echo === Tests Complete ===
pause