# Banno Technologies website: setup

CodeIgniter 3 site with an admin panel. Tested on XAMPP for macOS with PHP 7.4 and MariaDB 10.4.

## Install

1. Copy the project to `htdocs/bannotechnologies`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Import `database/bannotech.sql`, either in phpMyAdmin (Import tab; the file creates the `bannotech` database) or from a terminal:
   `/Applications/XAMPP/xamppfiles/bin/mysql -uroot -P3307 -h127.0.0.1 < database/bannotech.sql`
   Importing replaces the tables in an existing `bannotech` database. Export it first if it holds data you need.
4. `application/config/database.php` uses the XAMPP settings (user `root`, empty password, database `bannotech`, **port 3307**) when the project path contains `xampp`. A default XAMPP install uses port 3306.
5. Make `uploads/`, `application/logs/` and `application/cache/` writable by Apache.
6. Apache needs `mod_rewrite` and `AllowOverride All`.

## URLs and login

| What | URL |
|---|---|
| Website | http://localhost/bannotechnologies/ |
| Admin panel | http://localhost/bannotechnologies/admin |
| phpMyAdmin | http://localhost/phpmyadmin |

Admin login: `admin@gmail.com` / `Admin@123`. Change it under Edit Profile.

To reset a forgotten password:

`php index.php tools reset_password admin@gmail.com NewPassword`

## Admin panel

- **Contact Inquiries:** search, filter, view, change status, add follow-up notes, delete, export CSV.
- **Blog:** posts, categories, images, publish or unpublish, comment moderation.
- **Projects, Team, FAQ, Services, Testimonials:** add, edit, publish, delete.
- **Pages:** Privacy Policy, Terms of Service, custom pages, SEO metadata.
- **Website Content:** counters, process steps, scrolling text, technology logos.
- **General Settings:** contact details, social links, home and about text.
- **Subscribers:** newsletter sign-ups with CSV export.
- **Sub Admins** (Super Admin only): create accounts and choose which sections each can open. Disabling an account or resetting its password signs it out.

## Upgrading a database imported before sub admins were added

Run this once in phpMyAdmin instead of re-importing, so existing data is kept:

```sql
ALTER TABLE tbl_login ADD permissions varchar(255) DEFAULT NULL, ADD deleted_at datetime DEFAULT NULL;
```

## Updating performance metrics and services

For an existing database, run `update_social_media_service.sql` from phpMyAdmin or:

`/Applications/XAMPP/xamppfiles/bin/mysql -uroot -P3307 -h127.0.0.1 bannotech < database/update_social_media_service.sql`

This update preserves existing records, publishes the four performance metrics, and adds or updates the Social Media Management service. It is safe to run again.

## Removing confirmed dummy/test content

For an existing database, run `cleanup_dummy_content.sql` from phpMyAdmin or:

`/Applications/XAMPP/xamppfiles/bin/mysql -uroot -P3307 -h127.0.0.1 bannotech < database/cleanup_dummy_content.sql`

This removes confirmed test or placeholder records and replaces the fake client counters with the live-domain “100+ Happy Clients” value.

## Adding UDTTA to a new or existing database

Run `add_udtta_project.sql` from phpMyAdmin or:

`/Applications/XAMPP/xamppfiles/bin/mysql -uroot -P3307 -h127.0.0.1 bannotech < database/add_udtta_project.sql`

The script is safe to run again, adds the **Sports & Recreation** portfolio category if needed, and publishes UDTTA under it.

## Before going live

- Change the admin password and set a database user with a password.
- Fill in the live database details in `application/config/database.php` **on the server**. Do not commit real passwords.
- The live domain is `$bt_live_domain` in `application/config/config.php` (`bannotechnologies.com`).
- Error details are hidden automatically outside XAMPP. Set `CI_ENV` only if you need to override that.
- Serve over HTTPS.
- Review the Privacy Policy and Terms of Service text.
- Tighten permissions on `uploads/`, `application/logs/` and `application/cache/`.
