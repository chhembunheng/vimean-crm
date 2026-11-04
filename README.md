# Pointer Asia — Real Estate CRM & Property Management System

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![License](https://img.shields.io/badge/License-Proprietary-0B2545?style=for-the-badge)](#)

A modern, tech-enabled **Real Estate CRM & Property Management Solution** engineered specifically for **Pointer Property Co., Ltd. (Pointer Asia)** — Cambodia's premier tech-driven real estate agency and property advisory consultancy ([pointerasia.com.kh](https://pointerasia.com.kh)).

---

## 🏢 Designed for Pointer Asia

This platform is tailored to support Pointer Asia's multi-stream real estate operations across **Phnom Penh**, **Siem Reap**, and major provincial hubs:

1. **Brokerage & Agency CRM:**
   - Property listing management (Condominiums, Borey Link Houses, Shophouses, Twin Villas, Queen/Single Villas, Commercial Land & Grade A Offices).
   - Inquiries & lead pipeline tracking from website, mobile apps, and direct walk-ins.
   - Viewing logs, negotiations, and booking deposit settlements.

2. **Full Tenancy & Property Management (PM):**
   - Tenancy lease contracts lifecycle (Move-in inspection, active leases, renewal, move-out handover).
   - Automated rent collection and utility invoicing (EDC electricity, water, management/sinking fund fees).
   - Deposit management, deductions, and landlord disbursement reporting.

3. **Cambodian Market Native:**
   - **Dual-Currency Billing:** Seamless transactions in **USD ($)** and **Khmer Riel (KHR ៛)** with live National Bank of Cambodia exchange rate tracking.
   - **Bilingual Interface:** Full native support for **English** and **Khmer (ភាសាខ្មែរ)**.
   - **Local Payment Support:** Designed for ABA Bank & Bakong KHQR workflows.

---

## 👥 Lead Developer

- **CHHEM BUNHENG** — Lead Software Engineer ([@chhembunheng](https://github.com/chhembunheng))

---

## 🚀 Key Modules & Architecture

### 1. Executive Telemetry Dashboard
- Real-time occupancy rate across managed towers and residential boreys.
- Monthly gross collections, rental yields, and 6-month financial trajectory charts (powered by Chart.js).
- Property status breakdown (Available, Reserved, Rented, Sold, Under Maintenance, Turnover Prep).
- Daily tenant move-ins, inspections, and recent contract registers.

### 2. Properties & Unit Inventory
- Detailed categorization: High-rise Condos (Urban Village, BKK1 Premier), Gated Boreys (Peng Huoth, Chip Mong 271), Commercial Offices, and Land plots.
- Multi-tier rental and sale benchmark pricing matrix.
- Interactive unit availability matrix.

### 3. CRM & Client Management
- Client Directory: Buyers, Tenants, Landlords/Property Owners, and Expat/Foreign Investors.
- National ID and Passport compliance validation (FPCS alignment).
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

- **Backend:** Laravel 12.x, PHP 8.2+, MySQL / SQLite
- **Security & Auth:** Tymon JWT Auth, Two-Factor Authentication (2FA), CSRF & Abilities Middleware
- **Frontend:** Tailwind CSS v3, Bootstrap 5 components, Alpine.js, Chart.js, FontAwesome 6 Pro
- **Data Engine:** Yajra DataTables (Server-side rendering, export to Excel & PDF)
- **Caching & Performance:** Response Cache, Database Cache, Session management

---

## ⚡ Quick Start & Demo Setup

### 1. Environment Configuration
The application comes pre-configured with a lightweight SQLite database for instant demoing:
```bash
# Verify .env configuration
cp .env.example .env
php artisan key:generate
php artisan jwt:secret --force
```

### 2. Database Migration & Realistic Real Estate Seeder
Populate the system with authentic Cambodian properties (Urban Village, BKK1, Peng Huoth, Chip Mong 271), clients, and active leases:
```bash
php artisan migrate:fresh --seed
```

### 3. Start Local Development Server
```bash
php artisan serve
```
Open your browser and navigate to: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🔑 Demo Access Credentials

| Role | Username | Password | Email | Access Scope |
| :--- | :--- | :--- | :--- | :--- |
| **Executive Administrator** | `admin` | `password` | `admin@pointerasia.com` | Full Administrative & System Access |
| **Property Manager** | `manager` | `password` | `manager@pointerasia.com` | Listings, Leases, Invoices & Reports |
| **Sales Consultant** | `agent` | `password` | `agent@pointerasia.com` | Client Leads, Bookings & Properties |
| **Real Estate Accountant** | `accountant` | `password` | `accountant@pointerasia.com` | Invoices, Payments, Billing & Rates |

---

## 💡 Demo Interview Walkthrough Strategy (For Pointer Asia)

When demoing this project during your interview with the **Pointer Asia** team:

1. **Highlight Pointer Branding:**
   - Point out the Pointer corporate logo, office address (*The Point Community Mall, Mao Tse Toung Blvd*), and official hotline (`+855 10 887 336`).
   - Switch between **English** and **ភាសាខ្មែរ** in the top navigation bar to demonstrate full bilingual readiness.

2. **Show the Real Estate Dashboard:**
   - Present the live occupancy rate (35.3%), monthly rental collections ($11,553.00), and the 6-month financial trajectory chart.
   - Explain how this empowers leadership (like CEO Nguon Chhayleang) to monitor agency performance at a glance.

3. **Walk Through a Tenancy Lifecycle:**
   - Navigate to **Properties & Units** &rarr; Show listings in *Urban Village Tower B*, *BKK1 Premier*, and *Borey Peng Huoth*.
   - Navigate to **Tenancy & Leases** &rarr; Show active leases, monthly rent calculations, and move-in/move-out workflows.

4. **Demonstrate CRM & Leads:**
   - Show how client requirements (budget, preferred Khan/Sangkat, national vs international investors) are tracked to close deals faster.

5. **Billing & Dual-Currency:**
   - Display a generated rent invoice with USD and KHR conversion based on the current exchange rate.

---

## 📄 License & Ownership

Developed by **CHHEM BUNHENG** for professional demonstration to **Pointer Property Co., Ltd. (Pointer Asia)**.
