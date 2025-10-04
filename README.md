# FireShield Systems — PHP + Bootstrap Site

This is a clean, original website scaffold inspired by typical fire-safety services websites. It is **not** a copy of any existing site or content.

## Structure
```
/
├── index.php
├── about.php
├── services.php
├── products.php
├── projects.php
├── contact.php
├── send_mail.php
├── includes/
│   ├── config.php
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
└── assets/
    ├── css/style.css
    ├── js/main.js
    └── img/{logo.svg, placeholder.svg, cert-iso.svg}
```

## Setup
1. Upload all files to your PHP hosting (Apache/Nginx).
2. Update contact email in `send_mail.php` and company details in `includes/config.php`.
3. Ensure PHP `mail()` is enabled on your host, or replace with SMTP (e.g., PHPMailer).

## Notes
- Bootstrap and Bootstrap Icons are loaded via CDN.
- Replace placeholder images with real photos and product images.
- Add your privacy policy and terms pages if required.
