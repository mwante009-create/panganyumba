PANGANYUMBA - HOMEPAGE BOOTSTRAP UPDATE

Files in this patch:
1) resources/views/welcome.blade.php
2) routes/web.php

What changes:
- Replaces the custom-CSS-only homepage with a responsive Bootstrap 5.3 homepage.
- Keeps existing route names for login, registration, public property listings, and dashboard.
- Loads up to six latest available properties on the homepage, including each property's primary image.
- Adds working public search form fields supported by the current PropertyController: search and category (houses/plots).
- Shows a clear empty state when there are no public listings.

Installation (Windows PowerShell):
1. Make a backup of these two files first.
2. Extract this ZIP into your Laravel project root and allow it to replace the two files, preserving the folders.
3. Run:
   php artisan optimize:clear
   php artisan route:list --name=home
4. Start the app:
   php artisan serve
5. Open http://127.0.0.1:8000 and test:
   - homepage on desktop and mobile widths
   - search by location/title
   - category houses and plots
   - property cards and details links
   - login, registration, dashboard links

Notes:
- Bootstrap CSS/JS and Bootstrap Icons are loaded from jsDelivr CDN; internet access is needed for these assets.
- Property images use Laravel's public storage disk. If images are not visible, check that `php artisan storage:link` has been run and that the image files exist under storage/app/public.
- No database migration is included or required for this homepage update.
- This patch does not claim to finish or certify the entire PangaNyumba project. It updates the homepage and connects it to the existing public property listing data.
