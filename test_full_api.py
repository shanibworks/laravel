#!/usr/bin/env python3
"""Comprehensive API test suite with demo data (session-based auth)."""

import json
import sys
import urllib.request
import urllib.error
import http.cookiejar

BASE = "http://127.0.0.1:8000/api/v1"
results = []

# Cookie jar for session auth
cj = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))


def request(method, path, data=None, expected=200, name=None):
    url = f"{BASE}{path}"
    body = None
    headers = {"Accept": "application/json", "Content-Type": "application/json"}

    if data is not None:
        body = json.dumps(data).encode("utf-8")

    req = urllib.request.Request(url, data=body, headers=headers, method=method)

    status = 0
    response_data = None
    try:
        with opener.open(req, timeout=15) as resp:
            status = resp.status
            raw = resp.read().decode("utf-8")
            response_data = json.loads(raw) if raw else None
    except urllib.error.HTTPError as e:
        status = e.code
        try:
            raw = e.read().decode("utf-8")
            response_data = json.loads(raw) if raw else None
        except Exception:
            response_data = str(e)
    except Exception as e:
        status = 0
        response_data = str(e)

    passed = status == expected
    label = name or f"{method} {path}"
    results.append({"name": label, "status": status, "expected": expected, "pass": passed})
    icon = "PASS" if passed else "FAIL"
    print(f"[{icon}] {label} -> HTTP {status} (expected {expected})")
    if not passed and response_data:
        msg = response_data.get("message") if isinstance(response_data, dict) else response_data
        print(f"       message: {msg}")
        if isinstance(response_data, dict) and response_data.get("errors"):
            print(f"       errors: {response_data['errors']}")
    return response_data, status


