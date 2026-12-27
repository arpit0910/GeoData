# SetuGeo Codex setup verification

**Ready for frontend work with a Laravel 9 documentation fallback.** This is an environment check only. The separate NextGen visual approval checkpoint stays in place.

## Project skills

Codex CLI 0.162.1 returned all 11 project skills enabled and zero discovery errors from a fresh app-server skills/list scan in the repository. Each invocation below maps directly to `.agents/skills/<name>/SKILL.md`. Type the dollar-prefixed name in Codex followed by the task, for example `$unslop review the homepage`. Open a fresh Codex session if an existing session shows stale selectors. [Codex skill discovery](https://developers.openai.com/codex/skills/) supports this project scope.

|Invocation and local file|Repository and pinned revision|License|Installation and dependencies|
|---|---|---|---|
|[$unslop](../.agents/skills/unslop/SKILL.md)|[heydamir/unslop · 86c7e48a902b](https://github.com/heydamir/unslop/tree/86c7e48a902b3ebab404a79489efdf16ae068773/skills/unslop)|CC BY 4.0 · Damir Sokolovsky|Native Codex skill, direct folder install. Node and Playwright for optional captures, FFmpeg for optional stories.|
|[$frontend-design](../.agents/skills/frontend-design/SKILL.md)|[anthropics/skills · 719bc4d77075](https://github.com/anthropics/skills/tree/719bc4d770751e89b8937629f83a2f87bcdef070/skills/frontend-design)|Apache 2.0|Portable Markdown. Copied only the design instructions and license. No plugin or runtime needed.|
|[$ui-ux-pro-max](../.agents/skills/ui-ux-pro-max/SKILL.md)|[nextlevelbuilder/ui-ux-pro-max-skill · 6232af2d96dd](https://github.com/nextlevelbuilder/ui-ux-pro-max-skill/tree/6232af2d96dd32274d7fbbac67c3ae3f3fffc71d/src/ui-ux-pro-max)|MIT|Upstream uipro init --ai codex template. Generated locally from the Codex platform JSON and base templates, correcting the script path to .agents/skills. Python standard library, offline CSV search.|
|[$design-slop](../.agents/skills/design-slop/SKILL.md)|[wpgaurav/design-slop · 762729ec0031](https://github.com/wpgaurav/design-slop/tree/762729ec0031c50260992cef8e7ed2562bb66f31/)|MIT|Upstream supports manual clone and install.sh codex. Used the root SKILL.md and references only.|
|[$web-design-guidelines](../.agents/skills/web-design-guidelines/SKILL.md)|[vercel-labs/agent-skills · 18e8440f8e9e](https://github.com/vercel-labs/agent-skills/tree/18e8440f8e9eebe072fe1617bf19af957e942a97/skills/web-design-guidelines)|MIT per upstream README|Upstream supports npx skills add. Copied the skill with its bundled command reference. No React skills or runtime.|
|[$playwright](../.agents/skills/playwright/SKILL.md)|[openai/skills · 49f948faa925](https://github.com/openai/skills/tree/49f948faa9258a0c61caceaf225e179651397431/skills/.curated/playwright)|Apache 2.0 + NOTICE|Native Codex skill from the requested archived collection. Adapted wrapper path and Windows instructions. Use MCP by default. The optional shell wrapper needs Bash and npx @playwright/cli, which is separate from Playwright Test.|
|[$cro](../.agents/skills/cro/SKILL.md)|[coreyhaines31/marketingskills · 52e78c716af7](https://github.com/coreyhaines31/marketingskills/tree/52e78c716af775e50b80f72025413872aa0b09b5/skills/cro)|MIT|Portable skill from the npx skills collection. Node for optional screen counts.|
|[$product-marketing](../.agents/skills/product-marketing/SKILL.md)|[coreyhaines31/marketingskills · 52e78c716af7](https://github.com/coreyhaines31/marketingskills/tree/52e78c716af775e50b80f72025413872aa0b09b5/skills/product-marketing)|MIT|Portable text skill. Product context belongs under .agents.|
|[$seo-audit](../.agents/skills/seo-audit/SKILL.md)|[coreyhaines31/marketingskills · 52e78c716af7](https://github.com/coreyhaines31/marketingskills/tree/52e78c716af775e50b80f72025413872aa0b09b5/skills/seo-audit)|MIT|Portable audit instructions. Optional external integrations were excluded.|
|[$laravel-best-practices](../.agents/skills/laravel-best-practices/SKILL.md)|[laravel/boost · 3085c83c3401](https://github.com/laravel/boost/tree/3085c83c34016723b1e4a520bdc4b8cad9e0730c/.ai/laravel/skill/laravel-best-practices)|MIT|Extracted standalone Markdown rules from Boost. Added Laravel 9 and versioned docs fallback. Verify newer recommendations before applying them.|
|[$tailwindcss-development](../.agents/skills/tailwindcss-development/SKILL.md)|[laravel/boost · 3085c83c3401](https://github.com/laravel/boost/tree/3085c83c34016723b1e4a520bdc4b8cad9e0730c/.ai/tailwindcss/3/skill/tailwindcss-development)|MIT|Boost Tailwind 3 guidance for the installed Tailwind 3.4.17. Use the same documentation fallback.|

[Complete inventory](codex-skill-sources.json) lists all 146 SKILL.md paths and full 40-character archive commits for the eight repositories, including excluded skills. It records file paths only. No unrelated skills, Claude Code or Antigravity configuration was installed in the project. Inspected repository archives and copied the selected assets without executing third-party repo installers. License and notice files are retained. The Vercel README declares MIT and its archive lacks a standalone license file, so the project copy includes the MIT terms. UI/UX Pro Max uses its upstream Codex template since the source SKILL.md for that skill targets another host. OpenAI marks its skills repository deprecated. The installed Playwright skill is pinned to the requested source.

Earlier explicit individual installs also placed unslop and design-slop under the user's Codex skills folder. Their SKILL.md files match the project versions. They were preserved. Prefer the project paths if more than one selector appears. No global marketing, framework or design suite was added.

## MCP verification

The servers below are enabled in the user's global Codex configuration and use stdio. Tested via an ephemeral local Codex app-server thread with mcpServerStatus/list and mcpServer/tool/call. No model turn, project source upload or credential output was needed. The table records observed npm package versions during setup. The configured npx commands follow current releases and may change over time.

|Server|Configured command|Package inspected|Tools|Successful invocation|
|---|---|---|---:|---|
|playwright|`npx -y @playwright/mcp@latest`|0.0.88|25|browser_tabs with list|
|context7|`npx -y @upstash/context7-mcp`|4.9.20|2|resolve-library-id for Laravel Blade returned library matches|
|chrome-devtools|`npx -y chrome-devtools-mcp@latest`|1.17.0|38|list_pages|

Global registrations are machine-local. For a new machine, run `codex mcp add <server> -- <configured command>` once per missing entry. Use `codex mcp get <server>` to inspect registration and an actual MCP call to verify connection. Keep keys and environment settings out of source control and reports.

**Laravel Boost MCP was deliberately skipped.** The application runs Laravel 9.52.21 with PHP 8.4.21. The inspected Boost revision requires Illuminate 12.41.1 or 13. A check of [114 published Boost versions](https://repo.packagist.org/p2/laravel/boost.json) found no Illuminate 9 constraint. The usual Composer development install and [Artisan installer](https://laravel.com/docs/12.x/boost) were not run. No Laravel upgrade, Composer edits or invalid server registration. Use the installed framework code, versioned Laravel 9 documentation and Context7. Reassess Boost after a separately authorized framework upgrade.

## Local development tools

Node 24.22.1, npm 8.12.1 and Python 3.15 are present. Use Node 22.19 or a newer supported LTS for the current QA packages. Project dependencies are in node_modules. Existing standalone QA caches are outside the application dependency graph. The repository ignores package-lock.json, so recorded versions describe this machine. The npm version ranges alone do not guarantee an identical future install.

|Package|Verified version|Role|
|---|---|---|
|gsap|3.15.1|Runtime package. ScrollTrigger is included at gsap/ScrollTrigger. No extra plugin package.|
|@playwright/test|1.66.1|Development dependency providing playwright 1.66.1 and the browser CLI.|
|@axe-core/playwright|4.14.1|Development integration providing axe-core 4.14.1, shared with Lighthouse.|
|lighthouse|13.9.1|Development dependency for local Chrome audits.|

Playwright installed Chromium 161.0.8219.4, Chrome Headless Shell, Firefox 162.0.1, WebKit 27.2 and its FFmpeg helper in the standard browser cache. The standalone FFmpeg executable is present. UI/UX Pro Max returned local results for responsive navigation and GSAP ScrollTrigger.

Run from the repository root after reviewing package changes and helper scripts.

```powershell
npm.cmd ls gsap playwright @playwright/test lighthouse axe-core @axe-core/playwright --all
npx.cmd --no-install playwright install
python -B -X utf8 .agents/skills/ui-ux-pro-max/scripts/search.py "responsive mobile navigation" --domain ux -n 1
node resources/verify-frontend-tools.mjs
```

The [smoke test](../resources/verify-frontend-tools.mjs) served an isolated loopback fixture, exercised scroll positions 0, 200 and 400 at widths 390, 768 and 1440 in all three engines, checked animation progress and captured 27 screenshots in memory. All checks passed. Axe reported zero fixture violations in all three engines and Lighthouse returned a measured largest paint. This proves tool operation only. No production readiness, site performance or site accessibility score follows from the fixture.

## Scope and outstanding items

- [AGENTS.md](../AGENTS.md) is new because no repository-root file was present. It records the eleven-level execution order, required visual checks, Laravel safeguards and evidence for completion.
- Installation changes comprise the selected .agents/skills files, AGENTS.md, package.json dependency entries, the local ignored npm lockfile, the smoke test, this report and the inventory. Existing staging was left alone.
- No selected installation failed. Boost MCP remains unsupported. Git Bash and the separate Playwright CLI are optional for the original upstream wrapper and were not relied upon. Browser MCP and the local test runner work on this Windows host.
- Initial npm installs and the two individual user-level skill installs preceded the consolidated review instruction. Subsequent setup inspected downloaded archives, script entry points, dependency declarations and relevant execution paths. This is not a line-by-line audit of transitive dependencies. Review optional scripts before invoking them and recheck packages when npx resolves a new version.
- No website implementation, design changes, database migrations, deployment, API requests to paid endpoints or production actions were part of this setup.

