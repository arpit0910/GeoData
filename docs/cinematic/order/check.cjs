const {chromium,webkit}=require('@playwright/test'),assert=require('assert/strict');
const base='http://127.0.0.1:8032/', out='storage/framework/cache/setugeo-preview/build/';
require('fs').mkdirSync(out,{recursive:true});
(async()=>{
for(const engine of (process.argv.includes('fast')?[chromium]:[chromium,webkit])){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});
try{
const p=await b.newPage();p.setDefaultTimeout(5000);
const shot=async name=>{await p.waitForTimeout(170);if(engine===chromium)await p.screenshot({path:out+'o'+name+'.png'})};
p.on('pageerror',e=>console.log('error',e.message.slice(0,120)));
p.on('response',r=>{if(r.status()>=400)console.log('error',r.status(),r.url().slice(0,120))});
await p.goto(base+'?cut=wide');await p.setViewportSize({width:1440,height:900});await shot('wide');
await p.goto(base);await p.addStyleTag({content:'html{scroll-behavior:auto!important}'});await p.evaluate(()=>document.fonts.ready);
for(const width of process.argv.includes('fast')?[1440,390,768]:[320,360,375,390,414,430,667,768,1024,1280,1440,1600,1920]){
await p.setViewportSize({width,height:({320:568,390:844,667:375,768:1024})[width]||900});
await p.waitForTimeout(240);
const excess=await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth);
if(excess>0)console.log('overflow',width,excess,await p.evaluate(()=>[...document.querySelectorAll('body *')].filter(x=>x.getBoundingClientRect().right>innerWidth+5).map(e=>e.className).slice(-6)));
for(const i of [0,.5,1,1.5,2,2.6,3,4,5,6]){
await p.evaluate(i=>{let s=[...document.querySelectorAll('.lead,.beat,.source,.beyond,#pricing')],a=s[Math.floor(i)];scrollTo(0,scrollY+a.getBoundingClientRect().top+(i%1)*a.offsetHeight)},i);
if(width<=760 && [1,2,3].includes(i))assert.ok(await p.evaluate(i=>{const beat=document.querySelectorAll('.beat')[i-1];return beat.querySelector('.slip').getBoundingClientRect().bottom<=beat.querySelector('small').getBoundingClientRect().top},i),'order slip overlap '+width+' '+i);
if([320,390,768,1440].includes(width)&&engine===chromium)await shot(width+'-'+i);else await p.waitForTimeout(40)
}
console.log(engine.name(),width)
}
await p.setViewportSize({width:390,height:844});
await p.emulateMedia({reducedMotion:'reduce'});
await p.click('[data-key="400001"]');await p.click('[data-key="302001"]');await p.click('[data-key="400001"]');await p.click('[data-key="HDFC0000001"]');assert.match(await p.innerText('#workflow'),/Mumbai/);assert.match(await p.innerText('#response'),/HDFC/);
await p.selectOption('#endpoint','Location');assert.match(await p.innerText('#response'),/Mumbai/);
if(engine===chromium){await p.addScriptTag({path:require.resolve('axe-core/axe.min.js')});console.log(await p.evaluate(async()=> (await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa','wcag22aa']}})).violations.map(r=>[r.id,r.nodes[0].target])))}
await p.reload();await p.keyboard.press('Home');await p.waitForTimeout(300);await p.click('.lead .amber');await p.waitForURL('**/#location');await p.goBack();
const no=await b.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});await no.goto(base);assert.equal(await no.locator('.beat:visible').count(),3);await no.close();
for(const slug of ['pincode-address','banking-currency','stocks-mutual-funds','rc-verification-challan']){
await p.goto(base+'solutions/'+slug);
for(const width of [390,768,1440]){
await p.setViewportSize({width,height:900});await shot(slug.split('-')[0]+width);
assert.ok(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),slug+width)
}
}
}finally{await b.close()}
}
})().catch(e=>{console.log(e.stack.slice(0,430));process.exitCode=1})
