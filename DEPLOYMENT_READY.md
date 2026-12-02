# PangaNyumba mobile and production readiness

## Release status

The local release candidate has been built and verified, but it has **not been deployed to a live server**. The workspace `.env` is configured for local development (`APP_ENV=local`, `APP_DEBUG=true`, SQLite, `APP_URL=http://localhost:8000`); it must never be copied to production. All local database migrations, including maintenance requests and gateway reference fields, have now been applied.

Live deployment still needs access to the chosen hosting account/server, production database and secrets, the confirmed public domain/TLS setup, and Selcom merchant credentials plus callback registration. No hosting connection or production credentials are available in this workspace, so a live release or real wallet transaction cannot be performed from here.

## Free demo hosting (Render)

The repository now includes a Docker image and `render.yaml` for a temporary Render demo using a free web service and free PostgreSQL database. Render provides an HTTPS `onrender.com` address. Its free web service sleeps after 15 minutes without traffic and can take about a minute to wake. Its filesystem is temporary, so property photos and uploaded files can disappear after a restart or deploy. Free PostgreSQL expires after 30 days. Render explicitly says its free plans are for evaluation and should not host production applications. See [Render's free plan limits](https://render.com/docs/free).

To start the demo deployment:

1. Create an empty private GitHub repository. From PowerShell in this project folder, run `git init`, `git add .`, `git commit -m "Prepare PangaNyumba free demo deployment"`, `git branch -M main`, `git remote add origin https://github.com/USERNAME/REPOSITORY.git`, and `git push -u origin main`. Replace the final URL with your repository URL. `.env` and local SQLite databases are excluded from Git.
2. In Render choose **New → Blueprint** and connect that GitHub repository; Render reads `render.yaml` and creates the app and demo database.
3. Enter the admin name, email and a unique password of at least 16 characters when Render asks for the secret environment variables. Do not reuse a personal password. The seeder no longer has a built-in admin password and does not print credentials.
4. Render generates and retains `APP_KEY`; wait for the build, migrations and health check to complete. Open the generated HTTPS address and sign in with the admin email/password entered in Render.
5. Use made-up demo accounts/data only. Keep Selcom credentials unset; free hosting is not configured for real payment collection. Back up any demo data you need before the 30-day database expiration.

The deployment is prepared but not yet live: this workspace has no Git remote or connected Render account. The next step requiring your account is creating the private GitHub repository, pushing the project, and connecting it to Render. Never paste GitHub, Render, administrator, or payment-provider secrets into this chat.

After the production server and values in `.env.production.example` are supplied through the host's secret settings, the release commands are:

```sh
composer install --no-dev --prefer-dist --optimize-autoloader
npm ci
npm run build
php artisan storage:link
php artisan migrate --force
php artisan optimize
php artisan about
php artisan route:list
php artisan schedule:list
```

Back up the production database before applying migrations. Set the scheduler to run every minute, verify the public HTTPS health route and core user flows, then complete a Selcom sandbox transaction and reconciliation before enabling live wallet collection.

## Mobile app

PangaNyumba can be installed from its secure website as a Progressive Web App (PWA). It uses the existing Laravel account and role permissions, so the marketplace, rental applications, leases, invoices, payment records, notifications, reports and administration remain connected to the same system.

- Android: open the HTTPS site in Chrome and choose **Install app** (or **Add to Home screen**).
- iPhone/iPad: open the HTTPS site in Safari, tap **Share**, then **Add to Home Screen**.
- The service worker only provides an offline message and does not cache authenticated screens, API data, or financial information. Internet access is required for sign-in and all system actions.
- The app requires HTTPS in production. A browser may omit its install prompt if its PWA requirements are not met.
- After the site has been deployed to its HTTPS address, use that address to install it. On Android, open it in Chrome and choose **Install app** from the browser menu or the in-app install button after signing in. On iPhone, open it in Safari and use **Share → Add to Home Screen**. The project currently has no confirmed live URL, so it cannot yet be downloaded from an app store.

## Service added for tenants and owners

Tenants can report a repair issue against an active lease, mark how urgent it is, and follow progress. The relevant owner or property manager can respond and mark work as in progress or resolved. Both parties receive an in-app notification when the request or its status changes. Tenants can cancel a request before work starts. Access is limited to the tenant on the lease, that property's owner, and authorized managers.

## Payment and contract rules

- A rent payment request remains pending until an authorized manager confirms it. Pending amounts reserve that portion of the invoice balance, so another request cannot claim the same balance.
- Confirming, failing, or reversing a payment recalculates the invoice total. Repeating an approval does not issue a second receipt or confirmation message.
- A contract term is available only after every payment for that term has been confirmed. If there is no invoice, a payment is pending, or an invoice was cancelled, the system gives the user the next step and a link back to the invoice or contract calculator.
- Manual bank/mobile-money records remain available. The rent payment screen now also supports Selcom USSD push for a tenant wallet. A payment remains pending until Selcom calls the authenticated notification endpoint; a successful push request by itself is never treated as money received.

## Selcom mobile-money setup

1. Obtain Selcom collection/API access, API key, API secret, vendor ID, PIN, the correct API base URL, and C2B callback authorization token from Selcom. Sandbox/production endpoints and merchant permissions are supplied by the provider; do not guess them in production.
2. Add `SELCOM_BASE_URL`, `SELCOM_API_KEY`, `SELCOM_API_SECRET`, `SELCOM_VENDOR`, `SELCOM_PIN`, and a long random `SELCOM_CALLBACK_TOKEN` to the production secret store or server `.env`. Never commit these values. Run `php artisan config:cache` after updating them.
3. Register these HTTPS callback URLs with Selcom's C2B collection configuration:
   - Lookup: `https://your-domain.example/api/v1/selcom/lookup`
   - Validation: `https://your-domain.example/api/v1/selcom/validation`
   - Payment notification: `https://your-domain.example/api/v1/selcom/notification`
   Configure Selcom to send `Authorization: Bearer <SELCOM_CALLBACK_TOKEN>` to both callbacks.
4. Confirm the provider's exact base URL and callback payload with Selcom, then test a sandbox payment end to end. The API records ambiguous network timeouts as pending to prevent duplicate charges; reconcile them with the provider before retrying.
5. The Selcom option stays disabled with a clear user message until all required configuration values are present. Existing manual transfer records continue to work.
6. Successful wallet transaction IDs and Selcom references are stored separately from the PangaNyumba request ID, with database uniqueness constraints for reconciliation and duplicate protection.

## Production deployment checklist

1. Provision a production host with PHP 8.3+, required Laravel PHP extensions, Composer, Node.js, and MySQL 8/MariaDB. Point the domain to Laravel's `public/` directory and enable HTTPS.
2. Configure production environment values from `.env.production.example` on the host. Use a unique database and strong credentials; set `APP_DEBUG=false`, the real HTTPS `APP_URL`, secure session settings, and a private `APP_KEY`. Never copy a developer `.env` or commit production secrets.
3. Build assets and deploy the release:

   ```sh
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci
   npm run build
   php artisan storage:link
   php artisan migrate --force
   php artisan optimize
   ```

   Back up the production database before migrations. Never use `migrate:fresh` against production data.
4. Set ownership and writable permissions for `storage/` and `bootstrap/cache/`. Configure the web server to serve only `public/`, deny access to dotfiles, and forward requests to `public/index.php`.
5. Configure and verify SMTP and a Tanzania SMS provider (Beem or Africa's Talking) using credentials supplied by the service owner. Confirm outbound email and SMS deliverability.
6. Configure a process supervisor for `php artisan queue:work` if queued work is used, and schedule Laravel's scheduler once per minute. Configure database backups, log rotation, uptime monitoring and a rollback release.
7. Run the production smoke checks after release:

   ```sh
   php artisan about
   php artisan route:list
   php artisan schedule:list
   ```

   Then verify HTTPS, registration/login, role-specific navigation, property images, application review, lease and invoice flows, payment records/receipts, notifications, password reset, and installation on a real Android and iOS device.

## Items requiring production owner/provider details

- Hosting or cloud account, domain DNS access, TLS certificate, and production database credentials.
- Verified SMTP sender and provider credentials for outgoing email and SMS.
- Selcom merchant account approval, environment-specific API base URL and credentials, plus provider-side registration of the lookup and notification callback URLs before live mobile-money collection can start.
- Apple App Store / Google Play developer accounts only if store-distributed native packages are required. This deliverable is an installable web app.
- Selcom sandbox/live merchant credentials and callback registration are needed to run a real end-to-end wallet payment. These credentials are not present in the local workspace.

## Local verification completed

- `php artisan test`: 31 tests passed (141 assertions), including callback authorization, Selcom request signatures, configuration-off behavior, idempotent settlement, contract access, invoice totals, maintenance workflows, mobile API access boundaries, and canonical email/phone validation.
- `php artisan view:cache`: passed.
- `php artisan route:list`: generated the web/API routes, including Selcom lookup, validation, notification, and wallet initiation routes.
- `php artisan schedule:list`: displayed the configured invoice and lease tasks.
- Mobile API access is scoped to roles and records a user is allowed to see. Agents only see payment records for properties they listed; tenants cannot browse hidden property listings.
- Registration, API login, and profile updates normalize email and Tanzanian phone numbers before duplicate checks to avoid case and format variants creating conflicting accounts.
- API registration and login have explicit per-minute throttles to reduce account creation abuse, password guessing, and avoidable SMS cost.
- `npm.cmd run build`: production frontend build passed. Vite noted that optional `fontaine` package is absent; the build still succeeds.
- Composer CLI is not installed in this local Windows environment, so `composer validate` could not be run here. Composer install/validation remain part of deployment on the production host.
