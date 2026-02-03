# 🛒 Acme Widget Co. — Sales Basket System

> A fullstack proof-of-concept e-commerce basket system built with Laravel 12 and React

---

## 📋 Table of Contents

- [Project Overview](#-project-overview)
- [Business Rules](#-business-rules)
- [Technical Stack](#-technical-stack)
- [Architecture](#-architecture)
- [API Contract](#-api-contract)
- [Getting Started](#-getting-started)
- [Testing](#-testing)
- [Project Structure](#-project-structure)

---

## 🎯 Project Overview

This project implements a **proof-of-concept sales basket system** for Acme Widget Co. with the following principles:

- ✅ **Backend is the single source of truth** — All pricing calculations happen server-side
- ✅ **Frontend never performs math** — UI only renders values from the backend
- ✅ **Clean separation of concerns** — Backend handles business logic, frontend handles presentation
- ✅ **Extensible offer system** — Pluggable promotion strategies using the Strategy Pattern
- ✅ **Money safety** — All calculations use **integer cents** to avoid floating-point errors

---

## 💼 Business Rules

### Product Catalog

| Product       | Code | Price   |
|---------------|------|---------|
| Red Widget    | R01  | $32.95  |
| Green Widget  | G01  | $24.95  |
| Blue Widget   | B01  | $7.95   |

### 🚚 Delivery Rules

Shipping cost is calculated based on the basket subtotal:

| Order Subtotal | Shipping Cost |
|----------------|---------------|
| Under $50      | $4.95         |
| $50 - $89.99   | $2.95         |
| $90 or more    | **FREE**      |

### 🎁 Promotion Rules

**Initial Offer:** Buy one Red Widget (R01), get the second one **50% off**

#### Discount Behavior:
- **2 Red Widgets** → Second widget is 50% off
- **3 Red Widgets** → Only the second is discounted (third is full price)
- **4 Red Widgets** → Second and fourth are discounted
- Discount applies **once per pair**

#### Example Calculation:
```
Basket: R01 + R01

Item 1 (R01):  $32.95
Item 2 (R01):  $16.47  ← 50% discount
-----------------------
Subtotal:      $49.42
Shipping:      $4.95   ← Under $50
-----------------------
Total:         $54.37
```

---

## 🛠 Technical Stack

### Backend
- **Framework:** Laravel 12
- **Language:** PHP 8.4
- **Testing:** PHPUnit 11
- **Architecture:** Domain-driven design with Strategy Pattern

### Frontend
- **Framework:** React 19
- **SSR:** Inertia.js 2
- **Build Tool:** Vite 7
- **Styling:** Tailwind CSS 4
- **UI Components:** Radix UI

### Architecture Philosophy

> **Why Inertia.js?**  
> This project uses Laravel + Inertia.js to keep a clean monolithic structure while ensuring all pricing rules remain exclusively in the backend domain layer. The frontend never performs calculations—it only renders values provided by the server, maintaining the single source of truth principle.

### Money Handling
All monetary values are stored and calculated as **integer cents** to prevent rounding errors:

```php
$32.95 → 3295 cents
$4.95  → 495 cents
```

---

## 🏗 Architecture

### Backend Modules

The backend is organized into domain-focused modules:

```
app/Services/
├── Catalog/         # Product management
├── Basket/          # Cart logic
├── Offers/          # Promotion strategies
└── Delivery/        # Shipping calculation
```

### Offer System (Strategy Pattern)

All promotions implement a shared interface:

```php
interface OfferInterface
{
    public function apply(array $cartLines): OfferResult;
}
```

**Current Implementations:**
- `BuyOneGetSecondHalfPriceOffer` — Targets product code **R01**

Offers are applied in a **pipeline**, making the system easily extensible for future promotions.

### Delivery Calculator

Delivery rules are implemented in a dedicated class:

```php
class DeliveryCalculator
{
    public function calculate(int $subtotalCents): int;
}
```

Configuration is managed via `config/delivery.php`.

---

## 📡 API Contract

The frontend communicates with the backend via REST API.

### `GET /api/products`

Returns the product catalog:

```json
[
    {
        "code": "R01",
        "name": "Red Widget",
        "price_cents": 3295,
        "formatted_price": "$32.95"
    },
    {
        "code": "G01",
        "name": "Green Widget",
        "price_cents": 2495,
        "formatted_price": "$24.95"
    },
    {
        "code": "B01",
        "name": "Blue Widget",
        "price_cents": 795,
        "formatted_price": "$7.95"
    }
]
```

### `POST /api/checkout/total`

**Request:**
```json
{
    "items": [
        { "code": "R01", "quantity": 2 },
        { "code": "B01", "quantity": 1 }
    ]
}
```

**Response:**
```json
{
    "subtotal_cents": 7390,
    "discounts": [
        {
            "code": "BUY1_GET2_HALF_R01",
            "amount_cents": 1647,
            "description": "Buy 1 get 2nd half price for R01"
        }
    ],
    "shipping_cents": 495,
    "total_cents": 6238,
    "formatted": {
        "subtotal": "$73.90",
        "discounts": [
            {
                "code": "BUY1_GET2_HALF_R01",
                "amount": "$16.47"
            }
        ],
        "shipping": "$4.95",
        "total": "$62.38"
    }
}
```

---

## 🚀 Getting Started

### Prerequisites

- **PHP 8.2+** (8.4 recommended)
- **Composer**
- **Node.js 18+**
- **npm** or **yarn**

### Optional: Laravel Herd

For easy PHP version management, consider installing [Laravel Herd](https://herd.laravel.com):

- ✅ Easy PHP version switching
- ✅ Built-in local domain management
- ✅ Optimized for Laravel development

### Installation

#### 1. Clone and Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Set up environment
cp .env.example .env
php artisan key:generate
```

#### 2. Configure Database

```bash
# Create SQLite database (or configure your preferred DB in .env)
touch database/database.sqlite

# Run migrations
php artisan migrate
```

#### 3. Seed Product Catalog (Optional)

```bash
php artisan db:seed
```

### Running the Application

#### Development Mode

Run backend and frontend concurrently:

```bash
composer run dev
```

This starts:
- **Laravel server:** `http://localhost:8000`
- **Vite dev server:** Auto-proxied through Laravel
- **Queue worker:** For background jobs

#### Run Separately

**Backend only:**
```bash
php artisan serve
```

**Frontend only:**
```bash
npm run dev
```

---

## 🧪 Testing

### Run All Tests

```bash
composer test
```

This runs:
1. PHP CS Fixer linting
2. PHPUnit test suite

### Run Tests Only

```bash
php artisan test
```

### Test Coverage

Tests include:

- ✅ Unit tests for delivery calculator
- ✅ Unit tests for promotion offers
- ✅ Feature tests for API endpoints
- ✅ Validation of all assignment example baskets

### Example Test Cases

The following basket totals are validated by tests:

| Basket                      | Expected Total |
|-----------------------------|----------------|
| B01, G01                    | **$37.85**     |
| R01, R01                    | **$54.37**     |
| R01, G01                    | **$60.85**     |
| B01, B01, R01, R01, R01     | **$98.27**     |

---

## 📁 Project Structure

### Domain-Driven Organization

```
acme_widget/
├── app/
│   ├── Domain/
│   │   ├── Basket/
│   │   │   ├── Basket.php
│   │   │   └── BasketLine.php
│   │   ├── Catalog/
│   │   │   ├── Models/
│   │   │   │   └── Product.php
│   │   │   └── CatalogProvider.php
│   │   ├── Offers/
│   │   │   ├── OfferInterface.php
│   │   │   ├── OfferResult.php
│   │   │   └── BuyOneGetSecondHalfOffer.php
│   │   └── Delivery/
│   │       └── DeliveryCalculator.php
│   │
│   └── Http/
│       └── Controllers/
│           └── Api/
│               ├── ProductController.php
│               └── CheckoutController.php
│
├── config/
│   └── delivery.php         # Shipping rules
│
├── database/
│   ├── migrations/
│   │   └── create_products_table.php
│   └── seeders/
│       └── ProductSeeder.php
│
├── resources/
│   └── js/
│       ├── Pages/
│       │   └── Shop.tsx
│       └── Components/
│           ├── ProductCard.tsx
│           └── CartSidebar.tsx
│
├── routes/
│   ├── web.php
│   └── api.php              # API routes
│
└── tests/
    ├── Unit/
    │   ├── DeliveryCalculatorTest.php
    │   └── OffersTest.php
    └── Feature/
        └── CheckoutApiTest.php
```

---

## 🎨 Frontend UI Design

The UI follows a simple, clean layout:

- **Left side:** Product grid with add/remove quantity controls
- **Right side:** Sticky cart sidebar showing:
  - Selected items with quantities
  - Subtotal
  - Applied discounts
  - Shipping cost
  - **Final total**

### Cart Update Flow

```
User changes quantity
    ↓
Frontend sends codes + quantities to backend
    ↓
Backend recalculates totals and applies offers
    ↓
Frontend receives updated totals
    ↓
UI re-renders with new values
```

---

## 🔮 Future Extensions

Possible improvements:

- 📦 Database-backed product catalog with admin panel
- 💾 Persistent carts and order history
- 🎯 Multiple promotion types (BOGO, percentage off, coupon codes)
- 🧪 Frontend E2E tests (Playwright, Cypress)
- 🚀 CI/CD pipeline with GitHub Actions
- 📱 Mobile app using the same API

---

## 🧠 Design Assumptions

- ✅ Frontend **never** calculates prices
- ✅ Backend **always** validates product codes
- ✅ Cart state is **ephemeral** unless extended with database persistence
- ✅ Offer logic is **stateless** and **modular**
- ✅ All monetary calculations use **integer cents**

---

## 📝 License

MIT License — Open source for educational purposes.

---

## 👨‍💻 Contributing

This is a proof-of-concept project. Feedback and improvements are welcome!

---

**Built with ❤️ using Laravel and React**
