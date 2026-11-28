# Cipherlane Escape Co. — Laravel 13 + Filament 3 Website, ERP & AI

Production-ready public website, Filament ERP, and AI assistants for a Denver, CO escape room franchise SME. Manage jobs, inventory, invoices, appointments, knowledge base content, and FAQ-trained chatbot flows from one stack.

## ✨ Features

- 🏠 Premium public marketing site (hero, services, about, contact, journal)
- 🔐 Service detail pages for public bookings, private buyouts, corporate builds, resets, props & franchise discovery
- 📚 Seeded blog / knowledge base for customers and staff
- 📩 Contact form that stores leads in the database with flash confirmation
- 💬 Floating WhatsApp button + public AI chatbot widget
- 🧾 Filament ERP admin at `/admin` (customers, jobs, inventory, invoices, payments, appointments)
- 👥 Roles: Admin, Manager, Staff (Spatie Permission + role column)
- 📊 Reports dashboard with stats and charts
- ⚙️ Company settings page
- 🤖 Admin AI Studio: blog generator, descriptions, automation suggestions, troubleshooting
- 🔐 Demo admin login seeded out of the box

## 🧰 Tech Stack

- Laravel 13
- Filament 3
- Livewire + Alpine.js + Tailwind (Filament)
- MySQL or SQLite (local demo)
- Spatie Laravel Permission
- OpenAI / Gemini HTTP integration with FAQ fallback (`App\Services\AiService`)

## 🚀 Installation

```bash
git clone https://github.com/imranbru99/escape-room-franchise.git
cd escape-room-franchise
composer install
copy .env.example .env   # Windows
php artisan key:generate
# Ensure database/database.sqlite exists when using SQLite
php artisan migrate --seed
php artisan serve
```

Admin panel: `http://localhost:8000/admin`  
Public site: `http://localhost:8000`

Optional AI keys in `.env`:

```
OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini
GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash
```

Without keys, chatbot and AI Studio use Cipherlane FAQ / demo generators.

### Demo credentials

- Email: `admin@example.com`
- Password: `password`

## 🖼️ Screenshots / Visual Dashboard

![Cipherlane hero](https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=2000&q=80)

![Cipherlane service context](https://images.unsplash.com/photo-1470229722913-7c0e2dbb8d9b?auto=format&fit=crop&w=1400&q=80)

![Cipherlane ops dashboard mood](https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1400&q=80)

## 🌐 Live Demo

Placeholder — deploy to your preferred host (Forge, Vapor, shared hosting with PHP 8.3+) and update this section with the production URL.

## 🔍 SEO-optimized repo description suggestion

`Cipherlane Escape Co. - Laravel 13 + Filament 3 escape room franchise website, ERP, inventory, invoicing, scheduling, and AI chatbot for Denver SMEs.`

---

## 🤝 Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| 🌐 Primary Portfolio | imrandev.bd | Visit Site ↗ |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages ↗ |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | Connect ↗ |
| 🐙 GitHub Profile | github.com/imranbru99 | Follow ↗ |
| 💬 WhatsApp Direct | +880 1576-918420 | Chat Now ↗ |
| 📧 Direct Email | me@imrandev.bd | Send Email ↗ |
| 🐦 X (Twitter) | @imrandev_bd | Follow ↗ |
| 📺 YouTube Tech | @ImranDevBD | Subscribe ↗ |