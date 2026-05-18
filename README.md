# Lighthouse Studio — Website + CMS

A creative-agency website with a custom PHP + MySQL CMS for managing work, team, testimonials, categories, and incoming leads.

## Stack

- **Frontend:** Static HTML/CSS/JS (Inter + Fraunces typography, custom CSS)
- **Backend:** PHP 8.0+ with PDO
- **Database:** MySQL 5.7+ / MariaDB 10.3+
- **Server:** Any PHP-capable host (Apache, Nginx, XAMPP, Laragon, MAMP, shared hosting, etc.)

## Quick start

### 1. Requirements

- PHP 8.0 or higher with PDO, GD, and FileInfo extensions enabled
- MySQL/MariaDB
- Web server (Apache or Nginx) — or `php -S` for local testing

### 2. Database setup

Create a database, then import the schema:

```bash
mysql -u root -p
> CREATE DATABASE lighthouse_cms CHARACTER SET utf8mb4;
> exit
mysql -u root -p lighthouse_cms < database.sql
```

Or use phpMyAdmin: create a database called `lighthouse_cms`, then import `database.sql`.

### 3. Configure credentials

Open `config.php` and edit the database section:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'lighthouse_cms');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

Set `DEBUG` to `false` before going live.

### 4. Folder permissions

Make the uploads directory writable by the web server:

```bash
chmod 755 uploads/
```

(On shared hosting, 755 or 775 is typical. Avoid 777.)

### 5. Run it

**Local quick test:**
```bash
php -S localhost:8000
```
Visit http://localhost:8000

**XAMPP / MAMP / Laragon:**
Drop the folder into `htdocs/` (or equivalent) and visit `http://localhost/Milkyway/`.

**Shared hosting:**
Upload the entire folder via FTP, set DB credentials in `config.php`, import the SQL file via phpMyAdmin.

### 6. Sign in to the admin

Open `/admin/` (e.g. http://localhost:8000/admin/).

**Default credentials:**
- Username: `admin`
- Password: `admin123`

**⚠ Change this immediately.** Generate a new hash and update the `admins` table:

```php
<?php echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

Then update the row:
```sql
UPDATE admins SET password_hash = '<paste hash here>' WHERE username = 'admin';
```

## File structure

```
Milkyway/
├── index.php              ← Home (dynamic: featured work + testimonials)
├── services.php           ← Services (static content)
├── work.php               ← Work index with category filters (dynamic)
├── work-detail.php        ← Case study page (slug-based, dynamic)
├── about.php              ← About + team (dynamic team grid)
├── contact.php            ← Contact form + lead capture
├── styles.css             ← Public site CSS
├── script.js              ← Public JS (nav, reveals, form)
├── lighthouse-logo.svg    ← Brand logo
├── database.sql           ← Schema + seed data
├── config.php             ← DB credentials & settings
├── README.md
│
├── includes/
│   ├── db.php             ← PDO connection
│   ├── auth.php           ← Session + login helpers
│   ├── helpers.php        ← Utilities (slugify, upload, flash, etc.)
│   ├── site-header.php    ← Public header partial
│   └── site-footer.php    ← Public footer partial
│
├── admin/
│   ├── index.php          ← Dashboard (counts + recent activity)
│   ├── login.php          ← Sign-in page
│   ├── logout.php
│   ├── works.php          ← List of all projects
│   ├── work-edit.php      ← Create/edit project (full form)
│   ├── categories.php     ← Manage filter categories
│   ├── team.php           ← Manage team members
│   ├── testimonials.php   ← Manage testimonials
│   ├── leads.php          ← Inbox of contact-form submissions
│   ├── admin.css
│   ├── _header.php        ← Admin layout shell (top)
│   └── _footer.php        ← Admin layout shell (bottom)
│
└── uploads/               ← Uploaded images (auto-created subfolders)
    ├── work/thumb/
    ├── work/hero/
    ├── work/gallery/
    └── team/
```

## What the CMS manages

### Work (portfolio)

Each project has: title, slug (URL), tag, excerpt, year, client, industry, team members, duration, services description, brief narrative, approach narrative, thumbnail image, hero image, gallery images (multiple), category, status (draft/published), featured flag, and sort order.

Projects are pulled live by:
- **Home page** — top 2 with `featured = 1`
- **Work index** — all `published`, filtered optionally by category
- **Work detail** — by slug (`work-detail.php?slug=northwind-coffee`)

If no thumbnail/hero image is uploaded, the site falls back to a CSS gradient (selectable in the admin).

### Categories

Used to filter the Work index page. Each work belongs to one category. Adding/removing categories is non-destructive — works keep their data if a category is removed.

### Team

Each member has: name, role, photo (or fallback gradient), bio, sort order, and an active/inactive status. The About page pulls all `active` members in sort order.

### Testimonials

Each has: quote, author name, author role, optional link to a work (so it appears on that case study), featured flag, and sort order. The home page shows the top 3 `featured` testimonials.

### Leads

Contact-form submissions land here. Each lead has a status: `new` → `read` → `handled` → `archived`. Opening a lead auto-marks it as `read`. The dashboard surfaces unread counts. Bonus: filter by status, reply via email, delete permanently.

## Security notes

- **Change the default password** on day one.
- All admin forms use CSRF tokens.
- Passwords are hashed with `password_hash()` (bcrypt).
- File uploads are validated by extension + MIME type, size-limited (5 MB by default in `config.php`).
- Set `DEBUG = false` in `config.php` for production so errors don't leak.
- The `/uploads/` directory contains a `.htaccess` that blocks PHP execution there (Apache).
- For shared hosting: protect `/admin/` with an additional HTTP Basic Auth layer in `.htaccess` if you want belt-and-suspenders security.

## Customization tips

- **Branding:** Replace `lighthouse-logo.svg`. Update the studio name in `config.php` (`SITE_NAME`).
- **Colors:** Edit CSS variables at the top of `styles.css` (`--accent`, `--ink`, etc.) and `admin/admin.css`.
- **Typography:** Swap the Google Fonts `<link>` in `includes/site-header.php`.
- **Email notifications for new leads:** Drop `mail()` or a SwiftMailer/PHPMailer call into `contact.php` right after the lead is inserted into the DB.

## Troubleshooting

| Problem | Fix |
|---|---|
| "Database connection failed" | Check `config.php` credentials. Make sure MySQL is running. |
| Upload fails silently | Check `/uploads/` is writable. Increase `upload_max_filesize` and `post_max_size` in `php.ini`. |
| Admin login loops back | Sessions may not be writable. Check `session.save_path` in `php.ini`. |
| Filter links go to 404 | If running on Nginx, check that `.php` files are routed correctly. |
| CSS not loading | Make sure you're visiting `.php` URLs (not the old `.html` ones from earlier versions). |

## Migrating off the seed data

The seed data in `database.sql` includes 6 example works, 8 team members, 3 testimonials, and 4 categories. Once you start adding your own:

1. Use the admin to delete the placeholder records, OR
2. Run `TRUNCATE TABLE works; TRUNCATE TABLE team; TRUNCATE TABLE testimonials;` in MySQL before importing your real content.

That's it. Have fun managing the site.
