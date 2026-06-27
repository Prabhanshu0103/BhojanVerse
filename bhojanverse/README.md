# BhojanVerse 🍛
**India's Food Discovery & Foodie Community Platform**

Built entirely with HTML5, CSS3, Vanilla JavaScript, PHP 8+ and MySQL — no frameworks, no build step, no Node.js. Just upload and run.

---

## ✨ What's Included

- **9 public pages**: Home, Food Listing, Food Detail, Mood Recommendations, Rankings, Food Culture, Login, Register, User Profile
- **Full Admin Dashboard**: statistics, food CRUD, article CRUD, review moderation, user management, ranking engine controls
- **AJAX everywhere it matters**: live search, filtered food listing, favorites toggle, review submission — all via vanilla JS `fetch()` calling PHP JSON endpoints
- **58 real Indian dishes** pre-seeded with accurate nutrition, ingredients, history, spice level, and mood tags
- **10 MySQL tables** with proper foreign keys: `users`, `foods`, `categories`, `states`, `moods`, `food_moods`, `reviews`, `favorites`, `rankings`, `articles`
- **Ranking engine**: `ranking_score = avg_rating × review_count`, recalculated automatically on every review action
- **Security**: PDO prepared statements everywhere, CSRF tokens on all forms, password hashing via `password_hash()`, session-based auth, upload folder script-execution lockdown
- **SEO**: per-page meta titles/descriptions, Open Graph tags, semantic HTML, descriptive alt text

---

## 📁 Folder Structure

```
bhojanverse/
├── index.php                  # Homepage
├── .htaccess                  # Apache config (compression, caching, security headers)
├── admin/                     # Admin dashboard (auth-gated)
│   ├── index.php              # Dashboard with stats
│   ├── foods.php / food-form.php
│   ├── articles.php / article-form.php
│   ├── reviews.php            # Review moderation
│   ├── users.php              # User management
│   ├── rankings.php           # Ranking engine view
│   ├── includes/               # Admin header/footer/sidebar
│   └── assets/css/admin.css
├── api/                       # AJAX JSON endpoints
│   ├── search.php             # Hero live search
│   ├── foods.php              # Filtered listing page
│   ├── favorite.php           # Save/remove favorite
│   └── review.php             # Submit review + recalculate ranking
├── assets/
│   ├── css/ (style.css, components.css)
│   ├── js/  (main.js, search.js, listing.js)
│   ├── images/ (logo.svg, favicon.svg, placeholders)
│   └── uploads/ (foods/, users/, articles/ — writable)
├── includes/
│   ├── db.php                 # PDO connection
│   ├── config.php             # Session, auth helpers, ranking engine function
│   ├── header.php / footer.php / food-card.php
│   └── logout.php
├── pages/                     # All public-facing pages
│   ├── foods.php, food-detail.php, moods.php, rankings.php, culture.php
│   ├── login.php, register.php, profile.php
└── database/
    ├── schema.sql                      # Run first
    ├── seed_reference.sql              # States, categories, moods — run second
    ├── seed_foods.sql                  # 58 dishes — run third
    ├── seed_articles.sql               # 6 culture articles — run fourth
    └── seed_users_and_reviews.php      # Admin + demo users + sample reviews — run last (via browser or CLI)
```

---

## 🚀 Setup: XAMPP (Local Development)

1. **Install XAMPP** (Apache + MySQL + PHP 8+) from apachefriends.org if you don't have it already.
2. **Copy the project folder** into `C:\xampp\htdocs\bhojanverse` (Windows) or `/Applications/XAMPP/htdocs/bhojanverse` (Mac).
3. **Start Apache and MySQL** from the XAMPP Control Panel.
4. **Create the database:**
   - Open `http://localhost/phpmyadmin`
   - Click "New" → create a database named `bhojanverse` (or just run `schema.sql`, which creates it for you).
5. **Import the SQL files in this order** (phpMyAdmin → Import, or via command line):
   ```bash
   mysql -u root -p < database/schema.sql
   mysql -u root -p bhojanverse < database/seed_reference.sql
   mysql -u root -p bhojanverse < database/seed_foods.sql
   mysql -u root -p bhojanverse < database/seed_articles.sql
   ```
   (Seeded foods/articles use `created_by`/`author_id = NULL`, so there's no dependency on the admin
   account existing yet — these four files can run in this order safely, before any users exist.)
6. **Run the final seed script** (creates the admin account, demo users, and sample reviews) by visiting:
   ```
   http://localhost/bhojanverse/database/seed_users_and_reviews.php
   ```
   or via CLI: `php database/seed_users_and_reviews.php`

   ⚠️ **Delete or rename this file after running it once** — it's not meant to run repeatedly in production.

7. **Check your DB credentials** in `includes/db.php` — XAMPP defaults (`root` / no password) are already set, so this usually works out of the box.
8. **Visit the site:** `http://localhost/bhojanverse/index.php`

### Demo Logins
| Role  | Email                  | Password   |
|-------|------------------------|------------|
| Admin | admin@bhojanverse.com  | Admin@123  |
| User  | priya@example.com      | Demo@123   |

