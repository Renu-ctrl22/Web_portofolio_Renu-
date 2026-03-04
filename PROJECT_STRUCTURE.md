# 📁 Project Structure — Personal Branding Website

> Laravel MVC Architecture | Web Developer Portfolio
> Mahasiswa S1 Informatika

---

```
Renu_Yodafly/
│
├── app/
│   ├── Console/
│   │   └── Kernel.php
│   │
│   ├── Exceptions/
│   │   └── Handler.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   ├── HomeController.php
│   │   │   ├── AboutController.php
│   │   │   ├── ServiceController.php
│   │   │   └── ContactController.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   ├── EncryptCookies.php
│   │   │   ├── PreventRequestsDuringMaintenance.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── TrimStrings.php
│   │   │   ├── TrustHosts.php
│   │   │   ├── TrustProxies.php
│   │   │   ├── ValidateSignature.php
│   │   │   ├── VerifyCsrfToken.php
│   │   │   └── TrackVisitor.php            # Custom middleware untuk tracking visitor
│   │   │
│   │   ├── Requests/
│   │   │   └── ContactFormRequest.php       # Form request validation untuk contact form
│   │   │
│   │   └── Kernel.php
│   │
│   ├── Mail/
│   │   └── ContactFormMail.php              # Mailable class untuk email handling contact form
│   │
│   ├── Models/
│   │   ├── User.php
│   │   └── ContactMessage.php               # Model untuk menyimpan pesan kontak
│   │
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── BroadcastServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   └── RouteServiceProvider.php
│   │
│   └── Services/
│       └── ContactService.php               # Service layer untuk business logic contact
│
├── bootstrap/
│   ├── cache/
│   │   ├── packages.php
│   │   ├── routes-v7.php
│   │   └── services.php
│   └── app.php
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── broadcasting.php
│   ├── cache.php
│   ├── cors.php
│   ├── database.php
│   ├── filesystems.php
│   ├── hashing.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── sanctum.php
│   ├── services.php
│   ├── session.php
│   └── view.php
│
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   │
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2014_10_12_100000_create_password_reset_tokens_table.php
│   │   ├── 2019_08_19_000000_create_failed_jobs_table.php
│   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php
│   │   └── 2026_03_04_000001_create_contact_messages_table.php
│   │
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── app.css                      # Global stylesheet
│   │   │   ├── home.css                     # Styles khusus halaman Home
│   │   │   ├── about.css                    # Styles khusus halaman About
│   │   │   ├── services.css                 # Styles khusus halaman Services
│   │   │   └── contact.css                  # Styles khusus halaman Contact
│   │   │
│   │   ├── js/
│   │   │   ├── app.js                       # Global JavaScript
│   │   │   ├── home.js                      # Script khusus halaman Home
│   │   │   ├── about.js                     # Script khusus halaman About
│   │   │   ├── services.js                  # Script khusus halaman Services
│   │   │   └── contact.js                   # Script khusus halaman Contact
│   │   │
│   │   └── images/
│   │       ├── logo.png
│   │       ├── favicon.ico
│   │       ├── hero/                        # Gambar untuk section hero
│   │       ├── about/                       # Gambar untuk halaman about
│   │       ├── services/                    # Gambar untuk halaman services
│   │       └── portfolio/                   # Gambar untuk portfolio/project
│   │
│   ├── .htaccess
│   ├── index.php                            # Entry point aplikasi
│   └── robots.txt
│
├── resources/
│   ├── css/
│   │   └── app.css                          # Source CSS (Vite)
│   │
│   ├── js/
│   │   ├── app.js                           # Source JS (Vite)
│   │   └── bootstrap.js
│   │
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                # Layout utama (master template)
│       │
│       ├── components/
│       │   ├── navbar.blade.php             # Komponen navigasi
│       │   ├── footer.blade.php             # Komponen footer
│       │   ├── hero.blade.php               # Komponen hero section
│       │   ├── seo-meta.blade.php           # Komponen SEO meta tags
│       │   └── contact-form.blade.php       # Komponen form kontak (reusable)
│       │
│       ├── home/
│       │   └── index.blade.php              # Halaman Home
│       │
│       ├── about/
│       │   └── index.blade.php              # Halaman About
│       │
│       ├── services/
│       │   └── index.blade.php              # Halaman Services
│       │
│       ├── contact/
│       │   └── index.blade.php              # Halaman Contact
│       │
│       └── errors/
│           ├── 404.blade.php                # Custom 404 page
│           └── 500.blade.php                # Custom 500 page
│
├── routes/
│   ├── api.php                              # API routes
│   ├── channels.php                         # Broadcast channels
│   ├── console.php                          # Console commands
│   └── web.php                              # Web routes (Home, About, Services, Contact)
│
├── storage/
│   ├── app/
│   │   └── public/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   ├── testing/
│   │   └── views/
│   └── logs/
│       └── laravel.log
│
├── tests/
│   ├── Feature/
│   │   ├── HomePageTest.php
│   │   ├── AboutPageTest.php
│   │   ├── ServicePageTest.php
│   │   └── ContactFormTest.php
│   │
│   ├── Unit/
│   │   └── ContactServiceTest.php
│   │
│   ├── CreatesApplication.php
│   └── TestCase.php
│
├── .editorconfig
├── .env                                     # Environment variables (local)
├── .env.example                             # Template environment variables
├── .gitattributes
├── .gitignore
├── artisan                                  # Laravel CLI
├── composer.json                            # PHP dependencies
├── package.json                             # Node.js dependencies
├── phpunit.xml                              # PHPUnit configuration
├── postcss.config.js                        # PostCSS configuration
├── vite.config.js                           # Vite bundler configuration
└── README.md
```

---

## 🗂️ Arsitektur & Penjelasan Singkat

| Layer | Lokasi | Keterangan |
|-------|--------|------------|
| **Controllers** | `app/Http/Controllers/` | Satu controller per halaman (Home, About, Service, Contact) |
| **Views** | `resources/views/` | Blade template dengan layout, components, dan halaman terpisah |
| **Models** | `app/Models/` | Eloquent models (User, ContactMessage) |
| **Services** | `app/Services/` | Business logic layer (ContactService) |
| **Requests** | `app/Http/Requests/` | Form validation (ContactFormRequest) |
| **Middleware** | `app/Http/Middleware/` | Request filtering + custom TrackVisitor |
| **Mail** | `app/Mail/` | Mailable class untuk email handling |
| **Routes** | `routes/web.php` | Clean routing untuk semua halaman |
| **Assets** | `public/assets/` | CSS, JS, dan images per halaman |
| **Tests** | `tests/` | Feature & Unit tests |

---

## 🛣️ Routing Plan (`routes/web.php`)

| Method | URI | Controller | Keterangan |
|--------|-----|------------|------------|
| GET | `/` | `HomeController@index` | Halaman Home |
| GET | `/about` | `AboutController@index` | Halaman About |
| GET | `/services` | `ServiceController@index` | Halaman Services |
| GET | `/contact` | `ContactController@index` | Halaman Contact |
| POST | `/contact` | `ContactController@store` | Submit form kontak |

---

## 📌 Catatan

- Semua file sudah disiapkan dan siap diisi kode
- Struktur mengikuti standar **Laravel MVC best practice**
- **Scalable** — mudah ditambahkan halaman, fitur, atau API baru
- **Production-ready** — penamaan file clean dan terorganisir
- Contact form siap dikembangkan ke **email handling** via `ContactFormMail`
