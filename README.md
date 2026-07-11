# 🌐 old-portf-site

*A personal portfolio site from 2020 — built with PHP, MySQL, and a lot of free time.*

[![](https://img.shields.io/badge/PHP-8.1-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![](https://img.shields.io/badge/MariaDB-10.6-003545?style=for-the-badge&logo=mariadb&logoColor=white)](https://mariadb.org/)
[![](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/)
[![](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

---

## 📖 About

This was my old portfolio site from 2020 and one of the projects where I was learning web development.

The site uses the router from [Just Framework](https://github.com/nezamy/just) by Mahmoud Elnezamy.

Features include:

| Feature | Description |
|---------|-------------|
| **Multi-language** | English, Russian, Japanese with inline translations |
| **Admin dashboard** | Login panel with session management, failed login tracking, login history |
| **Contact form** | Sends messages to the database |
| **Responsive design** | Mobile-friendly with media queries |

---

## 🚀 Quick start

Clone the repo:

```bash
git clone https://github.com/narukoshin/old-portf-site.git
cd old-portf-site
```

Spin up with Docker:

```bash
docker compose up -d
```

Then open `http://localhost:8080` — that's it.

### Admin panel

Go to `http://localhost:8080/admin` and log in with:

| Username | Password |
|----------|----------|
| `admin`  | `admin`  |

The new dashboard is at `/admin/dashboard2`.

---

## 🏗 Architecture

```
├── index.php                  Entry point
├── .htaccess                  URL rewriting
├── application/
│   ├── classes/               Core classes (config, database, language, controller)
│   ├── config/
│   │   ├── config.php         App config + translations
│   │   ├── config.json        Database & site URL config
│   │   └── route.php          URL routes
│   ├── controllers/
│   │   ├── controller.php     Base controller
│   │   ├── home.php           Home page controller
│   │   └── admin.php          Admin panel controller
│   ├── views/
│   │   ├── home.html          Main page
│   │   ├── admin.html         Login page
│   │   ├── dashboard.html     Old dashboard
│   │   ├── dashboard/         New dashboard views
│   │   └── 404.html           404 page
│   └── assets/
│       ├── css/               Compiled CSS
│       ├── img/               Images
│       └── sass/              SASS sources
├── docker/
│   └── init.sql               Database schema + sample data
├── Dockerfile                 PHP 8.1 + Apache
└── docker-compose.yml         Web + MariaDB
```

---

## 🛠 Development

### Building CSS

The CSS is compiled from SASS sources:

```bash
npm install -g sass
sass --style=compressed application/assets/sass/global.sass application/assets/css/global.min.css
```

### Database

The schema is in `docker/init.sql` and includes:

- `accounts` — admin accounts
- `sessions` — auth sessions
- `failed_logins` — failed login attempts
- `login_history` — login history
- `messages` — contact form messages

---

## 📜 License

MIT — see the [LICENSE](LICENSE) file for details.

---

## Maintainers

- **Naru Koshin** — Web Developer

---

Archived for reference purposes.
