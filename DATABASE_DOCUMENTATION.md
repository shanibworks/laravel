# Database Documentation

**Database Engine:** MySQL  
**Database Name:** `laravel_ecommerce`  
**Connection:** `DB_CONNECTION=mysql` (configured in `.env` file)

**Setup SQL:**
```sql
CREATE DATABASE IF NOT EXISTS laravel_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'root'@'localhost' IDENTIFIED BY '';
GRANT ALL PRIVILEGES ON laravel_ecommerce.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
```

This document describes all database tables, their columns, types, constraints, and relationships.

---

## Table: `users`

The main user accounts table. Extended with custom fields via a separate migration.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique user ID |
| name | varchar(255) | NOT NULL | | User's full name |
| email | varchar(255) | NOT NULL, UNIQUE | | User's email address |
| email_verified_at | timestamp | NULLABLE | | Email verification timestamp |
| password | varchar(255) | NOT NULL | | Hashed password |
| phone | varchar(20) | NULLABLE | | User's phone number |
| avatar | varchar(255) | NULLABLE | | Avatar image path |
| role | varchar(20) | NOT NULL | 'user' | User role: 'user' or 'admin' |
| is_active | tinyint(1) | NOT NULL | 1 | Whether the user is active |
| remember_token | varchar(100) | NULLABLE | | Remember me token |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Relationships:**
- Has many `cart` items (Cart)
- Has many `wishlist` items (Wishlist)
- Has many `addresses` (Address)
- Has many `orders` (Order)

---

## Table: `password_reset_tokens`

Stores password reset tokens.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| email | varchar(255) | PRIMARY KEY | User's email |
| token | varchar(255) | NOT NULL | Reset token |
| created_at | timestamp | NULLABLE | Token creation timestamp |

---

## Table: `sessions`

Stores user session data.

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| id | varchar(255) | PRIMARY KEY | Session ID |
| user_id | bigint(20) UNSIGNED | NULLABLE, INDEX | Associated user ID |
| ip_address | varchar(45) | NULLABLE | User's IP address |
| user_agent | text | NULLABLE | User's browser agent |
| payload | longtext | NOT NULL | Session data |
| last_activity | int(11) | NOT NULL, INDEX | Last activity timestamp |

---

## Table: `categories`

Product categories with self-referencing parent-child hierarchy.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique category ID |
| name | varchar(100) | NOT NULL | | Category name |
| slug | varchar(120) | NOT NULL, UNIQUE, INDEX | | URL-friendly slug |
| description | text | NULLABLE | | Category description |
| image | varchar(255) | NULLABLE | | Category image path |
| parent_id | bigint(20) UNSIGNED | NULLABLE, FK → categories.id ON DELETE CASCADE | | Parent category ID (self-referencing) |
| is_active | tinyint(1) | NOT NULL, INDEX | 1 | Whether the category is active |
| sort_order | int(11) | NOT NULL | 0 | Display sort order |
| deleted_at | timestamp | NULLABLE | | Soft delete timestamp |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Indexes:**
- `categories_slug_unique` UNIQUE on `slug`
- `categories_slug_index` on `slug`
- `categories_is_active_index` on `is_active`

**Relationships:**
- Belongs to `parent` (self-referencing via `parent_id`)
- Has many `children` (self-referencing via `parent_id`)
- Has many `products`

---

## Table: `products`

