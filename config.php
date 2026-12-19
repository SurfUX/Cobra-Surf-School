<?php
// Cobra Surf School — update these details before launch.
define('PHONE', '+94 77 897 3255');
define('WA', '94778973255');
define('CONTACT_EMAIL', 'cobrasurfschool@gmail.com');
define('GOOGLE_MAPS_URL', 'https://share.google/bR5OshNve6gbIl3iB');
define('FACEBOOK_URL', 'https://www.facebook.com/your-page'); // Replace with the real Facebook page URL.
define('INSTAGRAM_URL', 'https://www.instagram.com/your-account/'); // Replace with the real Instagram profile URL.
define('GMAIL_APP_PASSWORD', 'PASTE_YOUR_16_CHARACTER_APP_PASSWORD_HERE'); // Add Gmail App Password here before enabling email enquiries.
define('LOCATION', 'Weligama, Sri Lanka');
define('SITE_NAME', 'The Cobra Surf Camp');
define('OPENING_HOURS', 'Monday – Sunday · 6:00 AM – 6:00 PM');
define('WA_BASE', 'https://wa.me/' . WA);
function wa_link(string $message = 'Hi Cobra Surf School! I would love to plan a surf session.'): string { return WA_BASE . '?text=' . rawurlencode($message); }
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
