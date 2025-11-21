# Online Players Transfer Window System (OPTW)

## Setup Steps
1. Import SQL schema and sample data into MySQL.
2. Update `/config/constants.php` with your DB and email settings.
3. Place PHPMailer/Dompdf in `/lib` (use Composer if desired).
4. Set up web server root to `/public`.
5. Start frontend React app in `/client` (see frontend README).

## Features
- Secure player transfer management
- Email verification
- Role-based access
- Audit logs
- Reporting & analytics

## See `/docs/setup.md` for full guide.