# Abirami Banker Karur - GoldPro ERP

[![Laravel Framework](https://img.shields.io/badge/Framework-Laravel%2012-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](https://opensource.org/licenses/MIT)

A specialized Enterprise Resource Planning (ERP) and Point of Sale (POS) system tailored for jewelry businesses and financial institutions. **GoldPro ERP** provides robust tools for managing weight-based inventory, pawn interest ledgers, and high-fidelity thermal receipt generation.

## 🚀 Key Features

### 💎 Jewelry & Weight-Based POS
- **Bidirectional Weight Sync**: Automatic synchronization between Quantity (units/bags) and Weight (kg) with configurable ratios.
- **Manual Overrides**: Support for manual weight entry with automatic rate recalculation.
- **Rate Management**: Real-time price calculation based on current metal rates and weight.

### 📜 Financial & Pawn Management
- **Interest Ledger**: Automated interest calculation for pawned items and gold loans.
- **Credit/Debt Tracking**: Comprehensive customer and supplier ledgers with "Collected" vs. "Due" amount tracking.
- **Due Analysis**: Advanced reporting for outstanding payments and aging debts.

### 🖨️ Professional Receipt System
- **Thermal Printer Optimization**: Custom-designed 80mm templates (Elegant, Slim) for high-fidelity printing.
- **Dynamic Content**: QR code integration, shop branding, and detailed itemization (Weight, Rate, Quantity).
- **CSS Media Queries**: Specialized print styles to ensure consistent output on various hardware.

### 📦 Inventory & Logistics
- **Multi-Unit Support**: Handle items in grams, kilograms, boxes, and units simultaneously.
- **Opening Stock Management**: Easy initialization of stock across multiple business locations.
- **Audit Trails**: Detailed transaction logs for every sale, purchase, and stock adjustment.

## 🛠️ Tech Stack

- **Core**: [Laravel 12](https://laravel.com) (PHP 8.2+)
- **Database**: MySQL / MariaDB
- **Frontend**: Blade Templates, Vanilla CSS, JavaScript
- **Asset Bundling**: Vite
- **Printing**: Custom CSS @media print engines

## ⚙️ Installation

1. **Clone the repository**:
   ```bash
   git clone https://github.com/NaveenSaran19/abirami-banker-karur.git
   cd abirami-banker-karur
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Update your DB_DATABASE, DB_USERNAME, and DB_PASSWORD in the .env file.*

4. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

5. **Build Assets**:
   ```bash
   npm run build
   ```

6. **Start the Server**:
   ```bash
   php artisan serve
   ```

## 🖥️ Development

To start the development server with hot-reloading for assets:

```bash
npm run dev
```

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---
*Developed for Abirami Banker Karur - Empowering Jewelry Businesses with Modern Technology.*
