# SetuGeo public design system

Use the approved NextGen split preview as the visual reference. The source of truth for tokens and responsive rules is public/assets/site.css and public/assets/nextgen.css. Blade components live in resources/views/website/partials.

## Visual language

- Use #030303 for the page, #111 and #191919 for raised surfaces and #292929 for dividers. Keep headings white and supporting text #b2b2b7 or lighter.
- Use #ffae21 with dark text for primary actions and #ffc257 on hover. Keep focus outlines visible. Use signs and text alongside change colours.
- Use the original satellite logo without filters, editing or redrawing. Keep the locally hosted Inter variable font and system monospace for code. Use the fluid display, page, section and body tokens. Constrain paragraphs to comfortable line lengths.
- Cap editorial sections at 1320px and the interactive grid at 1560px. Use 7px corners and fine dividers. Keep controls and values in HTML, with canvas and SVG illustrations.

## Components and behaviour

Navigation and footer use named routes. Show Talk to sales first on available product pages and Register interest for upcoming products. Product copy comes from config/solutions.php, examples from config/public_examples.php and prices from PublicPlanCatalog. Do not put offer amounts, platform usage or availability claims in decorative images.

Use the shared explorer, journey, fleet, playground, developer, quotes, questions, sales and contact-form partials. The subscription catalog and checkout remain shared. Preserve existing form names, CSRF fields, keyboard behaviour and validation feedback.

The header collapses at 1140px. At 940px and below, chapters stack and their navigation scrolls with them. Keep scrolling native. Respect reduced motion. Keep charts keyboard operable and provide dates and values in text.

Rebuild generated utility styles and icons with npm run build:public after changing Blade utility classes. Review at 320, 390, 768, 1024, 1440 and 1920px, with long product names and empty data.
