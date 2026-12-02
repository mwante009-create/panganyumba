# PangaNyumba — Final Engineering Review

## Key fixes included

- Public property marketplace is accessible without an account at `/matangazo`.
- Public listing/detail pages were redesigned for responsive mobile/desktop use.
- Account creation remains available for tenant/owner/agent; admin is not self-registerable.
- Admin dashboard now redirects directly to the protected `/admin/dashboard`.
- Admin users are treated as system superusers for permission checks.
- Property management now allows admin/property_manager to manage existing properties.
- Admin can assign a listing to an active owner when creating/editing a property.
- Non-admin users cannot manually create a listing as `rented`/`sold`; new listings remain available.
- Fixed missing admin dashboard view.
- Added missing role management views.
- Fixed role/permission resource routes so unsupported `show` actions are not registered.
- Fixed notification controller route/method mismatch.
- Fixed custom notification storage to use the project's custom notifications table.
- Fixed notification UI to use `title`/`message` columns instead of Laravel's standard `data` column.
- Fixed invalid rental-application notification URL.
- Fixed report methods that were referenced by routes but missing.
- Fixed outstanding-rent report calculation; `balance` is an accessor, not a database column.
- Added CSV payment export.
- Fixed admin payment `payment_for` filtering.
- Added protection against deleting the last active admin.
- Prevented deletion of users that own properties or have financial/rental records.
- Added active-account enforcement to web login.
- Added `phone` migration because the API/profile code uses the `phone` field.
- Added Tanzania timezone configuration and scheduler timezone.
- Added custom 403/404/500 pages.
- Unified admin styling and responsive form/table layout.
- Added missing admin navigation to invoices, reports, roles and permissions.
- Cleared compiled Blade views from the package so changed templates are recompiled cleanly.

## Validation performed

- PHP syntax check: 99 PHP files checked successfully.
- Explicit web/API controller route methods were checked: no missing methods found.
- Controller-referenced Blade views were checked: no missing views found.
- Duplicate PHP class declarations were checked: none found.
- Blade directive balance was checked: no mismatches found.
- `php artisan route:list` on the packaged project generated 118 routes successfully.

## After replacing the project

From the project directory:

```powershell
php artisan migrate
php artisan storage:link
php artisan optimize:clear
php artisan route:list
php artisan schedule:list
php artisan about
```

Build frontend assets if needed:

```powershell
npm install
npm run build
```

For local development:

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

Then:

```powershell
ngrok http 8000
```

Do not run `php artisan migrate:fresh` on the existing database.
