# ESAHub Africa Website v1 (PHP + MySQL)

Production-ready starter for shared hosting (cPanel) using plain PHP, MySQL, HTML/CSS/JS.

## Features
- Public site: landing page, programs, program details, enrollment interest flow, blog, contact.
- Lead capture flow: form submit first, then secure thank-you page with WhatsApp deep link.
- Admin panel: login/logout, dashboard, Programs CRUD, Blog CRUD, Settings.
- Security basics: PDO prepared statements, password hashing, sessions, CSRF for admin forms, escaping helpers, upload validation, rate limit + honeypot for leads.

## Project Structure
```
/public
  /assets
    /css
    /js
    /images
    /uploads
  /includes
    config.php
    db.php
    functions.php
    header.php
    footer.php
    navbar.php
  /programs
    index.php
    view.php
    interest.php
    thanks.php
  /blog
    index.php
    view.php
  /admin
    login.php
    logout.php
    dashboard.php
    /programs
      index.php
      create.php
      edit.php
      delete.php
    /blog
      index.php
      create.php
      edit.php
      delete.php
    /settings
      index.php
  index.php
  about.php
  contact.php
  .htaccess
schema.sql
README.md
```

## cPanel Setup
1. Upload repository contents.
2. Point domain/subdomain document root to `public/`.
3. Create a MySQL database and user in cPanel.
4. Import `schema.sql` using phpMyAdmin.
5. Update DB credentials in `public/includes/config.php`:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
6. Ensure `public/assets/uploads/` is writable (755 or 775 depending on host).

## Admin Login
- URL: `/admin/login.php`
- Username: `admin`
- Password: `Admin@12345`

⚠️ **Change this password immediately in production by updating the admin row with a new `password_hash`.**

## Notes
- WhatsApp link format: `https://wa.me/2347013596333?text=...`
- Leads are rate-limited to 3 submissions/hour per IP per program.
- Honeypot field is included to reduce bot spam.
