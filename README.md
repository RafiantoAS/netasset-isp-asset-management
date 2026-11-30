# 🚀 NETASSET — ISP Infrastructure & Asset Management System

> A full-stack web-based infrastructure and asset management system designed for Internet Service Provider (ISP) environments, built to centralize physical assets, network resources, virtual infrastructure, topology, lifecycle information, master data, and operational reporting.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?logo=vite&logoColor=white)](https://vite.dev/)
[![Status](https://img.shields.io/badge/Status-Production%20Ready-success)](#-project-status)

---

## 🌐 Live Application

**Production Website:**  
https://netassetcloud.cloud/

NETASSET is deployed as a live Laravel web application and can be explored through the production environment.

---

## 📌 About The Project

NETASSET is a full-stack ISP Infrastructure & Asset Management System created to model how network infrastructure and IT assets can be organized, tracked, and managed through a centralized administrative application.

The system goes beyond a basic CRUD implementation by bringing multiple infrastructure domains into a single application:

- Physical infrastructure
- Network resources
- Virtual resources
- Network topology
- Locations and organizational data
- Customers and providers
- User and department management
- Asset lifecycle and status
- Operational reporting
- System configuration

The project was designed around realistic ISP infrastructure-management workflows, with a strong focus on **data relationships, asset traceability, operational consistency, reusable interfaces, and maintainable application structure**.

---

## 🎯 Project Objectives

NETASSET was developed to demonstrate the ability to:

- Translate an infrastructure-management domain into a functional web application.
- Design a multi-module administrative system with consistent information architecture.
- Build server-side functionality using Laravel and PHP.
- Design and manage relational data using MySQL.
- Implement authenticated application workflows.
- Manage physical, network, and virtual infrastructure within a unified system.
- Apply validation and domain-specific business rules.
- Provide reporting and export capabilities.
- Build reusable UI patterns for data-heavy administrative interfaces.
- Deploy and maintain a production web application.

---

## ✨ Key Features

### 📊 Dashboard

- ISP infrastructure overview
- Asset statistics
- Asset distribution by type
- Lifecycle/status summary
- Physical asset overview
- Network resource overview
- Virtual resource overview
- System health indicators
- Quick access to major application modules

### 🖥️ Physical Asset Management

NETASSET provides dedicated management for infrastructure equipment including:

- Routers
- Switches
- Servers
- OLTs
- Equipment
- Racks

Capabilities include:

- Create, view, update, and delete workflows
- Asset identification
- Serial number tracking
- Asset type and status information
- Location relationships
- Asset detail views
- Search and filtering
- Lifecycle management
- Infrastructure-oriented metadata

### 🌐 Network Resource Management

The application manages core network resources including:

- IP Pools
- IP Addresses
- VLANs
- ASNs
- Network Interfaces

The system is designed to maintain relationships between network resources and infrastructure assets while presenting network information through structured administrative interfaces.

### ☁️ Virtual Resource Management

Virtual and logical infrastructure includes:

- Virtual Machines
- VPNs
- Licenses
- Certificates
- Storage

These modules provide structured management of non-physical resources that support ISP infrastructure operations.

### 🗺️ Network Topology

NETASSET includes a dedicated network topology interface for representing relationships between infrastructure assets and network components.

This provides a foundation for understanding how infrastructure components are connected within the environment.

### 📍 Locations & Master Data

Centralized master-data management includes:

- Locations
- Customers
- Providers
- Users
- Departments

This allows infrastructure records to be connected to the organizational and operational context in which they are used.

### 🔄 Lifecycle & Status Management

The system includes lifecycle-oriented management for infrastructure resources:

- Active
- Maintenance
- Retired

Lifecycle information can be used to understand the operational state of infrastructure and support asset-management workflows.

### 📈 Reports & Export

NETASSET includes reporting functionality for operational information such as:

- Asset inventory
- Asset lifecycle
- Assets by location

Supported export formats include:

- Excel
- PDF

### 🔐 Authentication

The application includes authenticated access for protected application areas.

Authentication functionality includes:

- Login
- Logout
- Forgot password
- Password reset
- Protected application routes

User credentials are handled through Laravel's authentication infrastructure and password hashing.

---

## 🧩 Application Modules

```
NETASSET
│
├── 📊 Dashboard
│
├── 🖥️ Physical Assets
│   ├── Routers
│   ├── Switches
│   ├── Servers
│   ├── OLTs
│   ├── Equipment
│   └── Racks
│
├── 🌐 Network Resources
│   ├── IP Pools
│   ├── IP Addresses
│   ├── VLANs
│   ├── ASNs
│   └── Interfaces
│
├── ☁️ Virtual Resources
│   ├── Virtual Machines
│   ├── VPNs
│   ├── Certificates
│   ├── Licenses
│   └── Storage
│
├── 🗺️ Network Topology
│
├── 📍 Master Data
│   ├── Locations
│   ├── Customers
│   ├── Providers
│   ├── Users
│   └── Departments
│
├── 🔄 Lifecycle / Status
│
├── 📈 Reports
│   ├── Asset Inventory
│   ├── Asset Lifecycle
│   └── Assets by Location
│
└── ⚙️ Settings
```

---

## 🏗️ System Architecture

NETASSET follows a conventional Laravel full-stack architecture:

```
┌───────────────────────────────────────────────┐
│                 User / Browser                │
└───────────────────────┬───────────────────────┘
                        │
                        ▼
┌───────────────────────────────────────────────┐
│              Blade / HTML / CSS               │
│                 JavaScript                    │
└───────────────────────┬───────────────────────┘
                        │
                        ▼
┌───────────────────────────────────────────────┐
│                Laravel Routes                 │
│              Authentication Layer             │
└───────────────────────┬───────────────────────┘
                        │
                        ▼
┌───────────────────────────────────────────────┐
│                 Controllers                   │
│          Application / Domain Logic           │
└───────────────────────┬───────────────────────┘
                        │
                        ▼
┌───────────────────────────────────────────────┐
│              Eloquent ORM / Models            │
└───────────────────────┬───────────────────────┘
                        │
                        ▼
┌───────────────────────────────────────────────┐
│                   MySQL                       │
│              Relational Database              │
└───────────────────────────────────────────────┘
```

The frontend build pipeline uses Vite for asset bundling and production builds.

---

## 🗄️ Data & Database Design

The database is structured around interconnected infrastructure domains rather than isolated CRUD tables.

Major data areas include:

- Master data
- Reference and lookup data
- Core assets
- Asset subtype data
- Network resources
- Virtual resources
- Asset relationships
- Assignments
- Lifecycle/status information
- Reporting data

The design supports relationships between infrastructure assets, locations, network resources, and operational records.

### Domain-Oriented Data Model

```
Master Data
    │
    ├── Customers
    ├── Locations
    ├── Providers
    ├── Users
    └── Departments
            │
            ▼
      Physical Assets
            │
    ┌───────┼────────┐
    ▼       ▼        ▼
  Router  Switch   Server
    │       │        │
    └───────┼────────┘
            ▼
    Network Resources
    ├── IP Pools
    ├── IP Addresses
    ├── VLANs
    ├── ASNs
    └── Interfaces
            │
            ▼
    Virtual Resources
    ├── VMs
    ├── VPNs
    ├── Certificates
    ├── Licenses
    └── Storage
```

---

## 📐 Core Business Rules

NETASSET incorporates domain-oriented validation and business rules for infrastructure management, including:

- Asset codes must be unique.
- Serial numbers are optional where the asset model allows logical resources.
- IP addresses must be unique.
- IP addresses must belong to their applicable IP pool.
- Assignments must not overlap.
- Retired assets cannot be assigned.
- An IP address with an active assignment cannot remain in an Available state.
- Physical assets may be associated with a location.
- Logical assets follow different location constraints.
- Infrastructure relationships are represented through dedicated relationship data.
- Audit-oriented activity tracking is supported within the application data model.

These rules help move the project beyond interface-level CRUD into domain-aware application behavior.

---

## 🔐 Authentication & Application Security

The application protects its main operational routes through authenticated access.

Security-related implementation includes:

- Laravel authentication
- Protected application routes
- Password hashing
- Hidden password attributes
- Password reset workflow
- Environment-based configuration
- Separation of environment secrets from source code

> Production credentials and environment secrets are intentionally excluded from the repository.

---

## 🛠️ Technology Stack

### Backend

- PHP 8.2+
- Laravel 12
- Laravel Eloquent ORM

### Database

- MySQL 8.x

### Frontend

- Blade
- HTML5
- CSS3
- JavaScript (ES6+)

### Build Tooling

- Vite
- npm

### Reporting

- Laravel DomPDF
- Laravel Excel

### Development Tools

- Git
- GitHub
- Visual Studio Code
- Figma

### Production Infrastructure

- Hostinger
- Aiven MySQL

---

## 🎨 UI / UX & Design System

NETASSET uses an enterprise-oriented administrative interface designed for information-dense infrastructure workflows.

### Design Principles

- Clear information hierarchy
- Consistent navigation
- Data-dense but readable tables
- Search and filtering
- Structured forms
- Reusable modal patterns
- Status badges and lifecycle indicators
- Detail-oriented asset views
- Technical metadata presentation
- Consistent spacing and typography
- Responsive administrative layouts

### Typography

- Space Grotesk
- Inter
- IBM Plex Mono

IBM Plex Mono is used for technical identifiers and infrastructure-oriented values where a monospace presentation improves readability.

---

## 🔄 Development Phases

NETASSET was developed through multiple stages, progressing from interface design into a functional full-stack production application.

| Phase | Scope | Status |
|---|---|---|
| Phase 1 | Domain analysis & system planning | ✅ Completed |
| Phase 2 | Information architecture & UI/UX design | ✅ Completed |
| Phase 3 | Frontend interface implementation | ✅ Completed |
| Phase 4 | Laravel application development | ✅ Completed |
| Phase 5 | Database schema & migrations | ✅ Completed |
| Phase 6 | Physical asset management | ✅ Completed |
| Phase 7 | Network resource management | ✅ Completed |
| Phase 8 | Virtual resource management | ✅ Completed |
| Phase 9 | Master data & infrastructure relationships | ✅ Completed |
| Phase 10 | Authentication & password recovery | ✅ Completed |
| Phase 11 | Lifecycle, reporting & export functionality | ✅ Completed |
| Phase 12 | Production deployment & environment configuration | ✅ Completed |
| Phase 13 | Production verification & CRUD validation | ✅ Completed |
| Phase 14 | GitHub documentation & portfolio presentation | ✅ Completed |

### Current Development Status

**Core development phases: 100% completed.**

The current repository represents the completed full-stack implementation and production deployment of the NETASSET application.

Future work is limited to optional enhancements, optimization, additional validation, and further feature expansion rather than completion of the core system.

---

## 📂 Project Structure

```
netasset-isp-asset-management/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── ...
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
│
├── .env.example
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

## 💻 Local Development

### Requirements

Before running NETASSET locally, make sure the following are installed:

- PHP 8.2+
- Composer
- Node.js / npm
- MySQL 8.x
- Git

### 1. Clone the repository

```bash
git clone https://github.com/RafiantoAS/netasset-isp-asset-management.git
cd netasset-isp-asset-management
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Create environment configuration

```bash
cp .env.example .env
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

### 5. Configure the database

Update the database variables in `.env` according to your local MySQL environment.

Do not commit the real `.env` file or production credentials.

### 6. Run migrations

```bash
php artisan migrate
```

### 7. Install frontend dependencies

```bash
npm install
```

### 8. Build frontend assets

```bash
npm run build
```

### 9. Start the Laravel development server

```bash
php artisan serve
```

The application will normally be available at:

```
http://127.0.0.1:8000
```

---

## 🚀 Production Deployment

The production application is deployed using:

```
Application
    └── Laravel 12
          │
          ├── PHP Runtime
          │
          ├── Vite Production Assets
          │
          └── MySQL Database
                  │
                  └── Aiven
```

Production deployment includes:

- Laravel application deployment
- Production environment configuration
- MySQL database connectivity
- Database migrations
- Composer production dependencies
- Vite production asset build
- Public web-root configuration
- Production domain configuration
- Application authentication verification
- CRUD workflow verification

**Production URL:**  
https://netassetcloud.cloud/

---

## 🧪 Validation & Verification

The deployed application was manually verified across its primary operational workflows, including:

- Authentication
- Dashboard access
- CRUD operations
- Physical asset modules
- Network resource modules
- Virtual resource modules
- Master-data modules
- Lifecycle functionality
- Reporting and exports
- Production asset loading
- Vite-generated frontend assets
- Production database connectivity

The production environment was also verified after deployment to ensure that the application remained functional under the live domain.

---

## 🎯 What This Project Demonstrates

NETASSET demonstrates practical software-development capabilities across both frontend and backend concerns.

### Full-Stack Development

- Laravel application architecture
- PHP backend development
- MVC-oriented application structure
- Routing
- Controllers
- Eloquent ORM
- Database migrations
- Server-rendered Blade views
- Authentication workflows

### Database & Data Modeling

- Relational database design
- Entity relationships
- Domain-oriented data structures
- Migrations
- Validation rules
- Infrastructure resource relationships

### Frontend Engineering

- HTML5
- CSS3
- JavaScript
- Responsive layouts
- Vite asset bundling
- Reusable UI patterns
- Interactive forms
- Tables and filtering
- Modal workflows
- Dashboard interfaces

### Infrastructure / Domain Understanding

- ISP asset inventory
- Physical network equipment
- IP address management
- IP pools
- VLANs
- ASNs
- Network interfaces
- Virtual infrastructure
- Network topology
- Asset lifecycle management

### Deployment & Operations

- Production Laravel deployment
- Linux-based hosting environment
- MySQL cloud database
- Domain configuration
- Production asset compilation
- Environment configuration
- Deployment verification

---

## 🚧 Future Enhancements

The core NETASSET implementation is complete. Potential future enhancements include:

- More granular role and permission management
- Expanded audit and activity history
- Advanced topology visualization
- Additional infrastructure integrations
- API layer for external systems
- Automated test coverage expansion
- Advanced dashboard analytics
- Notification and alert workflows
- Additional infrastructure automation

These are enhancement opportunities rather than unfinished core modules.

---

## 🌟 Project Highlights

NETASSET was intentionally developed as a substantial application rather than a collection of isolated portfolio pages.

The project combines:

**Domain Understanding**  
→ ISP infrastructure and asset-management concepts

**Product Thinking**  
→ Multi-module workflows and operational information architecture

**Frontend Engineering**  
→ Enterprise-style data-heavy interfaces

**Backend Engineering**  
→ Laravel controllers, models, routes, authentication, validation, and persistence

**Database Engineering**  
→ Relational data modeling and infrastructure relationships

**Deployment**  
→ Live production application with cloud database connectivity

**Documentation**  
→ Structured technical documentation and reproducible local setup

---

## 👨‍💻 Developer

### Rafianto Adhi Sampurno

Information Systems & Accounting Student  
Aspiring Front-End / Full-Stack Developer

**GitHub:**  
https://github.com/RafiantoAS

**LinkedIn:**  
https://www.linkedin.com/in/rafianto-adhi-sampurno/

**Live Project:**  
https://netassetcloud.cloud/

---

## 📄 License

This project is developed as a personal portfolio project.

The source code is publicly available for educational and portfolio review purposes.

---

## ⭐ Project Status

### ✅ Core System Completed — 100%

NETASSET's planned core development phases have been completed, including:

- Full-stack application implementation
- Database integration
- Authentication
- Physical asset management
- Network resource management
- Virtual resource management
- Master data
- Network topology
- Lifecycle management
- Reporting and exports
- Production deployment
- Production verification

**Current status: Production application / portfolio flagship project.**

---

> Built with Laravel, MySQL, Blade, JavaScript, and Vite by **Rafianto Adhi Sampurno**.
