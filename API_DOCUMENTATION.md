# API Documentation

**Base URL:** `http://localhost:8000/api/v1`

All API responses follow this standard format:

```json
{
    "success": true|false,
    "message": "Operation message",
    "data": { ... },
    "errors": { ... }  // Only on validation errors
}
```

---

## Public Endpoints (No Authentication Required)

---

### 1. Home Page

**GET** `/api/v1/home`

Get featured products, latest products, and categories for the home page.

**Response (200):**
```json
{
    "success": true,
    "message": "Operation completed successfully.",
    "data": {
        "featured_products": [
            {
                "id": 1,
                "name": "Product Name",
                "slug": "product-name",
                "description": "Product description",
                "price": 99.99,
                "compare_price": 129.99,
                "cost_price": 50.00,
                "sku": "SKU001",
                "barcode": "BARCODE001",
                "stock_quantity": 100,
                "is_active": true,
                "is_featured": true,
                "image": "http://localhost:8000/storage/products/image.jpg",
                "gallery": ["http://localhost:8000/storage/products/img1.jpg"],
                "category_id": 1,
                "category_name": "Category Name",
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ],
        "latest_products": [],
        "categories": [
            {
                "id": 1,
                "name": "Category Name",
                "slug": "category-name",
                "description": "Description",
                "image": "http://localhost:8000/storage/categories/image.jpg",
                "parent_id": null,
                "is_active": true,
                "sort_order": 0,
                "products_count": 5,
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ]
    }
}
```

---

### 2. Register

**POST** `/api/v1/auth/register`

Create a new user account.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | Yes | max:255 |
| email | string | Yes | email, max:255, unique |
| password | string | Yes | min:8 |
| password_confirmation | string | Yes | must match password |
| phone | string | No | max:20 |

**Example Request:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "1234567890"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Registration successful.",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "1234567890",
            "avatar": null,
            "role": "user",
            "is_active": true,
            "created_at": "2026-07-12T00:00:00.000000Z",
            "updated_at": "2026-07-12T00:00:00.000000Z"
        },
        "token": "1|abc123def456..."
    }
}
```

**Error Response (422):**
```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password confirmation does not match."]
    }
}
```

---

### 3. Login

**POST** `/api/v1/auth/login`

Authenticate a user and get an access token.

**Request Body:**
| Field | Type | Required |
|-------|------|----------|
| email | string | Yes |
| password | string | Yes |

**Example Request:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Login successful.",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "1234567890",
            "avatar": null,
            "role": "user",
            "is_active": true,
            "created_at": "2026-07-12T00:00:00.000000Z",
            "updated_at": "2026-07-12T00:00:00.000000Z"
        },
        "token": "2|xyz789abc012..."
    }
}
```

**Error Response (401):**
```json
{
    "success": false,
    "message": "Invalid credentials."
}
```

---

### 4. List Categories

**GET** `/api/v1/categories`

