# Abdul Wasay — Portfolio (Core PHP + MySQL)

A complete, dynamic portfolio website with a secure admin dashboard.
No frameworks — pure PHP 8, PDO, MySQL and vanilla JS.

---

## 1. Quick start (XAMPP)

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the folder to `C:\xampp\htdocs\abdul-portfolio` (already done if you are reading this from there).
3. Open **http://localhost/abdul-portfolio/install.php** and click **Install now**.
   It creates the database, all 8 tables, the content and the admin account.
4. Open the site: **http://localhost/abdul-portfolio/**
5. Open the admin panel: **http://localhost/abdul-portfolio/admin/**
6. Delete `install.php` when you are done.

If MySQL uses a password, edit `config/config.php` first.

### Manual database import
Import `database/schema.sql` in phpMyAdmin, then still run `install.php`
once so the admin account is created (passwords are hashed in PHP, not SQL).

---

## 2. Admin credentials

| Field | Value |
|---|---|
| URL | `http://localhost/abdul-portfolio/admin/` |
| Username | `admin` |
| Password | `Admin@12345` |

**Change the password immediately** after the first login:
`Admin → Profile → Change password`.

Login is throttled to 5 failed attempts per 10 minutes, and the session ID is
regenerated on success.

---

## 3. Your photo

The hero and about sections use `assets/images/profile.png`.

- Easiest: **Admin → Profile → Upload new photo** (square, 800×800 or larger works best).
- Or drop your file at `assets/images/profile.png` and keep the path as is.
- Until a photo exists, the hero shows a styled `AW` monogram instead of a broken image.

---

## 4. What is included

**Frontend (`index.php`)**
- Sticky blurred navbar with active-section indicator and mobile menu
- Hero: animated typing roles, glowing photo frame, floating tech chips, stats strip
- About, Skills, Services, Projects (expandable feature lists), Experience, Education timelines
- Contact form with server + client validation, CSRF, honeypot and time-trap spam protection
- Scroll reveals, magnetic buttons, cursor spotlight — all with `prefers-reduced-motion` support
- `cv.php` — clean printable CV (use the browser's *Save as PDF*)

**Admin (`/admin/`)**
- Dashboard: message / project / skill counters, recent messages, quick actions
- Messages: inbox, unread filter, read/unread toggle, reply link, delete
- Projects: full CRUD + image upload (JPG/PNG/WEBP, max 2 MB)
- Skills, Services, Experience, Education: full CRUD with sort order
- Profile: every hero/about field, animated roles, photo upload
- Password change with current-password verification

**Security**
- PDO prepared statements everywhere (no string-concatenated SQL)
- `password_hash()` / `password_verify()` for the admin account
- CSRF token on every POST form (constant-time comparison)
- All output escaped through `e()` (`htmlspecialchars`)
- `.htaccess` denies direct access to `config/`, `includes/`, `database/`
- Upload validation by extension + real MIME check (`getimagesize`)

---

## 5. File structure

```
abdul-portfolio/
├── index.php              public site (all sections)
├── cv.php                 printable CV
├── install.php            one-click installer (delete after use)
├── .htaccess
├── config/
│   ├── config.php         DB credentials + app settings
│   ├── database.php       PDO helpers
│   └── seed.php           all content (also used as offline fallback)
├── includes/
│   ├── functions.php      escaping, CSRF, flash, uploads
│   ├── data.php           content repository (DB → fallback)
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── login.php  logout.php  index.php
│   ├── messages.php  projects.php  skills.php  services.php
│   ├── experience.php  education.php  profile.php
│   └── includes/  (auth.php, header.php, footer.php)
├── assets/
│   ├── css/style.css  css/admin.css
│   ├── js/main.js
│   └── images/  images/projects/*.svg
└── database/schema.sql
```

---

## 6. Editing content without the admin panel

Everything lives in the database after install. `config/seed.php` holds the same
data and is used as a fallback if MySQL is offline — edit it and re-run
`install.php` only on a fresh database (it never overwrites existing content).

---

## 7. Notes

- No phone number is displayed anywhere — the contact form is the only channel.
- Only confirmed links are shown: *Wings of Wisdom* live site and *TaskFlow API*
  repository. Other projects show a "Private build" label instead of a fake link.
- Skill percentages are intentionally not used; categories and tool lists only.
- Experience section contains only the InternDom internship — no invented dates
  or job titles.
