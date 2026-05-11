# Pre-Launch Checklist

Use this checklist before publishing to production.

## 1. Environment & Security
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set real `APP_KEY`
- [ ] Set correct `APP_URL` with HTTPS domain
- [ ] Ensure HTTPS redirect is enabled at web server level
- [ ] Set secure cookie/session config for HTTPS

## 2. Database & Migrations
- [ ] Run full migrations on production:
  - `php artisan migrate --force`
- [ ] Confirm new tables/columns exist:
  - `plan_change_requests`
  - `users.is_admin`
  - `users.plan_changed_at`
  - `users.plan_expires_at`
- [ ] Verify no migration errors in logs

## 3. Admin Bootstrap
- [ ] Grant at least one admin user:
  - `php artisan user:make-admin admin@example.com`
- [ ] Verify non-admin gets `403` on `/admin/plan-requests`
- [ ] Verify admin can approve/reject requests

## 4. Email & Notifications
- [ ] Configure production mail provider (`MAIL_*`)
- [ ] Test plan decision emails:
  - Approve request -> user receives approval mail
  - Reject request -> user receives rejection mail

## 5. Storage & Uploads
- [ ] Verify receipt uploads work (`plan-receipts` storage)
- [ ] Verify storage permissions and backup policy
- [ ] Confirm sensitive files are not publicly exposed

## 6. Rate Limits & Abuse Protection
- [ ] Confirm throttle behavior:
  - Login POST: `6/min`
  - Billing request actions: `8/min`
  - Save QR: `30/min`
- [ ] Confirm app handles rate-limit errors gracefully

## 7. Core Functional QA
- [ ] Landing page loads and plan CTAs route correctly
- [ ] Register -> Login -> Home flow works
- [ ] Billing request creation/upload/cancel works
- [ ] Admin approval updates `users.plan`
- [ ] Contact and payment pages show correct information

## 8. Monitoring & Recovery
- [ ] Enable error monitoring (Sentry/Flare/etc.)
- [ ] Configure log retention and rotation
- [ ] Confirm automated DB backups
- [ ] Perform one restore test from backup

## 9. Final Commands
- [ ] `php artisan route:list`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] `php artisan test`

