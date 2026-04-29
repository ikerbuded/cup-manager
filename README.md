# 🏆 CupManager: Professional Tournament Management System

An efficient web application built with Symfony to manage school football tournaments. It transitions manual sports administration into a real-time digital experience, handling everything from team registration to complex knockout stage transitions.

## 📖 Extended Documentation

For a deep dive into the architecture, service layer logic, and database schema, visit the official Project Wiki:
👉 [https://deepwiki.com/ikerbuded/cup-manager](https://deepwiki.com/ikerbuded/cup-manager)

---

## 🚀 Key Professional Features

### ⚙️ Hybrid Tournament Engine

The system manages the lifecycle of a competition through two distinct phases:

- Group Stage (Lliga): Automated point calculations (3 for Win, 1 for Draw) and real-time standings based on goal difference.
- Knockout Stage (Fase Final): Intelligent management of semi-finals and finals, ensuring progression logic is maintained.

### 🛡️ Administrative Audit Trail

A core feature of the system is the LogService. Every sensitive action (score modification, team deletion, etc.) is recorded with:

- Traceability: Timestamp and User ID.
- Integrity: Detailed description of the modified entity.
- Transparency: An admin-only Activity Log Viewer.

### 🎨 Modern Frontend Stack (Symfony UX)

- AssetMapper: Modern asset management without Node.js dependencies.
- Twig Components: Modular UI for consistent rendering of match cards and standings tables.
- Responsive Design: Optimized for mobile use by students during live events.

---

## 🛠️ Technical Architecture

### Core Domain Entities

- Equip: Manages team stats (played, won, lost, points, goals).
- Partit: Handles match data, including score and competition phase.
- ActivitatLog: Stores the audit trail for all administrative actions.
- User: Implements RBAC (Role-Based Access Control) for Admins.

### Service Layer

The business logic is decoupled from controllers. The LogService handles the registration of activities across the application, ensuring a DRY (Don't Repeat Yourself) architecture.

---

## 🔧 Installation & Quick Start

1. Clone & Install:
   git clone [https://github.com/](https://github.com/)ikerbuded/cup-manager.git
   cd cup-manager
   composer install

2. Environment Setup:
   Configure your .env.local. The project supports SQLite by default.
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate

3. Load Demo Data:
   php bin/console doctrine:fixtures:load

4. Run Server:
   symfony serve

---

_Developed by Iker Buded - A contribution to the local school sports community._