Get all active categories.

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| search | string | Search by name |
| is_active | boolean | Filter by active status |
| parent_id | integer | Filter by parent category |
| sort_by | string | Field to sort by (default: sort_order) |
| sort_dir | string | Sort direction: asc/desc (default: asc) |
| per_page | integer | Items per page (default: 15) |

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "categories": [
            {
                "id": 1,
                "name": "Electronics",
                "slug": "electronics",
                "description": "Electronic items",
                "image": "http://localhost:8000/storage/categories/image.jpg",
                "parent_id": null,
                "is_active": true,
                "sort_order": 0,
                "products_count": 10,
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 15,
            "total": 1
        }
    }
}
```

---

### 5. Show Category

**GET** `/api/v1/categories/{category}`

Get a single category with its parent, children, and products.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "id": 1,
        "name": "Electronics",
        "slug": "electronics",
        "description": "Electronic items",
        "image": "http://localhost:8000/storage/categories/image.jpg",
        "parent_id": null,
        "is_active": true,
        "sort_order": 0,
        "products_count": 10,
        "parent": null,
        "children": [],
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 6. List Products

**GET** `/api/v1/products`

Get all active products.

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| search | string | Search by name, description, SKU |
| category_id | integer | Filter by category |
| is_featured | boolean | Filter featured products |
| min_price | number | Minimum price |
| max_price | number | Maximum price |
| sort_by | string | Field to sort by (default: created_at) |
| sort_dir | string | Sort direction: asc/desc (default: desc) |
| per_page | integer | Items per page (default: 15) |

**Response (200):**
```json
{
    "success": true,
    "message": "Operation completed successfully.",
    "data": {
        "products": [
            {
                "id": 1,
                "name": "Smartphone",
                "slug": "smartphone",
                "description": "Latest smartphone",
                "short_description": "Premium smartphone",
                "price": 599.99,
                "compare_price": 699.99,
                "discounted_price": 599.99,
                "discount_percentage": 14,
                "sku": "PHN-001",
                "stock_quantity": 50,
                "in_stock": true,
                "is_low_stock": false,
                "category_id": 1,
                "category": {
                    "id": 1,
                    "name": "Electronics",
                    "slug": "electronics"
                },
                "image": "http://localhost:8000/storage/products/smartphone.jpg",
                "gallery": ["http://localhost:8000/storage/products/smartphone.jpg"],
                "attributes": {},
                "is_active": true,
                "is_featured": true,
                "weight": 0.2,
                "dimensions": {
                    "width": 7.5,
                    "height": 15.0,
                    "length": 1.0
                },
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 15,
            "total": 1
        }
    }
}
```

---

### 7. Show Product

**GET** `/api/v1/products/{product}`

Get a single product by ID.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "id": 1,
        "name": "Smartphone",
        "slug": "smartphone",
        "description": "Latest smartphone",
        "price": 599.99,
        "compare_price": 699.99,
        "cost_price": 400.00,
        "sku": "PHN-001",
        "barcode": "8901234567890",
        "stock_quantity": 50,
        "is_active": true,
        "is_featured": true,
        "image": "http://localhost:8000/storage/products/smartphone.jpg",
        "gallery": ["http://localhost:8000/storage/products/smartphone-1.jpg"],
        "category_id": 1,
        "category_name": "Electronics",
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 8. Show Product by Slug

**GET** `/api/v1/products/slug/{slug}`

Get a single product by URL slug.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": { /* Same ProductResource structure as above */ }
}
```

**Error Response (404):**
```json
{
    "success": false,
    "message": "Product not found."
}
```

---

## Authenticated Endpoints (Require Bearer Token)

**Header:** `Authorization: Bearer {token}`

---

### 9. Logout

**POST** `/api/v1/auth/logout`

Revoke the current access token.

**Response (200):**
```json
{
    "success": true,
    "message": "Logged out successfully.",
    "data": null
}
```

---

### 10. Get Profile

**GET** `/api/v1/auth/profile`

Get the authenticated user's profile.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "1234567890",
        "avatar": null,
        "role": "user",
        "is_active": true,
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 11. Update Profile

**POST** `/api/v1/auth/profile`

Update the authenticated user's profile.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | No | string, max:255 |
| email | string | No | email, max:255, unique |
| phone | string | No | string, max:20 |
| avatar | file | No | image, mimes:jpeg,png,jpg,gif,webp, max:2048 |

**Response (200):**
```json
{
    "success": true,
    "message": "Profile updated successfully.",
    "data": {
        "id": 1,
        "name": "Updated Name",
        "email": "john@example.com",
        "phone": "0987654321",
        "avatar": "http://localhost:8000/storage/avatars/image.jpg",
        "role": "user",
        "is_active": true,
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 12. Change Password

**POST** `/api/v1/auth/change-password`

Change the authenticated user's password.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| current_password | string | Yes | current password must match |
| new_password | string | Yes | min:8 |
| new_password_confirmation | string | Yes | must match new_password |

**Example Request:**
```json
{
    "current_password": "oldpassword123",
    "new_password": "newpassword456",
    "new_password_confirmation": "newpassword456"
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Password changed successfully.",
    "data": null
}
```

---

### 13. Get Cart

**GET** `/api/v1/cart`

Get the authenticated user's cart items.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "items": [
            {
                "id": 1,
                "product_id": 1,
                "quantity": 2,
                "product": {
                    "id": 1,
                    "name": "Smartphone",
                    "slug": "smartphone",
                    "price": 599.99,
                    "image": "http://localhost:8000/storage/products/smartphone.jpg",
                    "is_active": true
                },
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ],
        "total": 1199.98
    }
}
```

---

### 14. Add to Cart

**POST** `/api/v1/cart`

Add a product to the cart.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| product_id | integer | Yes | exists:products,id |
| quantity | integer | No | min:1 (default: 1) |

**Example Request:**
```json
{
    "product_id": 1,
    "quantity": 2
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Item added to cart.",
    "data": {
        "id": 1,
        "product_id": 1,
        "quantity": 2,
        "product": { /* Product info */ },
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 15. Update Cart Item

**PUT** `/api/v1/cart/{cart}`

Update the quantity of a cart item.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| quantity | integer | Yes | min:1 |

**Example Request:**
```json
{
    "quantity": 3
}
```

**Response (200):**
```json
{
    "success": true,
    "message": "Cart updated.",
    "data": {
        "id": 1,
        "product_id": 1,
        "quantity": 3,
        "product": { /* Product info */ },
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 16. Remove Cart Item

**DELETE** `/api/v1/cart/{cart}`

Remove a specific item from the cart.

**Response (200):**
```json
{
    "success": true,
    "message": "Item removed from cart.",
    "data": null
}
```

---

### 17. Clear Cart

**DELETE** `/api/v1/cart`

Remove all items from the cart.

**Response (200):**
```json
{
    "success": true,
    "message": "Cart cleared.",
    "data": null
}
```

---

### 18. Get Wishlist

**GET** `/api/v1/wishlist`

Get the authenticated user's wishlist.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": [
        {
            "id": 1,
            "product_id": 1,
            "product": {
                "id": 1,
                "name": "Smartphone",
                "slug": "smartphone",
                "price": 599.99,
                "image": "http://localhost:8000/storage/products/smartphone.jpg",
                "is_active": true
            },
            "created_at": "2026-07-12T00:00:00.000000Z",
            "updated_at": "2026-07-12T00:00:00.000000Z"
        }
    ]
}
```

---

### 19. Add to Wishlist

**POST** `/api/v1/wishlist`

Add a product to the wishlist.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| product_id | integer | Yes | exists:products,id |

**Example Request:**
```json
{
    "product_id": 1
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Item added to wishlist.",
    "data": {
        "id": 1,
        "product_id": 1,
        "product": { /* Product info */ },
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 20. Remove from Wishlist

**DELETE** `/api/v1/wishlist/{wishlist}`

Remove a specific item from the wishlist.

**Response (200):**
```json
{
    "success": true,
    "message": "Item removed from wishlist.",
    "data": null
}
```

---

### 21. List Addresses

**GET** `/api/v1/addresses`

Get the authenticated user's saved addresses.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "label": "Home",
            "address_line1": "123 Main St",
            "address_line2": "Apt 4B",
            "city": "New York",
            "state": "NY",
            "postal_code": "10001",
            "country": "USA",
            "is_default": true,
            "created_at": "2026-07-12T00:00:00.000000Z",
            "updated_at": "2026-07-12T00:00:00.000000Z"
        }
    ]
}
```

---

### 22. Create Address

**POST** `/api/v1/addresses`

Add a new address.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| label | string | No | max:50 |
| address_line1 | string | Yes | max:255 |
| address_line2 | string | No | max:255 |
| city | string | Yes | max:100 |
| state | string | Yes | max:100 |
| postal_code | string | Yes | max:20 |
| country | string | Yes | max:100 |
| is_default | boolean | No | |

**Example Request:**
```json
{
    "label": "Home",
    "address_line1": "123 Main St",
    "address_line2": "Apt 4B",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA",
    "is_default": true
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Address created successfully.",
    "data": {
        "id": 1,
        "user_id": 1,
        "label": "Home",
        "address_line1": "123 Main St",
        "address_line2": "Apt 4B",
        "city": "New York",
        "state": "NY",
        "postal_code": "10001",
        "country": "USA",
        "is_default": true,
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 23. Update Address

**PUT** `/api/v1/addresses/{address}`

Update an existing address.

**Request Body (same fields as create, all optional):**
| Field | Type | Rules |
|-------|------|-------|
| label | string | max:50 |
| address_line1 | string | max:255 |
| address_line2 | string | max:255 |
| city | string | max:100 |
| state | string | max:100 |
| postal_code | string | max:20 |
| country | string | max:100 |
| is_default | boolean | |

**Response (200):**
```json
{
    "success": true,
    "message": "Address updated successfully.",
    "data": { /* Updated AddressResource */ }
}
```

---

### 24. Delete Address

**DELETE** `/api/v1/addresses/{address}`

Delete an address.

**Response (200):**
```json
{
    "success": true,
    "message": "Address deleted successfully.",
    "data": null
}
```

---

### 25. List Orders

**GET** `/api/v1/orders`

Get the authenticated user's orders.

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| status | string | Filter by status (pending, confirmed, processing, shipped, delivered, cancelled) |
| per_page | integer | Items per page (default: 15) |

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "orders": [
            {
                "id": 1,
                "user_id": 1,
                "order_number": "ORD-20260712-0001",
                "status": "pending",
                "subtotal": 1199.98,
                "shipping_cost": 10.00,
                "tax": 120.00,
                "total": 1329.98,
                "notes": "Leave at door",
                "address_id": 1,
                "address": {
                    "id": 1,
                    "label": "Home",
                    "address_line1": "123 Main St",
                    "address_line2": "Apt 4B",
                    "city": "New York",
                    "state": "NY",
                    "postal_code": "10001",
                    "country": "USA"
                },
                "items": [
                    {
                        "id": 1,
                        "product_id": 1,
                        "product_name": "Smartphone",
                        "price": 599.99,
                        "quantity": 2,
                        "subtotal": 1199.98
                    }
                ],
                "created_at": "2026-07-12T00:00:00.000000Z",
                "updated_at": "2026-07-12T00:00:00.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 1,
            "per_page": 15,
            "total": 1
        }
    }
}
```

---

### 26. Create Order

**POST** `/api/v1/orders`

Place a new order from the cart items.

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| address_id | integer | Yes | exists:addresses,id |
| notes | string | No | max:500 |

**Example Request:**
```json
{
    "address_id": 1,
    "notes": "Leave at door"
}
```

**Response (201):**
```json
{
    "success": true,
    "message": "Order placed successfully.",
    "data": {
        "id": 1,
        "user_id": 1,
        "order_number": "ORD-20260712-0001",
        "status": "pending",
        "subtotal": 1199.98,
        "shipping_cost": 10.00,
        "tax": 120.00,
        "total": 1329.98,
        "notes": "Leave at door",
        "address_id": 1,
        "address": { /* Address info */ },
        "items": [ /* Order item list */ ],
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 27. Show Order

**GET** `/api/v1/orders/{order}`

Get details of a specific order.

**Response (200):**
```json
{
    "success": true,
    "message": null,
    "data": {
        "id": 1,
        "user_id": 1,
        "order_number": "ORD-20260712-0001",
        "status": "pending",
        "subtotal": 1199.98,
        "shipping_cost": 10.00,
        "tax": 120.00,
        "total": 1329.98,
        "notes": "Leave at door",
        "address_id": 1,
        "address": { /* Address info */ },
        "items": [ /* Order item list */ ],
        "created_at": "2026-07-12T00:00:00.000000Z",
        "updated_at": "2026-07-12T00:00:00.000000Z"
    }
}
```

---

### 28. Cancel Order

**POST** `/api/v1/orders/{order}/cancel`

Cancel an order (only if status is "pending").

**Response (200):**
```json
{
    "success": true,
    "message": "Order cancelled successfully.",
    "data": {
        "id": 1,
        "status": "cancelled",
        /* ... full order details */
    }
}
```

**Error Response (400):**
```json
{
    "success": false,
    "message": "Order cannot be cancelled in its current status."
}
```

---

## Admin Endpoints (Require Bearer Token + Admin Role)

**Headers:**
- `Authorization: Bearer {token}`
- User must have `role = "admin"`

---

### 29. Create Category (Admin)

**POST** `/api/v1/categories`

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | Yes | max:100 |
| description | string | No | |
| image | file | No | image, mimes:jpeg,png,jpg,gif,webp, max:2048 |
| parent_id | integer | No | exists:categories,id |
| is_active | boolean | No | |
| sort_order | integer | No | min:0 |

**Response (201):**
```json
{
    "success": true,
    "message": "Category created successfully.",
    "data": { /* CategoryResource */ }
}
```

---

### 30. Update Category (Admin)

**PUT** `/api/v1/categories/{category}`

**Request Body (same fields as create, all optional):**

**Response (200):**
```json
{
    "success": true,
    "message": "Category updated successfully.",
    "data": { /* CategoryResource */ }
}
```

---

### 31. Delete Category (Admin)

**DELETE** `/api/v1/categories/{category}`

Delete a category (will not delete if it has products).

**Response (200):**
```json
{
    "success": true,
    "message": "Category deleted successfully.",
    "data": null
}
```

---

### 32. Create Product (Admin)

**POST** `/api/v1/products`

**Request Body:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| name | string | Yes | max:255 |
| description | string | No | |
| price | number | Yes | min:0 |
| compare_price | number | No | min:0 |
| cost_price | number | No | min:0 |
| sku | string | Yes | max:100, unique |
| barcode | string | No | max:100 |
| stock_quantity | integer | No | min:0 (default: 0) |
| is_active | boolean | No | |
| is_featured | boolean | No | |
| category_id | integer | Yes | exists:categories,id |
| image | file | No | image, mimes:jpeg,png,jpg,gif,webp, max:2048 |
| gallery | file[] | No | array of images |

**Response (201):**
```json
{
    "success": true,
    "message": "Product created successfully.",
    "data": { /* ProductResource */ }
}
```

---

### 33. Update Product (Admin)

**PUT** `/api/v1/products/{product}`

**Request Body (same fields as create, all optional):**

**Response (200):**
```json
{
    "success": true,
    "message": "Product updated successfully.",
    "data": { /* ProductResource */ }
}
```

---

### 34. Delete Product (Admin)

**DELETE** `/api/v1/products/{product}`

**Response (200):**
```json
{
    "success": true,
    "message": "Product deleted successfully.",
    "data": null
}
```

---

## Error Responses Summary

### Validation Error (422):
```json
{
    "success": false,
    "message": "Validation failed.",
    "errors": {
        "field_name": ["Error message 1", "Error message 2"]
    }
}
```

### Authentication Error (401):
```json
{
    "success": false,
    "message": "Unauthenticated."
}
```

### Not Found Error (404):
```json
{
    "success": false,
    "message": "Resource not found."
}
```

### Forbidden Error (403):
```json
{
    "success": false,
    "message": "Unauthorized. This action requires admin role."
}
```

---

## API Endpoints Quick Reference

| # | Method | Endpoint | Auth | Role | Description |
|---|--------|----------|------|------|-------------|
| 1 | GET | `/api/v1/home` | No | - | Home page data |
| 2 | POST | `/api/v1/auth/register` | No | - | Register new user |
| 3 | POST | `/api/v1/auth/login` | No | - | Login |
| 4 | GET | `/api/v1/categories` | No | - | List categories |
| 5 | GET | `/api/v1/categories/{id}` | No | - | Show category |
| 6 | GET | `/api/v1/products` | No | - | List products |
| 7 | GET | `/api/v1/products/{id}` | No | - | Show product |
| 8 | GET | `/api/v1/products/slug/{slug}` | No | - | Show product by slug |
| 9 | POST | `/api/v1/auth/logout` | Yes | - | Logout |
| 10 | GET | `/api/v1/auth/profile` | Yes | - | Get profile |
| 11 | POST | `/api/v1/auth/profile` | Yes | - | Update profile |
| 12 | POST | `/api/v1/auth/change-password` | Yes | - | Change password |
| 13 | GET | `/api/v1/cart` | Yes | - | Get cart |
| 14 | POST | `/api/v1/cart` | Yes | - | Add to cart |
| 15 | PUT | `/api/v1/cart/{id}` | Yes | - | Update cart item |
| 16 | DELETE | `/api/v1/cart/{id}` | Yes | - | Remove cart item |
| 17 | DELETE | `/api/v1/cart` | Yes | - | Clear cart |
| 18 | GET | `/api/v1/wishlist` | Yes | - | Get wishlist |
| 19 | POST | `/api/v1/wishlist` | Yes | - | Add to wishlist |
| 20 | DELETE | `/api/v1/wishlist/{id}` | Yes | - | Remove from wishlist |
| 21 | GET | `/api/v1/addresses` | Yes | - | List addresses |
| 22 | POST | `/api/v1/addresses` | Yes | - | Create address |
| 23 | PUT | `/api/v1/addresses/{id}` | Yes | - | Update address |
| 24 | DELETE | `/api/v1/addresses/{id}` | Yes | - | Delete address |
| 25 | GET | `/api/v1/orders` | Yes | - | List orders |
| 26 | POST | `/api/v1/orders` | Yes | - | Place order |
| 27 | GET | `/api/v1/orders/{id}` | Yes | - | Show order |
| 28 | POST | `/api/v1/orders/{id}/cancel` | Yes | - | Cancel order |
| 29 | POST | `/api/v1/categories` | Yes | admin | Create category |
| 30 | PUT | `/api/v1/categories/{id}` | Yes | admin | Update category |
| 31 | DELETE | `/api/v1/categories/{id}` | Yes | admin | Delete category |
| 32 | POST | `/api/v1/products` | Yes | admin | Create product |
| 33 | PUT | `/api/v1/products/{id}` | Yes | admin | Update product |
| 34 | DELETE | `/api/v1/products/{id}` | Yes | admin | Delete product |