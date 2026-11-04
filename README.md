# Vimean CRM — Enterprise Real Estate & Property Management Cloud

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![License](https://img.shields.io/badge/License-Proprietary-0B2545?style=for-the-badge)](#)

**Vimean CRM (វិមាន)** is a next-generation, enterprise-grade **Real Estate CRM & Property Management Cloud** engineered specifically for Cambodia's rapidly evolving property market. 

Named after **"Vimean" (វិមាន)** — the classical Khmer hallmark of grand architecture, luxury mansions, and premier estates — the platform empowers real estate agencies, master developers, and property asset managers to streamline lead-to-close sales pipelines, Borey and high-rise tenancies, and dual-currency utility invoicing.

---

## 🏛️ What Makes Vimean Unique in Cambodia?

1. **Brokerage & Agency CRM Pipeline:**
   - Property listing management: Condominiums, Borey Link Houses, Shophouses, Twin Villas, Queen/Single Villas, Commercial Land plots, and Grade A Corporate Offices.
   - Omnichannel lead capture: Web portal, mobile app inquiries, Telegram, Facebook campaigns, and walk-in client tracking.
   - Viewing logs, client budget matching, and reservation booking deposit management.

2. **Full Tenancy & Property Management (PM):**
   - End-to-end lease agreement lifecycle: Move-in checklist, active tenancy monitoring, automated lease extensions, and move-out inspection settlements.
   - Dual-currency rent collection: Live automated conversions between **USD ($)** and **Khmer Riel (KHR ៛)** using National Bank of Cambodia (NBC) benchmark rates.
   - Building utility and facility management: Invoicing for EDC electricity, clean water, and sinking fund / management fees.
   - Deposit safeguarding and landlord disbursement statements.

3. **Cambodian Market Native Features:**
   - **Bilingual Interface:** Seamless 1-click toggle between **English** and **ភាសាខ្មែរ** across all menus, forms, and analytical tables.
   - **Local Financial Workflows:** Tailored for ABA Bank and Bakong KHQR digital payment methods.
   - **Regulatory Compliance:** Aligned with FPCS foreign tenant tracking and CVEA real estate standards.

---

## 👥 Engineering & Architecture

- **Lead Software Engineer:** **CHHEM BUNHENG** ([@chhembunheng](https://github.com/chhembunheng))

---

## 🚀 Core Modules

### 1. Executive Telemetry Dashboard
- Real-time occupancy rate across managed towers and residential boreys.
- Monthly gross collections, rental yields, and 6-month financial trajectory curves (powered by Chart.js).
- Unit status breakdown: Available (ទំនេរ), Reserved (កក់ប្រាក់), Rented (ជួលរួច), Sold (លក់ដាច់), Under Maintenance (កំពុងជួសជុល), Turnover Prep (កំពុងរៀបចំ).
- Daily tenant move-ins, inspections, and recent contract registers.

### 2. Properties & Unit Inventory
- Developments & Towers: High-rise Condos (Urban Village, BKK1 Premier), Master Boreys (Peng Huoth, Chip Mong Landmark 271), Commercial Offices, and Land plots.
- Multi-tier rental and sale benchmark pricing matrix.
- Interactive unit availability matrix.

### 3. CRM & Client Management
- Client Directory: Buyers, Tenants, Landlords/Property Owners, and Expat/Foreign Investors.
- National ID and Passport compliance validation.
- Client interaction history and preferred property search criteria.

### 4. Tenancy Leases & Deal Registry
- Move-in / check-in digital agreement logging.
- Lease term extension and rate adjustment.
- Move-out checkout, key return, and damage inspection settlement.
- Cancelled / voided deal auditing.

### 5. Invoicing & Rent Collection
- Automated invoice generation for monthly rents and building service fees.
- Payment tracking: KHQR, Bank Transfer, Card, and Cash.
- Partial payment reconciliation and overdue payment flagging.

### 6. Administration & Security
- Role-Based Access Control (RBAC): Administrator, Property Manager, Sales Consultant, Property Inspector, Facility Technician, Real Estate Accountant.
- Complete system audit trail with IP, user agent, and timestamp logging.
- Granular permission matrix per navigation route.

---

## 🛠️ Technology Stack

- **Backend:** Laravel 12.x, PHP 8.2+, MySQL / MariaDB (Database: `vimean_crm`)
- **Security & Auth:** Tymon JWT Auth, Two-Factor Authentication (2FA), CSRF & Abilities Middleware
- **Frontend:** Tailwind CSS v3, Bootstrap 5, Alpine.js, Chart.js 4, FontAwesome 6 Pro
- **Data Engine:** Yajra DataTables (Server-side rendering, export to Excel & PDF)
- **Asset Pipeline:** Vite 7 (Compiled production assets)

---

## ⚡ Quick Start

```powershell
cd c:\Project\pointer-crm
php artisan serve
```
Open your browser and navigate to: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🔑 Demo Access Credentials

| Role | Username | Password | Email | Access Scope |
| :--- | :--- | :--- | :--- | :--- |
| **Executive Administrator** | `admin` | `password` | `admin@vimean.com.kh` | Full Administrative & System Access |
| **Property Manager** | `manager` | `password` | `manager@vimean.com.kh` | Listings, Leases, Invoices & Reports |
| **Sales Consultant** | `frontdesk` | `password` | `agent@vimean.com.kh` | Client Leads, Bookings & Properties |
| **Real Estate Accountant** | `accounting` | `password` | `accountant@vimean.com.kh` | Invoices, Payments, Billing & Rates |

---

## 📄 License & Ownership

Developed by **CHHEM BUNHENG** as an enterprise-grade real estate solution for the Cambodian market.
