# SetuGeo amber website

The approved amber version is the default at http://127.0.0.1:8000/. The earlier journey, order and palette prototypes are historical studies. Use the Laravel views in resources/views/website and public/assets/cinema.css and cinema.js for current changes.

## Walkthrough

Review screenshots are named w{viewport width}-{scene}.png. The desktop and mobile WebM recordings show scrolling between scenes.

| Scene | What to check |
| --- | --- |
| 0 and lens | The opening names the API families. Move the pointer over the telescope or scroll on touch screens to reveal its colour illustration. |
| 1 | The introduction highlights concrete uses for address, branch and market data. |
| 2 and 3 | Moving strips introduce API terms and lead into product facts. |
| 4 | Expand each solution and follow its detail or enquiry link. RC verification and challans are planned. |
| 5 | Choose a PIN or IFSC sample and inspect the JSON response. |
| 6 | Expand plans and FAQs and follow the pricing links. |
| 7 | Follow the sales enquiry or registration path. |

The mobile menu and Pincode & Address page have separate captures. The Bebas Neue display font is served locally with public/assets/bebas-neue-license.txt. The original logo remains unchanged. To regenerate its smaller delivery copy with PHP GD, run `php -d memory_limit=384M resources/responsive-logo.php`.

## Local verification

With the local catalogue available, build with `npm run build:public` and serve Laravel on port 8000. Use Chrome, Playwright WebKit, Playwright video support and Axe. Run these checks from the project root.

```sh
node docs/cinematic/integration.cjs
node docs/cinematic/menu.cjs
node docs/cinematic/walkthrough.cjs
```

Chromium and WebKit covered 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 pixel widths. The local route review covered 38 entries including the deliberate 404. The selected Laravel suite passed 120 tests with 737 assertions.

Mobile Lighthouse measured 91 performance and 100 each for accessibility, best practices and SEO. Layout shift and total blocking time were zero. Largest contentful paint took 3.3 seconds against a 2.5 second target. Check again on physical devices with production caching and compression. Automated accessibility checks still need manual review. Payment collection was disabled locally. No external enquiry, payment or production deployment was performed.

All 232 internal destinations across 155 URLs resolved, including fragment targets.
