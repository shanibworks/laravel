import requests
import json

BASE_URL = "http://127.0.0.1:8000/api/v1"
token = None

def print_response(label, response):
    print(f"\n{'='*60}")
    print(f"=== {label} ===")
    print(f"Status: {response.status_code}")
    try:
        parsed = response.json()
        print(f"Response: {json.dumps(parsed, indent=2, ensure_ascii=False)}")
    except:
        print(f"Response: {response.text}")
    print(f"{'='*60}")

# 1. GET /api/v1/home
r = requests.get(f"{BASE_URL}/home")
print_response("GET /api/v1/home", r)

# 2. POST /api/v1/auth/register
payload = {
    "name": "Test User",
    "email": "testuser@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "1234567890"
}
r = requests.post(f"{BASE_URL}/auth/register", json=payload)
print_response("POST /api/v1/auth/register", r)
if r.status_code == 201:
    data = r.json()
    token = data.get("data", {}).get("token", "")

# 3. POST /api/v1/auth/login
payload = {"email": "testuser@example.com", "password": "password123"}
r = requests.post(f"{BASE_URL}/auth/login", json=payload)
print_response("POST /api/v1/auth/login", r)
if r.status_code == 200:
    data = r.json()
    token = data.get("data", {}).get("token", "")

headers = {"Authorization": f"Bearer {token}", "Content-Type": "application/json"}

# 4. GET /api/v1/auth/profile
r = requests.get(f"{BASE_URL}/auth/profile", headers=headers)
print_response("GET /api/v1/auth/profile", r)

# 5. POST /api/v1/auth/profile (Update)
payload = {"name": "Updated User", "phone": "0987654321"}
r = requests.post(f"{BASE_URL}/auth/profile", json=payload, headers=headers)
print_response("POST /api/v1/auth/profile (Update)", r)

# 6. POST /api/v1/auth/change-password
payload = {
    "current_password": "password123",
    "new_password": "newpassword123",
    "new_password_confirmation": "newpassword123"
}
r = requests.post(f"{BASE_URL}/auth/change-password", json=payload, headers=headers)
print_response("POST /api/v1/auth/change-password", r)

# 7. POST /api/v1/auth/logout
r = requests.post(f"{BASE_URL}/auth/logout", headers=headers)
print_response("POST /api/v1/auth/logout", r)

# 8. GET /api/v1/categories
r = requests.get(f"{BASE_URL}/categories")
print_response("GET /api/v1/categories", r)

# 9. GET /api/v1/products
r = requests.get(f"{BASE_URL}/products")
print_response("GET /api/v1/products", r)

# 10. GET /api/v1/products/slug/test
r = requests.get(f"{BASE_URL}/products/slug/test")
print_response("GET /api/v1/products/slug/test", r)

# Re-login with new password
payload = {"email": "testuser@example.com", "password": "newpassword123"}
r = requests.post(f"{BASE_URL}/auth/login", json=payload)
print_response("POST /api/v1/auth/login (re-login)", r)
if r.status_code == 200:
    data = r.json()
    token = data.get("data", {}).get("token", "")
    headers = {"Authorization": f"Bearer {token}", "Content-Type": "application/json"}

# 11. POST /api/v1/cart
payload = {"product_id": 1, "quantity": 2}
r = requests.post(f"{BASE_URL}/cart", json=payload, headers=headers)
print_response("POST /api/v1/cart", r)

# 12. GET /api/v1/cart
r = requests.get(f"{BASE_URL}/cart", headers=headers)
print_response("GET /api/v1/cart", r)

# 13. POST /api/v1/wishlist
payload = {"product_id": 1}
r = requests.post(f"{BASE_URL}/wishlist", json=payload, headers=headers)
print_response("POST /api/v1/wishlist", r)

# 14. GET /api/v1/wishlist
r = requests.get(f"{BASE_URL}/wishlist", headers=headers)
print_response("GET /api/v1/wishlist", r)

# 15. POST /api/v1/addresses
payload = {
    "label": "Home",
    "address_line1": "123 Main St",
    "address_line2": "Apt 4",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA",
    "is_default": True
}
r = requests.post(f"{BASE_URL}/addresses", json=payload, headers=headers)
print_response("POST /api/v1/addresses", r)

# 16. GET /api/v1/addresses
r = requests.get(f"{BASE_URL}/addresses", headers=headers)
print_response("GET /api/v1/addresses", r)

# 17. POST /api/v1/orders
payload = {"address_id": 1, "notes": "Leave at door"}
r = requests.post(f"{BASE_URL}/orders", json=payload, headers=headers)
print_response("POST /api/v1/orders", r)

# 18. GET /api/v1/orders
r = requests.get(f"{BASE_URL}/orders", headers=headers)
print_response("GET /api/v1/orders", r)

# 19. DELETE /api/v1/cart (clear)
r = requests.delete(f"{BASE_URL}/cart", headers=headers)
print_response("DELETE /api/v1/cart (clear)", r)

# 20. DELETE /api/v1/wishlist/1
r = requests.delete(f"{BASE_URL}/wishlist/1", headers=headers)
print_response("DELETE /api/v1/wishlist/1", r)

print("\n\n=== ALL TESTS COMPLETED ===")