(Other demo users: rahul@example.com, ananya@example.com, vikram@example.com, meera@example.com — all use `Demo@123`)

---

## 🌐 Setup: Shared Hosting (cPanel / generic LAMP host)

1. **Upload the project** via FTP/File Manager into your domain's `public_html` folder (or a subfolder if you want it at a sub-path — `BASE_URL` auto-detects this).
2. **Create a MySQL database** through your host's control panel (e.g., cPanel → MySQL Databases). Note the database name, username, and password your host assigns — shared hosts usually prefix these (e.g., `cpaneluser_bhojanverse`).
3. **Import the SQL files** via phpMyAdmin (most hosts include this) in the same order as above: `schema.sql` → `seed_reference.sql` → `seed_foods.sql` → `seed_articles.sql`.
   - Note: if your host disallows `CREATE DATABASE` from SQL files, create the empty database first via the control panel, then import only the table-creation statements from `schema.sql` (skip the `CREATE DATABASE` / `USE` lines at the top, or just leave them in — most hosts ignore `CREATE DATABASE IF NOT EXISTS` gracefully).
4. **Update `includes/db.php`** with your real host, database name, username and password.
5. **Run `database/seed_users_and_reviews.php`** once via browser, then delete it from the server.
6. **Set folder permissions**: `assets/uploads/` and its subfolders need to be writable (usually `755` or `775` depending on host).
7. **Point your domain** at the folder and visit your site. HTTPS is auto-detected by `includes/db.php`'s `BASE_URL` logic.

---

## 🔐 Security Notes for Production

- Change the admin password immediately after first login.
- Delete `database/seed_users_and_reviews.php` after running it once.
- Consider setting `display_errors = Off` in your live `php.ini` (already forced off in `includes/config.php`).
- The `assets/uploads/.htaccess` file blocks script execution in upload folders — don't remove it.
- All forms use CSRF tokens; all DB queries use PDO prepared statements — don't bypass these patterns when extending the code.

---

## 🩹 Troubleshooting

**Error: `#1452 Cannot add or update a child row: a foreign key constraint fails ... foods_ibfk_3 ... created_by ... REFERENCES users (user_id)`**
This means a foods/articles seed file is trying to set `created_by`/`author_id` to a user that doesn't exist yet. The seed files included here use `NULL` for these columns specifically to avoid this — if you still see this error, you likely have an older copy of `seed_foods.sql` or `seed_articles.sql`. Re-download/regenerate them (via `database/generate_foods_seed.py` and `generate_articles_seed.py`) and re-import.

**Error: `Unknown database 'bhojanverse'`**
Run `schema.sql` first — it contains `CREATE DATABASE IF NOT EXISTS bhojanverse`. If your host blocks `CREATE DATABASE` from SQL imports, create the empty database via your control panel first, then import the rest.

**Login works but images are missing**
The seed data references image paths like `assets/images/foods/butter-chicken.jpg`, but actual image files aren't included (only placeholders/SVGs). Either upload real photos to those paths, or just let the built-in `onerror` fallback show the BhojanVerse placeholder graphic — the site works fine either way.

---

## 🛠 How the Ranking Engine Works

Every food's `ranking_score` is calculated as:

```
ranking_score = avg_rating × review_count
```

This is recalculated automatically by `recalculate_food_ranking()` (in `includes/config.php`) whenever:
- A new review is submitted (`api/review.php`)
- A review is hidden, shown, flagged, or deleted by an admin (`admin/reviews.php`)

Admins can also force a full recalculation across all foods from **Admin → Rankings**.

---

## 🎨 Design System

Colors are defined as CSS variables in `assets/css/style.css`:

| Variable | Hex | Use |
|---|---|---|
| `--color-primary` | `#A63D2E` | Primary actions, links, brand |
| `--color-secondary` | `#D97706` | Secondary accents |
| `--color-accent-gold` | `#F4C95D` | Highlights, ratings, festive accents |
| `--color-bg` | `#FFF8EE` | Page background |
| `--color-dark` | `#2C1810` | Text, dark sections, footer |

Typography: **Fraunces** (display/headings) + **Outfit** (body) — both loaded from Google Fonts in `includes/header.php`.

---

## 📝 Notes on the Logo

A brand mark (`assets/images/logo.svg`) was generated as the official BhojanVerse identity — a circular gradient badge with a stylized steaming thali — since no logo file was supplied with the original request. It's used consistently across the header, footer, favicon, and admin panel. **To swap in your own logo**, simply replace `assets/images/logo.svg` and `assets/images/favicon.svg` with your own files (same filenames), and everything will update automatically.

---

## 🧩 Extending the Project

- **Add a new food**: Admin → Manage Foods → Add New Food
- **Add a culture article**: Admin → Manage Articles → Add New Article
- **Add a new mood or state or category**: currently managed directly in the database (`moods`, `states`, `categories` tables) — add an admin UI for these if needed, following the same CRUD pattern as `admin/food-form.php`.
- **Image hosting**: All uploaded images are stored in `assets/uploads/` and referenced by relative path in the database — this keeps the project portable across environments.

---

Built with ❤️ for India's food culture — using nothing but HTML, CSS, JavaScript, PHP, and MySQL.
