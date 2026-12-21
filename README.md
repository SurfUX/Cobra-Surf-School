# The Cobra Surf Camp website

## Replace website images
All website photography is now local. Replace the image files in `assets/img/` with your own photos, keeping the exact filenames.

- `photo-01.jpg`, `photo-02.jpg`, etc. — website sections and gallery/hero images
- `instructor-01.jpg` — Instructor 01 portrait
- `instructor-02.jpg` — Instructor 02 portrait
- `instructor-03.jpg` — Instructor 03 portrait
- `cobra-logo.webp` — school logo

The `photo-*.jpg` placeholder files are intentionally empty; copy your own JPG images over them.

## Instructor names
Edit `instructors.php` and replace Instructor 01/02/03 and their role descriptions with the real names and details.

## SurfUX credit
The footer includes a clickable SurfUX credit linking to https://surfux.com/.

## Run locally
Place the folder in XAMPP `htdocs` and open it through localhost.


## Updated contact and email settings
- Contact email: `cobrasurfschool@gmail.com`
- WhatsApp: `+94 77 897 3255` (`94778973255`)
- Google Maps share link is configured in `config.php`; the contact page includes an embedded Weligama map and a button to open the exact shared pin.
- Facebook and Instagram links are editable in `config.php` (`FACEBOOK_URL`, `INSTAGRAM_URL`). Replace the placeholder profile URLs with the real pages.

### Enable contact-form emails to Gmail
1. Open `config.php`.
2. Generate a Google App Password for the Gmail account (2-Step Verification must be enabled).
3. Replace `PASTE_YOUR_16_CHARACTER_APP_PASSWORD_HERE` in `GMAIL_APP_PASSWORD` with the 16-character App Password. Do not use your normal Gmail password.
4. Upload the project to a PHP hosting account that allows outbound SMTP connections to `smtp.gmail.com` on port 587.
5. Submit a test enquiry from `contact.php`. Successful enquiries are delivered to `cobrasurfschool@gmail.com`.

The three instructor portrait files are in `assets/img/instructor-01.jpg`, `instructor-02.jpg`, and `instructor-03.jpg`. The current portraits are illustrative placeholders, not verified photographs of the named staff; replace them with the real instructors' photos before publishing.

The included Weligama-inspired surf visuals are AI-created concept images for the website layout. Replace them with the school’s own licensed photos if you have authentic Cobra Surf School action shots.


## SEO and clean URLs
- Page-specific SEO titles and meta descriptions have been added, along with Open Graph/Twitter sharing metadata and LocalBusiness-style structured data for the Weligama surf school.
- The site uses the hosting domain automatically for canonical and social image URLs. Add the live domain to Google Search Console after launch and submit a sitemap when the final domain is known.
- `.htaccess` enables extensionless URLs such as `/contact` and redirects direct `.php` URLs to the clean version. This requires Apache with `mod_rewrite` enabled and `AllowOverride All`.
- Opening hours are Monday–Sunday, 6:00 AM–6:00 PM.
- SurfUX is credited in the footer as the website design and development company in Sri Lanka.


## Client updates (21 December 2026)
- Reworked the lessons page with individual, two-person and group beginner/intermediate options, surf guiding and board rental using the latest supplied prices and durations.
- Added a complimentary fresh coconut after every surf lesson.
- Added a note that surf tour prices may vary by selected locations and travel distance.
- Reworked the Cafe page as Cobra Cafe, featuring a tropical juice-bar menu. The juice names and descriptions are suggested menu concepts and should be confirmed against the cafe's actual ingredients and availability before publishing.
