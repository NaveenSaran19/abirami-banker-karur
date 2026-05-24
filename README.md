# Abirami Banker Karur - GoldPro ERP

[![Framework: Laravel 12](https://img.shields.io/badge/Framework-Laravel%2012-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP: 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php)](https://www.php.net)
[![Styling: Tailwind CSS 4](https://img.shields.io/badge/Styling-Tailwind%20CSS%204-38BDF8?style=for-the-badge&logo=tailwindcss)](https://tailwindcss.com)
[![Build Tool: Vite](https://img.shields.io/badge/Build-Vite%206-646CFF?style=for-the-badge&logo=vite)](https://vitejs.dev)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](https://opensource.org/licenses/MIT)

**GoldPro ERP** is a modern, high-performance, and specialized Enterprise Resource Planning (ERP) & Point of Sale (POS) system engineered specifically for jewelry businesses, pawn brokers, and gold loan financial institutions. Custom-tailored for **Abirami Banker Karur**, the application manages everything from unit/weight-based inventory, intricate gold pawn interest ledger calculations, customer logs, to specialized high-fidelity 80mm thermal receipt generation.

---

## 🎯 Key Capabilities

### 💎 Weight-Based Jewelry POS
*   **Dual Weight-Quantity Model:** Intelligently links unit counts with physical weights (grams/kilograms). Supports custom ratios per item type.
*   **Flexible Calculations:** Live recalculation of rates based on today's metal pricing, wastage (V.A.), and making charges.
*   **Manual Overrides:** Full capability to override weights or rates at the cash counter with security auditing.

### 📜 Pawn & Gold Loan Engine
*   **Dynamic Interest Ledger:** Automatically tracks and calculates monthly interest based on pawn dates, tenure, and fluctuating rates.
*   **Comprehensive Loan Adjustments:** Support for adding principal payments, renewing terms, issuing top-up loans, or redeeming/closing the ticket entirely.
*   **Audit-Safe Rollbacks:** Easily reverse incorrect interest entries or accidental loan closures using integrated transaction undo tools.

### 📊 BI & Advanced Reporting
*   **Customer Audit Trails:** Detailed view of each customer's complete history, integrating active sales, credit dues, and active pawn loans.
*   **Due & Aging Analysis:** Financial reports tracking outstanding dues, credit limits, and expected collection periods.
*   **Multi-View Registers:** Deep reports for pawn books, redemption logs, closed accounts, and overall sales registries.

### 🖨️ High-Fidelity 80mm Thermal Receipts
*   **Pixel-Perfect Printing:** Custom print engine featuring CSS `@media print` optimized for standard POS hardware.
*   **Dynamic Branding:** Real-time generation of receipt titles, custom shop slogans, QR codes for digital verification, and item breakdown.

---

## 🏗️ Architecture & Technology Stack

GoldPro ERP uses a state-of-the-art tech stack focused on extreme performance, sleek visuals, and security:

```mermaid
graph TD
    A[Tailwind CSS v4 & Vanilla JS] -->|Vite Asset Bundler| B(Laravel 12 Blade Views)
    B -->|Unified Auth Middleware| C{Laravel 12 Router}
    C -->|Controllers| D[Dashboard, Pawn, Sale, Report Controllers]
    D -->|Eloquent ORM| E[MySQL / MariaDB Database]
    D -->|@media print CSS Engine| F[80mm Thermal Receipts Output]
```

### Stack Details
*   **Backend:** PHP `8.2+` powered by **Laravel 12**
*   **Database:** **MySQL 8.0+** / **MariaDB**
*   **Frontend:** **Tailwind CSS 4.0** (using `@tailwindcss/vite` plugin), custom JavaScript, Blade templating engine
*   **Asset Pipeline:** **Vite** for fast, optimized production bundles
*   **Concurrency Engine:** Multi-process supervisor integration for hot-reloading development (Vite + Web Server + Queue worker + Logs Pail simultaneously)

---

## 🗄️ Database Architecture & Domain Models

The relational database structure is designed for maximum consistency. Relationships are defined below:

```mermaid
erDiagram
    CUSTOMER ||--o{ SALE : "makes"
    CUSTOMER ||--o{ PAWN : "pledges"
    SALE ||--|{ SALE_ITEM : "contains"
    PAWN ||--|{ PAWN_ITEM : "includes"
    PAWN ||--o{ PAWN_PAYMENT : "recovers"
    PAWN_ITEM ||--o{ PAWN_PAYMENT : "associated with"
    SETTING ||--|| SETTING : "stores key-value config"
```

### Models & Attributes

1.  **`Customer`**: Holds primary account information, phone numbers, and KYC details (`kyc_type`, `kyc_no`).
2.  **`Product`**: Represents the static jewelry inventory items (e.g., chains, rings, coins) with default weights.
3.  **`Sale`**: Stores transactions for sold products, keeping track of `total_amount`, `paid_amount`, and `due_amount` for credit tracking.
4.  **`SaleItem`**: Individual items linked to a `Sale`, tracking current gold rates, weight, and quantity.
5.  **`Pawn`**: Represents a gold pawn ticket containing `ticket_no`, `pawn_date`, `total_amount`, `interest_rate`, and `status` (`Active`, `Redeemed`).
6.  **`PawnItem`**: The gold items deposited as collateral (e.g., bangles, necklaces) with their weights and description.
7.  **`PawnPayment`**: Individual records of transactions on the pawn ticket, categorizing payment type (`interest`, `principal`, `additional`).

---

## ⚙️ Fast Installation & Set Up

We have streamlined the setup process using custom composer commands. Complete the steps below to run GoldPro ERP locally:

### 1. Prerequisites
Ensure you have **PHP 8.2+**, **Composer**, **Node.js**, and a **MySQL** server installed on your system.

### 2. Download and Enter Project
```bash
git clone https://github.com/NaveenSaran19/abirami-banker-karur.git
cd abirami-banker-karur
```

### 3. Automated One-Command Installation
Run our smart composer setup script which installs backend packages, configures `.env`, generates app keys, sets up database migrations, installs node packages, and compiles front-end assets:
```bash
composer run-script setup
```

### 4. Configure Database (Optional)
If your database credentials differ from default localhost settings, edit the generated `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jewel
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Running Database Seeders
To add default mock users or reference testing profiles to the system:
```bash
php artisan db:seed
```

---

## 🖥️ Professional Development Workflow

For the ultimate developer experience, use our custom multi-threaded development command. It boots the PHP local server, a dedicated queue worker, Laravel Pail log output, and the Vite compilation engine under a unified console output:

```bash
composer run-script dev
```

### Command Console Colors:
*   `server` (Light Blue): PHP application server
*   `queue` (Purple): Queue listeners & background workers
*   `logs` (Red): Real-time error/debug logging
*   `vite` (Orange): Frontend hot-reloading pipeline

---

## 📄 License & Attribution

This enterprise codebase is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

*Crafted with precision for **Abirami Banker Karur** - Powering Jewelry Businesses with Modern Technology.*
