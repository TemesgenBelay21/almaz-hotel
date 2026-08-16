<?php

declare(strict_types=1);

// BASE_URL is the path prefix the app lives under.
// - Local XAMPP in a subfolder: '/almaz-hotel/public'
// - Deployed at a domain root: ''
define('BASE_URL', '/almaz-hotel/almaz-hotel/public');

// SITE_URL is the full absolute URL of the live site (used in emails,
// Open Graph tags, and the Chapa payment return_url).
define('SITE_URL', 'http://localhost/almaz-hotel/almaz-hotel/public');

// How many hours before check-in a guest is still allowed to cancel
// or modify their own booking online.
define('CANCELLATION_WINDOW_HOURS', 24);
