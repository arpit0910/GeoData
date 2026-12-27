const {chromium,webkit}=require('@playwright/test'),assert=require('assert/strict');
const base='http://127.0.0.1:8000/';
require('fs').mkdirSync('storage/framework/cache/setugeo-preview/build/',{recursive:true});
(async()=>{
for(const engine of process.argv.includes('quick')?[chromium]:[chromium,webkit]){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});
try{
const errors=[];const p=await b.newPage({viewport:{width:1440,height:900},hasTouch:true});p.setDefaultTimeout(9000);
const shot=async name=>{await p.waitForTimeout(220);if(engine===chromium)await p.screenshot({path:'storage/framework/cache/setugeo-preview/build/w'+name+'.png'})};
p.on('pageerror',e=>errors.push(e.message.slice(0,170)));
p.on('response',r=>{if(r.status()>=400)errors.push([r.status(),r.url().split('?')[0]])});
const go=async path=>{await p.goto(base+path);await p.evaluate(()=>document.fonts.ready);await p.addStyleTag({content:'html{scroll-behavior:auto!important}'})};

await go('');await p.waitForTimeout(1650);
for(const width of process.argv.includes('quick')?[1440,390,768]:[1440,390,320,360,375,414,430,768,1024,1280,1600,1920]){
await p.setViewportSize({width,height:width===320?568:width<600?844:width===768?1024:900});await p.evaluate(()=>scrollTo(0,0));await p.waitForTimeout(320);
let max=await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth);
if([1440,390,768,320].includes(width)&&engine===chromium){
await shot(width+'-0');await p.mouse.move(width*.79,590);await p.waitForTimeout(450);await shot(width+'-lens');
for(const [i,selector] of ['.mission','.frequency','.facts','.orbit-directory','.studio','.quote-plan','.outro'].entries()){
await p.evaluate(s=>document.querySelector(s).scrollIntoView({block:'center'}),selector);
if(i===3)await p.locator('.orbit-directory summary').first().click();
await shot(width+'-'+(i+1));if(i===3)await p.locator('.orbit-directory summary').first().click();
max=Math.max(max,await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth))
}}
assert.ok(max<=0,'overflow '+width+' '+max);console.log(engine.name(),width,max)
}
await p.setViewportSize({width:390,height:844});await p.tap('.orb-nav summary');await p.waitForTimeout(500);await shot('menu');await p.tap('nav a[href$="#solutions"]');await p.waitForTimeout(350);
await p.tap('#banking summary');
await p.tap('#markets summary');
await p.locator('.all-plans>summary').tap();
assert.ok(await p.locator('#plans').isVisible());
await p.locator('.all-plans>summary').tap();await p.keyboard.press('Home');await p.waitForTimeout(300);await p.reload();
await p.emulateMedia({reducedMotion:'reduce'});
await p.keyboard.press('Tab');await p.keyboard.press('Tab');await p.goBack();if(!p.url().startsWith(base)||p.url()!==base)await go('');
const no=await b.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});
await no.goto(base);assert.equal(await no.locator('.orbit-directory summary:visible').count(),4);await no.close();
await p.selectOption('#sample',{index:1});assert.match(await p.innerText('#response'),/Mumbai/);
await p.selectOption('#sample',{index:2});assert.match(await p.innerText('#response'),/SBIN/);
if(engine===chromium){await p.addScriptTag({path:require.resolve('axe-core/axe.min.js')});console.log('axe',JSON.stringify(await p.evaluate(async()=> (await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa','wcag22aa']}})).violations.map(r=>[r.id,r.nodes[0].target]))))}
await go('solutions/pincode-address');
for(const width of [390,768,1440]){await p.setViewportSize({width,height:900});await shot('prod'+width)}
assert.deepEqual(errors,[]);
}finally{await b.close()}
}
})().catch(e=>{console.log(e.stack.slice(0,520));process.exitCode=1})