Product inventory items.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique product ID |
| name | varchar(255) | NOT NULL | | Product name |
| slug | varchar(280) | NOT NULL, UNIQUE, INDEX | | URL-friendly slug |
| description | text | NULLABLE | | Full product description |
| short_description | text | NULLABLE | | Short product description |
| price | decimal(10,2) | NOT NULL | 0.00 | Selling price |
| compare_price | decimal(10,2) | NULLABLE | | Compare at price (for showing discount) |
| cost_price | decimal(10,2) | NULLABLE | | Cost price |
| sku | varchar(100) | UNIQUE, NULLABLE | | Stock keeping unit |
| stock_quantity | int(11) | NOT NULL | 0 | Current stock quantity |
| low_stock_threshold | int(11) | NOT NULL | 5 | Low stock warning threshold |
| category_id | bigint(20) UNSIGNED | NULLABLE, FK → categories.id ON DELETE SET NULL, INDEX | | Associated category |
| images | json | NULLABLE | | Product images (JSON array) |
| attributes | json | NULLABLE | | Product attributes (JSON) |
| is_active | tinyint(1) | NOT NULL, INDEX | 1 | Whether the product is active |
| is_featured | tinyint(1) | NOT NULL, INDEX | 0 | Whether the product is featured |
| weight | decimal(8,2) | NULLABLE | | Product weight |
| width | decimal(8,2) | NULLABLE | | Product width |
| height | decimal(8,2) | NULLABLE | | Product height |
| length | decimal(8,2) | NULLABLE | | Product length |
| deleted_at | timestamp | NULLABLE | | Soft delete timestamp |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Indexes:**
- `products_slug_unique` UNIQUE on `slug`
- `products_sku_unique` UNIQUE on `sku`
- `products_slug_index` on `slug`
- `products_is_active_index` on `is_active`
- `products_is_featured_index` on `is_featured`
- `products_category_id_index` on `category_id`
- `products_price_index` on `price`

**Relationships:**
- Belongs to `category` (Category)
- Has many `cart` items (Cart)
- Has many `wishlist` items (Wishlist)
- Has many `order_items` (OrderItem)

---

## Table: `carts`

Shopping cart items for authenticated users.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique cart item ID |
| user_id | bigint(20) UNSIGNED | NOT NULL, FK → users.id ON DELETE CASCADE | | Associated user |
| product_id | bigint(20) UNSIGNED | NOT NULL, FK → products.id ON DELETE CASCADE | | Associated product |
| quantity | int(11) | NOT NULL | 1 | Quantity of the product |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Indexes:**
- `carts_user_id_product_id_unique` UNIQUE on (`user_id`, `product_id`)

**Relationships:**
- Belongs to `user` (User)
- Belongs to `product` (Product)

---

## Table: `wishlists`

Wishlist items for authenticated users.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique wishlist item ID |
| user_id | bigint(20) UNSIGNED | NOT NULL, FK → users.id ON DELETE CASCADE | | Associated user |
| product_id | bigint(20) UNSIGNED | NOT NULL, FK → products.id ON DELETE CASCADE | | Associated product |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Indexes:**
- `wishlists_user_id_product_id_unique` UNIQUE on (`user_id`, `product_id`)

**Relationships:**
- Belongs to `user` (User)
- Belongs to `product` (Product)

---

## Table: `addresses`

Shipping/billing addresses for users.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique address ID |
| user_id | bigint(20) UNSIGNED | NOT NULL, FK → users.id ON DELETE CASCADE | | Associated user |
| label | varchar(50) | NULLABLE | | Address label (e.g., "Home", "Work") |
| full_name | varchar(255) | NOT NULL | | Recipient full name |
| phone | varchar(20) | NOT NULL | | Recipient phone number |
| address_line1 | varchar(255) | NOT NULL | | Street address line 1 |
| address_line2 | varchar(255) | NULLABLE | | Street address line 2 |
| city | varchar(100) | NOT NULL | | City |
| state | varchar(100) | NULLABLE | | State/Province |
| postal_code | varchar(20) | NULLABLE | | ZIP/Postal code |
| country | varchar(100) | NOT NULL | 'US' | Country code |
| is_default | tinyint(1) | NOT NULL | 0 | Whether this is the default address |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Relationships:**
- Belongs to `user` (User)
- Has many `orders`

---

## Table: `orders`

