# SecureShop — IKB21503 Secure Software Development

OWASP Top 10 compliant e-commerce platform · Laravel 11 · MySQL

## Quick Setup (XAMPP)

```bash
# 1. Extract ZIP to C:\xampp\htdocs\secureshop\
# 2. Create DB "secureshop" in phpMyAdmin
# 3. Import secureshop_database.sql  (OR run: php artisan migrate --seed)
# 4. Copy .env.example to .env
# 5. In terminal inside secureshop folder:
composer install
php artisan key:generate
php artisan storage:link
php artisan serve     # visit http://localhost:8000
```

## Login Credentials
| Role  | Email                     | Password    |
|-------|---------------------------|-------------|
| Admin | admin@secureshop.com      | Admin@1234! |
| User  | user@secureshop.com       | User@1234!  |

## If login fails for admin/user accounts:
```bash
php artisan tinker
User::find(1)->update(['password' => Hash::make('Admin@1234!')]);
User::find(2)->update(['password' => Hash::make('User@1234!')]);
```

## Security Features
- OWASP Top 10 compliance
- bcrypt password hashing (never plaintext)
- CSRF protection on all forms
- Rate limiting: 5 login attempts per minute
- Session regeneration (prevents fixation)
- Role-Based Access Control (Admin / User)
- IDOR prevention (all queries Auth-scoped)
- DB-persisted cart (survives logout/login)
- Audit logging (OWASP ASVS V7)
- Security headers middleware (CSP, X-Frame, HSTS)
- Custom error pages (403, 404, 500)
- File upload: MIME check, UUID rename, outside webroot
- Input validation via Laravel Form Requests
- XSS prevention via Blade {{ }} auto-escaping
- SQL injection prevention via Eloquent ORM
