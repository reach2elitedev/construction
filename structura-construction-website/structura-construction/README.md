# Structura Construction Website

A responsive PHP/MySQL construction company website starter with a contact enquiry backend.

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 8+ or MariaDB
- Apache with `mod_rewrite`/`.htaccess` support (or equivalent server configuration)
- HTTPS in production

## Install
1. Upload the project to your PHP hosting account's document root.
2. Create a MySQL database and database user with only the permissions needed by this site.
3. Import `database/schema.sql` using phpMyAdmin or the MySQL CLI.
4. Edit `config/config.php` and set DB_HOST, DB_NAME, DB_USER and DB_PASS. Use a long, unique password. Prefer environment variables or a config file outside the public web root on production hosting.
5. Update `SITE_URL`, company name, email, address, phone and all placeholder copy.
6. Replace sample project images with images you own or have licensed. Verify image licenses and attribution requirements.
7. Test the contact form on HTTPS and confirm enquiries are saved to the `inquiries` table.
8. Configure automated database backups and server-side error logging. Never display PHP errors to visitors in production.

## Admin / enquiries
Enquiries are stored in the `inquiries` table. This starter intentionally does not expose an admin dashboard or public inquiry listing. Use your hosting database panel or add a separately authenticated admin area with password hashing, role checks, CSRF protection, audit logging and MFA before allowing staff access.

## Production security checklist
- Keep PHP, MySQL and server packages patched.
- Serve only over HTTPS; set secure session cookies and HSTS at the HTTPS virtual host.
- Move secrets outside the web root and rotate credentials.
- Disable `display_errors`; enable private error logs.
- Restrict database access to the application host; use least-privilege DB permissions.
- Add server/WAF rate limiting and monitoring; the included session throttle is only a basic additional control.
- Add backups, restore tests, retention rules and an incident response contact.
- Review privacy notices and cookie obligations for your actual analytics/hosting integrations and applicable jurisdictions.
- Consider a Content Security Policy after reviewing all scripts, styles, fonts and image hosts.

## Important
This is a customizable starter, not a guarantee of legal compliance or a security audit. Have the deployment and legal text reviewed before collecting real customer information.
