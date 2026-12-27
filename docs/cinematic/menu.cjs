require('fs').mkdirSync('storage/framework/cache/setugeo-preview/build/',{recursive:true});
const {chromium,webkit}=require('@playwright/test'),assert=require('assert/strict');
(async()=>{
for(const engine of [chromium,webkit]){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});
try{
const p=await b.newPage({reducedMotion:'reduce',hasTouch:true});p.setDefaultTimeout(9000);
const shot=async name=>{await p.waitForTimeout(350);if(engine===chromium)await p.screenshot({path:'storage/framework/cache/setugeo-preview/build/'+name+'.png'})};
p.on('pageerror',e=>console.log(e.message.slice(0,150)));
await p.goto('http://127.0.0.1:8000/');
await p.fill('.handoff input','23456');
await p.tap('.handoff button');
await p.waitForURL('**/pricing?**');
assert.equal(await p.inputValue('#estimate-form [name=volume]'),'23456');
assert.equal(await p.locator('#estimate-form input:checked').count(),2);
await p.goto('http://127.0.0.1:8000/');
for(const width of [1440,1141,768,390,320]){
await p.setViewportSize({width,height:900});
if(width<=760)await p.tap('.orb-nav summary');
await p.locator('#site-menu').waitFor({state:'visible'});
await shot('amber-menu-'+width);
assert.equal(await p.locator('#site-menu a:visible').count(),7);
const box=await p.locator('#site-menu').boundingBox();assert.ok(box.x>=0&&box.x+box.width<=width+1);
if(width<=760){await p.keyboard.press('Escape');await p.locator('#site-menu').waitFor({state:'hidden'})}
}
await p.setViewportSize({width:390,height:844});await p.tap('.orb-nav summary');await p.tap('#site-menu a[href$="#playground"]');
await p.locator('#matches').filter({hasText:/matching/}).waitFor();
await p.fill('#catalogue-search','IFSC');await p.locator('.operation summary').filter({hasText:'IFSC lookup'}).tap();await shot('search');
await p.tap('[data-demo="banking-currency"]');await p.waitForTimeout(300);assert.match(await p.innerText('.lab-result'),/SBIN/);await shot('lab');
await p.selectOption('#workflow-type',{index:4});await shot('finder');
await p.tap('#recommendation article:visible a[href*="pricing"]');
await p.waitForURL('**/pricing?**');await p.waitForTimeout(250);await shot('estimate');
assert.equal(await p.locator('#estimate-form input:checked').count(),2);
assert.ok(await p.locator('.estimate-match').count());
await p.fill('#estimate-form input[name=volume]','123456');await p.selectOption('#estimate-form select','yearly');
await p.tap('#estimate-sales');await p.waitForURL('**/contact?**');
assert.equal(await p.inputValue('[name=monthly_calls]'),'148148');assert.equal(await p.locator('[data-enterprise] input:checked').count(),2);
await p.locator('[data-enterprise]').scrollIntoViewIfNeeded();await shot('sales');
console.log(engine.name(),'menus + catalogue + sales passed')
}finally{await b.close()}
}
})().catch(e=>{console.log(e.stack.slice(0,510));process.exitCode=1})
