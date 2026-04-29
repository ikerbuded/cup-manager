# 🏆 CupManager: Sistema de Gestió de Tornejos Escolars

An efficient web application built with **Symfony** to manage the annual football tournament at my local High School. This project digitizes the entire process, from team registration to real-time standings and knockout stages.

## 🌟 Project Context

For over 4 years, I participated in these sports conferences. I developed this tool out of personal initiative to solve the complexity of manual score tracking and to provide students with a public, real-time portal to follow the competition.

## 🚀 Key Features

- **Hybrid Tournament Logic:** Automated point calculation for **Group Stages** (Wins/Draws/Losses) and seamless transition to **Knockout Stages** (Semi-finals and Finals).
- **Audit Trail (Log System):** A custom `LogService` records every administrative change (score updates, deletions, etc.) to ensure transparency and data integrity.
- **Admin Dashboard:** Secure area for managing teams, matches, and viewing activity logs.
- **Modular UI:** Built with **Twig Components** for high reusability and a clean, responsive design.

## 🛠️ Technical Stack (Preview)

- **Backend:** Symfony Framework (PHP 8.2+)
- **Database:** Doctrine ORM (MySQL)
- **Security:** Role-Based Access Control (RBAC)

## 🔧 Installation & Setup

Follow these steps to run the project locally:

1. **Clone the repository:**
   git clone https://github.com/[TU_USUARIO]/[NOMBRE_DEL_REPO].git

2. **Install dependencies:**
   composer install

3. **Environment Configuration:**
   cp .env .env.local

4. **Database Initialization:**
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   php bin/console doctrine:fixtures:load

5. **Start the server:**
   symfony serve

---

_Developed with ❤️ as a contribution to my school community._
