# Security Checklist — Product Management System (Homework 14)

- **Student Name:** Hoang Hoa Binh
- **Student ID:** 23071307
- **Application Path:** `week-14/homework/product_app/`

---

## 1. CSRF Protection
- [x] Token generated per session (`app/core/Csrf.php` using `bin2hex(random_bytes(32))`)
- [x] Token embedded in all forms via `csrfField()` (login, register, logout, create/edit/delete product, create/edit/delete category, profile update, change password)
- [x] Token validated on all POST requests via `Csrf::validate()` using `hash_equals()` in `app/core/Router.php`, returning HTTP `403 Forbidden` when missing or invalid
- [x] Token rotated after authentication in `Auth::login()`

## 2. XSS Prevention
- [x] All dynamic output escaped with `e()` (`htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`)
- [x] List of view files audited:
  - `app/views/layout.php`
  - `app/views/error.php`
  - `app/views/errors.php`
  - `app/views/auth/login.php`
  - `app/views/auth/register.php`
  - `app/views/categories/index.php`, `form.php`, `create.php`, `edit.php`
  - `app/views/products/index.php`, `show.php`, `form.php`, `create.php`, `edit.php`
  - `app/views/user/profile.php`, `change-password.php`

## 3. SQL Injection Prevention
- [x] All queries use PDO prepared statements with bound parameters (`Database::run()`)
- [x] PDO emulated prepares disabled (`PDO::ATTR_EMULATE_PREPARES => false` in `app/core/Database.php`)
- [x] List of models/queries verified:
  - `app/models/UserModel.php`
  - `app/models/ProductModel.php`
  - `app/models/CategoryModel.php`

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff` (`app/core/Security.php`)
- [x] `X-Frame-Options: DENY` (`app/core/Security.php`)
- [x] `X-XSS-Protection: 1; mode=block` (`app/core/Security.php`)
- [x] `Referrer-Policy: strict-origin-when-cross-origin` (`app/core/Security.php`)
- [x] `Content-Security-Policy` configured in `app/core/Security.php` and sent on every response in `public/index.php`

## 5. Rate Limiting
- [x] Max 5 failed login attempts per 15-minute window per IP (`app/core/RateLimiter.php`, stored in `storage/ratelimit/` protected by `.htaccess`)
- [x] Lockout message with remaining minutes displayed with HTTP `429 Too Many Requests` (`app/controllers/AuthController.php`)
- [x] Counter automatically resets on successful login (`$limiter->reset($ip)`)

## 6. File Upload Security
- [x] Extension allowlist (`.jpg`, `.jpeg`, `.png`, `.gif`)
- [x] Real MIME type validation using `finfo` (`ProductController.php`)
- [x] Image structure verification using `getimagesize()` and max 2 MB limit
- [x] Randomized filenames (`bin2hex(random_bytes(16))`)
- [x] Upload directory protected (`public/uploads/.htaccess` disables script execution and directory listing; root `.htaccess` blocks direct access to `/public`, `/app`, `/config`, `/sql`, `/storage`)

## 7. Authentication Security
- [x] `password_hash()` with `PASSWORD_DEFAULT` and `password_verify()`
- [x] `session_regenerate_id(true)` on login and Remember Me restore (`app/core/Auth.php`)
- [x] Session idle timeout / expiry (30 minutes idle timeout + password change invalidation stamp)
- [x] Remember-me tokens stored as SHA-256 hashes in MySQL (`users.remember_token`) and verified with `hash_equals()`

## 8. Additional Measures
- [x] Generic login error messages do not leak whether a username/email exists
- [x] Database credentials isolated in `config/database.php` with environment variable support
- [x] `ini_set('display_errors', '0')` enabled in `public/index.php`; exceptions are logged via `error_log()`
