# The Skinstitute — PHP website theme

A complete, responsive PHP theme for The Skinstitute (Dr Kumar Abhishek, Nayapalli, Bhubaneswar).
Phase 1 is the full design and front end. Phase 2 connects the forms (booking, contact, call back, newsletter).

## What is inside

| Page | Address | File |
|---|---|---|
| Home | `/` | `index.php` |
| All treatments (with filters) | `/treatments` | `treatments.php` |
| One treatment (47 pages from data) | `/treatments/laser-hair-removal` | `treatment.php` |
| Results (before / after) | `/results` | `results.php` |
| Clinic and doctor | `/about` | `about.php` |
| Blog | `/blog` | `blog.php` |
| Blog article (6 articles) | `/blog/acne-myths` | `article.php` |
| Contact | `/contact` | `contact.php` |
| Book a visit (4 steps) | `/book` | `book.php` |
| Privacy, Terms | `/privacy-policy`, `/terms` | `privacy-policy.php`, `terms.php` |
| Style guide | `/style-guide` | `style-guide.php` |
| Not found | any wrong address | `404.php` |
| Sitemap | `/sitemap.xml` | `sitemap.php` |

```
includes/
  config.php            clinic name, phone, address, fee, offers, social links
  functions.php         helpers (links, icons, buttons)
  bootstrap.php         loads everything
  data/treatments.php   categories and all treatments
  data/posts.php        blog articles
  data/faqs.php         home page questions
  partials/             head, header, footer, call-to-action, page hero
assets/
  css/main.css          all styles (colours at the top under "Tokens")
  js/main.js            menu, animations, sliders, tabs, filters, forms, booking steps
  vendor/               GSAP, ScrollTrigger and Lenis (stored locally, no CDN needed)
  img/                  photos
.htaccess               clean addresses, 404 page, caching, security headers
router.php              only for testing on your own computer
```

## Features

- Sticky header that hides on scroll down and comes back on scroll up; full-screen phone menu
- Smooth scrolling (Lenis) and GSAP animations: hero entrance, word-by-word headings, fade-ups, counters, parallax photos
- "What we treat" list with photo change, before/after drag sliders, pricing tabs, FAQ accordions
- Treatment, results and blog filters (the treatments filter also works from links like `/treatments?cat=lasers`)
- 4-step booking form with live summary, contact form with field checks, call-back and newsletter boxes
- Photo gallery with a lightbox, article reading bar and table of contents, copy-link and WhatsApp share
- Floating WhatsApp button and back-to-top button
- SEO: page titles and descriptions, canonical links, Open Graph tags, schema (MedicalClinic, Physician, MedicalProcedure, FAQPage, BlogPosting, BreadcrumbList), sitemap and robots.txt
- Works on phones, tablets and large screens (breakpoints 1199, 991, 767 and 479 px); respects "reduce motion"; keyboard friendly

## Upload to Hostinger (or any PHP hosting)

1. Open hPanel → **File Manager** → `public_html` of the domain (take a backup of the old site first).
2. Upload the zip and choose **Extract**. The files (index.php, .htaccess, assets, includes…) must sit directly inside `public_html`.
3. Open the site. Clean addresses like `/treatments` work through `.htaccess`.
4. On the live server, open `.htaccess` and remove the `#` from the two "Force HTTPS" lines.

PHP 8.0 or newer is needed. If the site goes in a sub-folder (for example `/new/`), change `RewriteBase /` to `RewriteBase /new/` and `ErrorDocument 404 /404.php` to `/new/404.php`.

## Test on your own computer

```
cd skinstitute
php -S localhost:8000 router.php
```
Then open http://localhost:8000

## Where to change things

- Phone, email, address, opening hours, fee, offers, social links: `includes/config.php`
- Treatments (name, text, steps, questions): `includes/data/treatments.php`
- Blog articles: `includes/data/posts.php`
- Home page questions: `includes/data/faqs.php`
- Colours and fonts: top of `assets/css/main.css`
- Booking time slots: `$times` in `book.php`

## Must fill in before launch

- [ ] Opening hours (`config.php`)
- [ ] Dr Kumar Abhishek's photo, degrees, registration number, years of practice (`about.php`, home "Meet the doctor")
- [ ] Real before / after photos with written patient consent (`results.php`, home "Real results")
- [ ] Real patient reviews (home "Patient stories")
- [ ] Clinic history (`about.php`, "Our story")
- [ ] Check that the offers in `config.php` are still running, or set `'offers' => []`
- [ ] Have the doctor review all medical text in treatments and blog posts
- [ ] Have privacy policy and terms reviewed
- [ ] Replace AI photos of the clinic with real clinic photos where possible

## Photos

The photos are AI-generated on the Magnific account for this project. A few clinic photos show a generic "Skin Clinic" sign on the wall (about-consult, step-*, reception, clinic-device); swap these for real Skinstitute photos when you can. Keep the same file names when you replace a photo
(for example a new `assets/img/reception.jpg`), and every page that uses it updates.

## Phase 2 (next)

Forms currently check the fields and show a thank-you message. Next phase: save bookings and messages (MySQL), email the clinic
(PHPMailer / SMTP), spam protection and an admin page to see bookings.
