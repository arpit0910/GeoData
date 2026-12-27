# SetuGeo PIN story

Local review at http://127.0.0.1:8034/ uses the main Laravel catalogue and overrides only preview views and cinema assets. Start from the project root with `php -S 127.0.0.1:8034 -t public docs/cinematic/signal/preview.php`. The router limits access to localhost and read-only requests. The current approved amber site stays on port 8000 until design approval.

## Storyboard

| Scroll position | Visual | Product meaning |
| --- | --- | --- |
| Opening | The satellite orbits as the telescope recedes. The native pointer has a page-wide amber ring on fine-pointer devices. | Each product heading is a link. Follow a PIN code starts the sample. |
| 0–26% | Six digits rise into view over the foothills. | The shopper enters 302001. |
| 26–63% | The sun and palace rise while a path draws across the city. | The sample request uses the location path in PublicExplorer. |
| 63–100% | A checked pin lands over Jaipur. | The city and state come from the same example as the playground. Street and building still need shopper input. |
| Release | Native scrolling resumes past the city. | Explore the location solution, workflows, playground, plans or sales. |

The graphic depicts an illustrative cityscape. The map path does not represent precise geocoding or a live delivery. No API calls or billing are triggered by scrolling.

## Verification

Run check.cjs, access.cjs and record.cjs with Node from the project root with Playwright Chrome, WebKit and video support. Set SIGNAL_URL to the site under review including its trailing slash. Local captures are under storage/framework/cache/setugeo-preview. The review archive includes desktop and mobile WebM files and PNG frames by viewport width and scene.

Chromium and WebKit passed forward and reverse chapter checks with no horizontal overflow at 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 pixels. Pointer centring, keyboard Page Down, reload, reduced motion and disabled JavaScript were checked in Chromium. The homepage Axe check reported no violations in the tested state. The PIN solution, mobile menu, plans disclosure and playground samples were exercised. Physical devices, payments and external enquiries were outside this preview.

Lighthouse mobile simulation on localhost measured 92 performance, 100 accessibility, 100 best practices and 61 SEO. The preview intentionally blocks indexing and does not serve the production robots file. LCP measured 3.3 seconds, above the 2.5 second target. CLS was 0 and total blocking time was 10 ms. Concurrent headless runs measured median frame gaps of 15.7 ms on desktop and 8.5 ms on mobile with occasional gaps up to 79 ms.