def main():
    print("=" * 60)
    print("COMPREHENSIVE API TEST SUITE (MySQL + Session Auth)")
    print("=" * 60)
    print()

    # ---- PUBLIC ----
    print("--- Public Endpoints ---")
    request("GET", "/home", expected=200, name="GET /home")
    request("GET", "/categories", expected=200, name="GET /categories")
    request("GET", "/products", expected=200, name="GET /products")
    request("GET", "/products/1", expected=200, name="GET /products/1")
    request("GET", "/products/slug/iphone-15-pro", expected=200, name="GET /products/slug/iphone-15-pro")
    request("GET", "/categories/1", expected=200, name="GET /categories/1")

    # ---- AUTH ----
    print()
    print("--- Auth Endpoints ---")
    # Register a unique user
    import time
    email = f"test_{int(time.time())}@example.com"
    reg, status = request(
        "POST",
        "/auth/register",
        data={
            "name": "API Test User",
            "email": email,
            "password": "password123",
            "password_confirmation": "password123",
            "phone": "5551234567",
        },
        expected=201,
        name="POST /auth/register",
    )

    # Login as demo user
    login, status = request(
        "POST",
        "/auth/login",
        data={"email": "user@example.com", "password": "password123"},
        expected=200,
        name="POST /auth/login (demo user)",
    )

    request("GET", "/auth/profile", expected=200, name="GET /auth/profile")
    request(
        "POST",
        "/auth/profile",
        data={"name": "Demo User Updated", "phone": "2222222222"},
        expected=200,
        name="POST /auth/profile",
    )

    # ---- CART ----
    print()
    print("--- Cart Endpoints ---")
    request(
        "POST",
        "/cart",
        data={"product_id": 1, "quantity": 2},
        expected=201,
        name="POST /cart (add item)",
    )
    request(
        "POST",
        "/cart",
        data={"product_id": 3, "quantity": 1},
        expected=201,
        name="POST /cart (add another)",
    )
    cart, _ = request("GET", "/cart", expected=200, name="GET /cart")

    cart_id = None
    if cart and isinstance(cart, dict):
        items = cart.get("data", {}).get("items") or cart.get("data") or []
        if isinstance(items, list) and items:
            cart_id = items[0].get("id")
        elif isinstance(items, dict) and items.get("id"):
            cart_id = items.get("id")

    if cart_id:
        request(
            "PUT",
            f"/cart/{cart_id}",
            data={"quantity": 3},
            expected=200,
            name=f"PUT /cart/{cart_id}",
        )

    # ---- WISHLIST ----
    print()
    print("--- Wishlist Endpoints ---")
    request(
        "POST",
        "/wishlist",
        data={"product_id": 2},
        expected=201,
        name="POST /wishlist",
    )
    wish, _ = request("GET", "/wishlist", expected=200, name="GET /wishlist")

    wish_id = None
    if wish and isinstance(wish, dict):
        items = wish.get("data") or []
        if isinstance(items, list) and items:
            wish_id = items[0].get("id")
        elif isinstance(items, dict) and "data" in items:
            nested = items.get("data") or []
            if nested:
                wish_id = nested[0].get("id")

    # ---- ADDRESSES ----
    print()
    print("--- Address Endpoints ---")
    addr, _ = request(
        "POST",
        "/addresses",
        data={
            "label": "Work",
            "full_name": "Demo User",
            "phone": "2222222222",
            "address_line1": "456 Office Blvd",
            "city": "New York",
            "state": "NY",
            "postal_code": "10002",
            "country": "US",
            "is_default": False,
        },
        expected=201,
        name="POST /addresses",
    )
    request("GET", "/addresses", expected=200, name="GET /addresses")

    address_id = 1
    if addr and isinstance(addr, dict):
        data = addr.get("data") or {}
        if isinstance(data, dict) and data.get("id"):
            address_id = data["id"]

    request(
        "PUT",
        f"/addresses/{address_id}",
        data={
            "label": "Work Updated",
            "full_name": "Demo User",
            "phone": "2222222222",
            "address_line1": "456 Office Blvd Suite 100",
            "city": "New York",
            "state": "NY",
            "postal_code": "10002",
            "country": "US",
        },
        expected=200,
        name=f"PUT /addresses/{address_id}",
    )

    # ---- ORDERS ----
    print()
    print("--- Order Endpoints ---")
    order, _ = request(
        "POST",
        "/orders",
        data={
            "address_id": address_id,
            "notes": "Please deliver carefully",
            "payment_method": "cod",
        },
        expected=201,
        name="POST /orders",
    )
    request("GET", "/orders", expected=200, name="GET /orders")

    order_id = 1
    if order and isinstance(order, dict):
        data = order.get("data") or {}
        if isinstance(data, dict) and data.get("id"):
            order_id = data["id"]

    request("GET", f"/orders/{order_id}", expected=200, name=f"GET /orders/{order_id}")

    # Re-add cart item then create another order to cancel
    request(
        "POST",
        "/cart",
        data={"product_id": 4, "quantity": 1},
        expected=201,
        name="POST /cart (for cancel order)",
    )
    order2, _ = request(
        "POST",
        "/orders",
        data={"address_id": address_id, "notes": "Cancel me"},
        expected=201,
        name="POST /orders (to cancel)",
    )
    order2_id = None
    if order2 and isinstance(order2, dict):
        data = order2.get("data") or {}
        if isinstance(data, dict) and data.get("id"):
            order2_id = data["id"]
    if order2_id:
        request(
            "POST",
            f"/orders/{order2_id}/cancel",
            expected=200,
            name=f"POST /orders/{order2_id}/cancel",
        )

    # ---- CLEANUP ----
    print()
    print("--- Cleanup ---")
    if cart_id:
        request("DELETE", f"/cart/{cart_id}", expected=200, name=f"DELETE /cart/{cart_id}")
    request("DELETE", "/cart", expected=200, name="DELETE /cart (clear)")
    if wish_id:
        request(
            "DELETE",
            f"/wishlist/{wish_id}",
            expected=200,
            name=f"DELETE /wishlist/{wish_id}",
        )

    # ---- ADMIN ----
    print()
    print("--- Admin Endpoints ---")
    # Login as admin
    request(
        "POST",
        "/auth/login",
        data={"email": "admin@example.com", "password": "password123"},
        expected=200,
        name="POST /auth/login (admin)",
    )

    cat, _ = request(
        "POST",
        "/categories",
        data={
            "name": "Test Category",
            "description": "Created by API test",
            "is_active": True,
            "sort_order": 99,
        },
        expected=201,
        name="POST /categories (admin)",
    )
    cat_id = None
    if cat and isinstance(cat, dict):
        data = cat.get("data") or {}
        if isinstance(data, dict) and data.get("id"):
            cat_id = data["id"]

    if cat_id:
        request(
            "PUT",
            f"/categories/{cat_id}",
            data={"name": "Test Category Updated", "is_active": True},
            expected=200,
            name=f"PUT /categories/{cat_id}",
        )

    prod, _ = request(
        "POST",
        "/products",
        data={
            "name": "Test Product",
            "description": "Created by API test",
            "price": 49.99,
            "stock_quantity": 10,
            "category_id": 1,
            "is_active": True,
            "is_featured": False,
        },
        expected=201,
        name="POST /products (admin)",
    )
    prod_id = None
    if prod and isinstance(prod, dict):
        data = prod.get("data") or {}
        if isinstance(data, dict) and data.get("id"):
            prod_id = data["id"]

    if prod_id:
        request(
            "PUT",
            f"/products/{prod_id}",
            data={"name": "Test Product Updated", "price": 59.99},
            expected=200,
            name=f"PUT /products/{prod_id}",
        )
        request(
            "DELETE",
            f"/products/{prod_id}",
            expected=200,
            name=f"DELETE /products/{prod_id}",
        )

    if cat_id:
        request(
            "DELETE",
            f"/categories/{cat_id}",
            expected=200,
            name=f"DELETE /categories/{cat_id}",
        )

    # ---- LOGOUT ----
    print()
    print("--- Logout ---")
    request("POST", "/auth/logout", expected=200, name="POST /auth/logout")
    request("GET", "/auth/profile", expected=401, name="GET /auth/profile (after logout)")

    # ---- SUMMARY ----
    print()
    print("=" * 60)
    passed = sum(1 for r in results if r["pass"])
    total = len(results)
    failed = [r for r in results if not r["pass"]]
    print(f"RESULTS: {passed}/{total} passed")
    if failed:
        print()
        print("FAILED TESTS:")
        for r in failed:
            print(f"  - {r['name']}: got {r['status']}, expected {r['expected']}")
    else:
        print("All tests passed!")
    print("=" * 60)

    return 0 if passed == total else 1


if __name__ == "__main__":
    sys.exit(main())
