# Security fixes (December 2026)

Changes made after the security review. Git history and the committed database
dumps were left untouched on purpose and still need handling separately.

| Finding | Fix | Files |
|---|---|---|
| SVG artwork could run scripts | SVG removed from allowed artwork types; artwork folder always served as a download with a sandbox CSP | `application/controllers/Home.php`, `uploads/artwork/.htaccess`, artwork `<input accept>` in views |
| Admin uploads accepted any file (.php) | Category edit uses the upload library (jpg/jpeg/png/webp, max 2 MB); banner upload checks extension, MIME type and image data | `application/controllers/Admin.php`, `application/models/AdminModel.php` |
| Uploaded PHP could execute | `.htaccess` in `uploads/` and `assets/uploads/` refuses PHP/CGI files | `uploads/.htaccess`, `assets/uploads/.htaccess` |
| Unlimited login attempts | 5 failures per username+IP and 20 per IP within 15 minutes, then a 15-minute lock | `application/controllers/Login.php`, `application/helpers/security_hardening_helper.php` |
| Path traversal file delete | `deleteImageAjax` no longer deletes a file name sent by the browser; all deletes use `basename()` of the stored name | `application/controllers/Admin.php` |
| Guessable order pages | Order numbers use 8 random hex characters, and the confirmation page only opens for the session that placed the order | `application/controllers/Home.php` |
| No CSRF protection | CodeIgniter CSRF turned on; `assets/js/csrf.js` adds the token to every form, jQuery/XHR and fetch POST; staff toggle, expense delete and banner delete now require POST | `application/config/config.php`, `assets/js/csrf.js`, `application/views/includes/csrf_meta.php`, header views, staff/expense views |
| Raw HTML in admin tables | Enquiry, product, category, blog and banner table cells are escaped | `application/controllers/Admin.php` |
| Spam / upload abuse | Hidden honeypot field plus per-IP limits: 5 enquiries/h, 5 quotes/h, 10 orders/h, 30 artwork uploads/h | `application/controllers/Home.php`, contact/quote/checkout/home views |
| Cookie not Secure, empty encryption key | `cookie_secure` follows HTTPS; `ENCRYPTION_KEY` read from `.env` | `application/config/config.php`, `.env.example` |
| Host header / Referer redirects | `APP_URL` in `.env` fixes the site URL (Host header is validated otherwise); Referer redirects only go back to this site | `application/config/config.php`, `ps_safe_redirect_back()` |
| Debug mode by default | Missing `CI_ENV` now means production | `index.php` |
| Unused JWT library with hardcoded key | Deleted `CreatorJwt.php`, `JWT.php`, `AuthModel.php` | |
| Missing browser security headers | `nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy` | `.htaccess` |

## After deploying

1. Add to the Hostinger `.env`: `APP_URL=https://your-domain/` and `ENCRYPTION_KEY=<64 hex characters>`.
2. Make sure `CI_ENV=production` is set.
3. Change every staff password (the old SHA1 login fallback still upgrades old hashes on first login).
