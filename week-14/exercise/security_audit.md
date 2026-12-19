# Security Audit Report — `vulnerable.php`

- **Course:** INS3064 — Week 14 Exercise C (Security Audit)
- **Student Name:** Hoang Hoa Binh
- **Student ID:** 23071307
- **Fixed Implementation:** [`secure_version.php`](secure_version.php)

---

## Vulnerability #1: CSRF & Missing Session Management
- **Lines:** 1–2
- **Type:** CSRF / Broken Session Management
- **Impact:** Without proper `session_start()` configuration and CSRF tokens, attackers can forge state-changing requests on behalf of signed-in users.
- **Fix:** Start sessions with `HttpOnly`, `SameSite=Lax`, and `Secure` (on HTTPS) flags, generate a cryptographic CSRF token (`bin2hex(random_bytes(32))`), embed it in all forms, and validate with `hash_equals()` on every POST request.

## Vulnerability #2: Information Disclosure — Raw Database Error
- **Lines:** 6–8
- **Type:** Information Disclosure
- **Impact:** Outputting `$db->connect_error` exposes hostnames, database internals, and server paths to attackers.
- **Fix:** Catch `PDOException`, write technical details to `error_log()`, and show a generic user-facing message.

## Vulnerability #3: SQL Injection in Search Query
- **Lines:** 13–15
- **Type:** SQL Injection
- **Impact:** Concatenating `$_GET['q']` directly into `SELECT ... LIKE '%$query%'` lets attackers inject `UNION SELECT` to dump password hashes or other tables.
- **Fix:** Use a PDO prepared statement with `LIKE :search` and bind `'%' . $query . '%'` as a parameter.

## Vulnerability #4: Reflected & Stored XSS in Search Output
- **Lines:** 16–24
- **Type:** Cross-Site Scripting (XSS)
- **Impact:** Echoing `$query`, `$row['username']`, and `$row['email']` unescaped allows arbitrary JavaScript execution in the victim's browser.
- **Fix:** Escape all dynamic output using `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`.

## Vulnerability #5: SQL Injection in Login Query
- **Lines:** 31–33
- **Type:** SQL Injection (Authentication Bypass)
- **Impact:** Submitting `' OR '1'='1' -- ` bypasses password verification and logs into any account.
- **Fix:** Look up the user by `username` using a PDO prepared statement (`WHERE username = :username`).

## Vulnerability #6: Plaintext Password Storage and Comparison
- **Lines:** 32–34
- **Type:** Insecure Authentication / Cryptographic Failure
- **Impact:** Comparing plaintext passwords in SQL means any database leak immediately compromises every user account.
- **Fix:** Hash passwords with `password_hash($password, PASSWORD_DEFAULT)` and verify with `password_verify($password, $user['password_hash'])`.

## Vulnerability #7: Session Fixation on Login
- **Lines:** 36–39
- **Type:** Session Fixation
- **Impact:** Reusing a pre-login session ID allows an attacker who planted a session cookie to hijack the authenticated session.
- **Fix:** Call `session_regenerate_id(true)` immediately after verifying credentials.

## Vulnerability #8: Username Enumeration (Information Disclosure)
- **Lines:** 41–43
- **Type:** Information Disclosure
- **Impact:** Returning `"Wrong password for user: $username"` confirms valid usernames to attackers and also creates reflected XSS.
- **Fix:** Return a generic message (`"Invalid username or password."`) without echoing the input.

## Vulnerability #9: SQL Injection in Profile Bio Update
- **Lines:** 49–51
- **Type:** SQL Injection
- **Impact:** Interpolating `$bio` and `$userId` into `UPDATE users SET bio = '...'` allows modifying arbitrary rows or escalating privileges.
- **Fix:** Require an authenticated session user ID and execute a PDO prepared statement with bound `:bio` and `:id` parameters.

## Vulnerability #10: Missing CSRF Protection on Profile Update
- **Lines:** 46–53
- **Type:** Cross-Site Request Forgery (CSRF)
- **Impact:** A malicious site can submit a hidden POST request to overwrite a logged-in user's bio.
- **Fix:** Verify the session CSRF token via `hash_equals()` before processing the update.

## Vulnerability #11: Reflected XSS in Bio Confirmation Message
- **Lines:** 52–54
- **Type:** Cross-Site Scripting (XSS)
- **Impact:** Echoing `$bio` directly executes injected scripts immediately after submission.
- **Fix:** Wrap `$bio` in `htmlspecialchars($bio, ENT_QUOTES, 'UTF-8')`.

## Vulnerability #12: Unrestricted File Upload (No MIME Validation & Original Filename)
- **Lines:** 57–63
- **Type:** Insecure File Upload (Remote Code Execution)
- **Impact:** Using the attacker's original filename (e.g., `shell.php`) without inspecting file content lets attackers upload and execute PHP scripts.
- **Fix:** Validate real MIME type via `finfo_file()`, confirm image validity with `getimagesize()`, allow only image extensions, and rename with `bin2hex(random_bytes(16))`.

## Vulnerability #13: Missing File Size Limit
- **Lines:** 57–63
- **Type:** Denial of Service / Insecure File Upload
- **Impact:** Attackers can upload huge files and exhaust server disk space or memory.
- **Fix:** Enforce a strict 2 MB maximum size limit (`2 * 1024 * 1024` bytes) before moving the file.

## Vulnerability #14: Uploads Stored Directly in Public Web Root
- **Lines:** 61–62
- **Type:** Insecure File Storage
- **Impact:** Files stored in a public `uploads/` folder without access restrictions can be executed or accessed directly by URL.
- **Fix:** Store uploads inside a protected directory denied by `.htaccess` (`Deny from all`) and stream them through an authenticated endpoint.

## Vulnerability #15: XSS via Uploaded Filename
- **Lines:** 63–64
- **Type:** Cross-Site Scripting (XSS)
- **Impact:** Echoing `$_FILES['avatar']['name']` unescaped allows XSS via crafted filenames.
- **Fix:** Escape all displayed filenames with `htmlspecialchars()` (and display the safe stored reference).

## Vulnerability #16: Non-Prepared `mysqli->query()` Calls Throughout
- **Lines:** 15, 32, 50
- **Type:** Systemic SQL Injection Risk
- **Impact:** Mixing SQL syntax with raw variables across all features creates recurring injection vulnerabilities.
- **Fix:** Migrate all database access to PDO with `PDO::ATTR_EMULATE_PREPARES => false` and prepared statements everywhere.

## Vulnerability #17: Missing HTTP Security Headers
- **Lines:** Entire file
- **Type:** Security Misconfiguration
- **Impact:** Without `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, and `Content-Security-Policy`, the app is exposed to MIME sniffing, clickjacking, and script injection.
- **Fix:** Send all required HTTP security headers at the top of every response.