Customer orders.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique order ID |
| order_number | varchar(50) | NOT NULL, UNIQUE, INDEX | | Human-readable order number |
| user_id | bigint(20) UNSIGNED | NOT NULL, FK → users.id ON DELETE CASCADE | | Customer who placed the order |
| address_id | bigint(20) UNSIGNED | NULLABLE, FK → addresses.id ON DELETE SET NULL | | Shipping address |
| status | varchar(50) | NOT NULL, INDEX | 'pending' | Order status (pending, confirmed, processing, shipped, delivered, cancelled) |
| subtotal | decimal(10,2) | NOT NULL | 0.00 | Subtotal before shipping/tax |
| shipping_cost | decimal(10,2) | NOT NULL | 0.00 | Shipping cost |
| tax | decimal(10,2) | NOT NULL | 0.00 | Tax amount |
| discount | decimal(10,2) | NOT NULL | 0.00 | Discount amount |
| total | decimal(10,2) | NOT NULL | 0.00 | Grand total |
| notes | text | NULLABLE | | Order notes |
| payment_method | varchar(50) | NULLABLE | | Payment method used |
| payment_status | varchar(50) | NOT NULL, INDEX | 'pending' | Payment status (pending, paid, failed, refunded) |
| shipping_method | varchar(100) | NULLABLE | | Shipping method |
| tracking_number | varchar(100) | NULLABLE | | Shipping tracking number |
| shipped_at | datetime | NULLABLE | | When the order was shipped |
| delivered_at | datetime | NULLABLE | | When the order was delivered |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Indexes:**
- `orders_order_number_unique` UNIQUE on `order_number`
- `orders_order_number_index` on `order_number`
- `orders_status_index` on `status`
- `orders_payment_status_index` on `payment_status`

**Relationships:**
- Belongs to `user` (User)
- Belongs to `address` (Address)
- Has many `items` (OrderItem)

---

## Table: `order_items`

Individual line items within an order.

| Column | Type | Constraints | Default | Description |
|--------|------|-------------|---------|-------------|
| id | bigint(20) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | | Unique order item ID |
| order_id | bigint(20) UNSIGNED | NOT NULL, FK → orders.id ON DELETE CASCADE | | Associated order |
| product_id | bigint(20) UNSIGNED | NULLABLE, FK → products.id ON DELETE SET NULL | | Associated product (nullable if product is deleted) |
| product_name | varchar(255) | NOT NULL | | Product name at time of order |
| price | decimal(10,2) | NOT NULL | | Unit price at time of order |
| quantity | int(11) | NOT NULL | | Quantity ordered |
| subtotal | decimal(10,2) | NOT NULL | | Line item subtotal (price × quantity) |
| created_at | timestamp | NULLABLE | | Record creation timestamp |
| updated_at | timestamp | NULLABLE | | Record update timestamp |

**Relationships:**
- Belongs to `order` (Order)
- Belongs to `product` (Product)

---

## Entity Relationship Diagram (Text)

```
users
  ├── cart (1:N)
  │     └── products (N:1)
  ├── wishlist (1:N)
  │     └── products (N:1)
  ├── addresses (1:N)
  │     └── orders (1:N)
  └── orders (1:N)
        └── order_items (1:N)
              └── products (N:1)

categories
  ├── parent (self-referencing N:1)
  ├── children (self-referencing 1:N)
  └── products (1:N)
```

---

## Table Summary

| # | Table Name | Engine | Rows | Purpose |
|---|------------|--------|------|---------|
| 1 | users | InnoDB | - | User accounts |
| 2 | password_reset_tokens | InnoDB | - | Password reset tokens |
| 3 | sessions | InnoDB | - | User sessions |
| 4 | categories | InnoDB | - | Product categories |
| 5 | products | InnoDB | - | Product inventory |
| 6 | carts | InnoDB | - | Shopping cart items |
| 7 | wishlists | InnoDB | - | Wishlist items |
| 8 | addresses | InnoDB | - | User addresses |
| 9 | orders | InnoDB | - | Customer orders |
| 10 | order_items | InnoDB | - | Order line items |