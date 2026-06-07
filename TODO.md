# TODO - Admin-only dashboard

- [ ] Add admin-only middleware to route GET `/dashboard`
- [ ] Ensure middleware exists (create if missing) or use existing one
- [ ] Redirect non-admin users to `/customer-dashboard` (or `/login` if unauthenticated)
- [ ] Run `php artisan route:list --path=dashboard` to verify
- [ ] Quick test in browser: `/dashboard` as admin vs customer

