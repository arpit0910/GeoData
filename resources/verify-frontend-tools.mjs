// Offline smoke test of the toolchain. No application routes, accounts or external pages.
import { strict as assert } from 'node:assert';
import { execFile } from 'node:child_process';
import { createServer } from 'node:http';
import { once } from 'node:events';
import { createRequire } from 'node:module';
import { promisify } from 'node:util';
import { chromium, firefox, webkit } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

const resolve = createRequire(import.meta.url).resolve;
const html = '<!doctype html><html lang="en"><title>Toolchain check</title>' +
    '<meta name="viewport" content="width=device-width,initial-scale=1">' +
    '<main style="min-height:2600px"><h1>Test page</h1><div id="target">Scroll test</div></main></html>';
const server = createServer((_, res) => {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(html);
});
server.listen(0, '127.0.0.1');
await once(server, 'listening');
const url = 'http://127.0.0.1:' + server.address().port;
try {
    for (const engine of [chromium, firefox, webkit]) {
        const browser = await engine.launch({ headless: true });
        try {
            const context = await browser.newContext();
            const page = await context.newPage();
            await page.goto(url);
            await page.addScriptTag({ path: resolve('gsap/dist/gsap.js') });
            await page.addScriptTag({ path: resolve('gsap/dist/ScrollTrigger.js') });
            await page.evaluate(() => {
                gsap.registerPlugin(ScrollTrigger);
                gsap.to('#target', { x: 100, ease: 'none', scrollTrigger: { start: 0, end: 400, scrub: true } });
            });
            for (const width of [390, 768, 1440]) {
                await page.setViewportSize({ width, height: 840 });
                for (const y of [0, 200, 400]) {
                    await page.evaluate(offset => window.scrollTo(0, offset), y);
                    await page.waitForFunction(expected =>
                        Math.abs(gsap.getProperty('#target', 'x') - expected) < 2, y / 4, { timeout: 5000 });
                    assert.ok((await page.screenshot()).length > 100);
                }
            }
            const { violations } = await new AxeBuilder({ page }).analyze();
            assert.deepEqual(violations.map(v => v.id), []);
            console.log(engine.name(), browser.version(), 'viewport, screenshot, GSAP, ScrollTrigger and axe passed');
        } finally {
            await browser.close();
        }
    }
    const { stdout } = await promisify(execFile)(process.execPath, [
        'node_modules/lighthouse/cli/index.js', url, '--quiet', '--output=json', '--output-path=stdout',
        '--no-enable-error-reporting', '--chrome-flags=--headless=new --disable-gpu --disable-background-networking',
    ], { maxBuffer: 32 * 1024 * 1024, timeout: 90000, windowsHide: true });
    const result = JSON.parse(stdout);
    assert.ok(result.audits['largest-contentful-paint'].numericValue > 0);
    console.log('Lighthouse', result.lighthouseVersion, 'fixture audit passed');
} finally {
    server.close();
}
