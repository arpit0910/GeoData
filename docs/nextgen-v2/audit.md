# NextGen approval checkpoint · audit

Baseline e5152dc plus the existing staged redesign. Chrome captures of the running app at 1440 and 390 are in the local review folder. The 115-test Laravel baseline passed with 685 assertions on SQLite. See [route inventory](routes.md) for public views, forms, guards and actions from 464 registered routes.

## Findings before changes

- Major · website/home and site.css. The navy hero puts the API controls into a perspective laptop. At 390 the screen is inert. Give the sample endpoint a readable native input, an inline answer and a switchable visual.
- Major · partials/story. A single scene depends on an observer with viewport margins sampled at startup. Each narrative consumes 56vh even with very little copy. The mobile rule hides the scene. Pair every chapter with its own rendered result and keep only the chapter navigation sticky. Check both scroll directions and resize.
- Major · partials/solutions and subscriptions/catalog. Four identically weighted photos and four price cards make a second pass over the same products. Replace the former with workflow demonstrations and the latter with a compact allowance comparison.
- Major · earlier local concept. Sample market trends were synthesized. Use stored snapshots and real NAV dates, with an intraday range when the database cannot provide history.
- Moderate · the 1320px wrapper, small navigation and large quantity of eyebrow labels split attention between repeated headlines. Use the original Inter variable face, a larger heading and a 1560px maximum canvas. Keep monospace for technical output. Mobile must permit direct interaction and wrapping.

## Direction

Product — developers integrate Indian address, banking and market records. Business buyers compare coverage and request terms.
Character — exact, tactile, matter-of-fact.
World — city blocks, postal records, branch identifiers and dated market observations.
Moments — change a PIN to see an address resolve, then inspect what the application received.
Signature — amber traces the route from a selected identifier to the resulting field.

## Constraints and tools

Laravel 9.52.21, Blade partials, Laravel Mix, local Tailwind 3 utilities, Alpine, vanilla JS. No Vite migration. Shared public layout serves SEO and social metadata. Sitemap and old landing aliases retain their URLs. No public analytics provider found. WebsiteQuery stores sales enquiries. PublicPlanCatalog supplies actual active plans and billing cycles. Checkout, subscriptions, Razorpay settings, sessions, credit middleware and admin flows stay on the existing application. Product data comes from config/solutions.php, config/public_examples.php, the market services and existing public financial tables. News retains its original listing, article and publication logic. No production writes.

Project skills use .agents/skills/<name>/SKILL.md. Codex reported 11 enabled skills. See [environment](../codex-environment.md) for exact invocations, requirements and limitations. Additional standalone copywriting, copy editing, signup, pricing, site architecture and analytics skills are unavailable. Boost MCP is incompatible with Laravel 9. Use installed Laravel sources over newer Context7 examples.

The six rendered reference sites were inspected on desktop and mobile. Linear and Framer informed the product-first view, Stripe and Plaid the positioning of the main action, Vercel the broad composition and Resend the focused copy. No artwork, code or brand elements were imported.

