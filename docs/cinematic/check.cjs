const {chromium,webkit}=require('@playwright/test'),fs=require('fs'),assert=require('node:assert/strict');
const out='storage/framework/cache/setugeo-preview/frames/',host='http://127.0.0.1:8031/';
fs.mkdirSync(out,{recursive:true});
(async()=>{
for(const engine of process.argv.includes('quick')?[chromium]:[chromium,webkit]){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});
try{
const p=await b.newPage();p.setDefaultTimeout(4000);const errors=[];
p.on('pageerror',e=>errors.push(e.message));p.on('response',r=>{if(r.status()>=400)errors.push(r.status())});
await p.goto(host);await p.evaluate(()=>document.fonts.ready);
const go=async i=>{await p.evaluate(i=>{let s=document.querySelectorAll('section'),n=Math.floor(i);scrollTo(0,s[n].offsetTop+(i-n)*s[n].offsetHeight)},i);await p.waitForTimeout(125)};
for(const w of process.argv.includes('quick')?[1440,390]:[320,360,375,390,414,430,768,1024,1280,1440,1600,1920]){
 await p.setViewportSize({width:w,height:w<=430?844:w===768?1024:900});await p.waitForTimeout(260);
 let overflow=await p.evaluate(()=>document.documentElement.scrollWidth-innerWidth);
 if(overflow>0)errors.push([w,'overflow',overflow]);
 for(const i of [0,.48,1,1.56,2,2.5,3,4,5,6,7]){
 await go(i);
 if(engine===chromium&&[390,1440,768].includes(w))await p.screenshot({path:out+w+'-'+i+'.png'});
 if(Number.isInteger(i)){
 const a=await p.evaluate(()=>Array.from(document.querySelectorAll('footer a')).findIndex(a=>a.hasAttribute('aria-current')));
 if(a!==i)errors.push([w,i,a])
 }
 }
 console.log(engine.name(),w,errors.slice(-2))
}
if(process.argv.includes('quick'))continue;
await go(2);await p.waitForTimeout(650);console.log('before reload',await p.evaluate(()=>scrollY));await p.reload();await p.waitForTimeout(420);
assert.equal(await p.locator('footer [aria-current]').getAttribute('href'),'#banking');
await go(1);await p.click('[data-key="400001"]');assert.match(await p.innerText('#location output'),/Mumbai/);
await p.fill('#location input','999999');await p.press('#location input','Enter');assert.match(await p.innerText('#location output'),/unavailable/);
await go(2);await p.click('[data-key="HDFC0000001"]');assert.match(await p.innerText('#banking output'),/HDFC/);
await go(3);if(await p.locator('#instrument option').count()>2){await p.selectOption('#instrument',{index:2});assert.match(await p.innerText('#quote'),/NAV/)}
await go(5);await p.selectOption('#endpoint','Banking');assert.match(await p.innerText('#response'),/HDFC/);
await go(6);await p.selectOption('#delivery','400001');assert.match(await p.innerText('#destination'),/Mumbai/);
await p.emulateMedia({reducedMotion:'reduce'});await go(0);await p.click('.intro .primary');await p.waitForTimeout(160);
await p.goBack();await p.waitForTimeout(220);await p.keyboard.press('PageDown');await p.waitForTimeout(340);
console.log('keyboard',await p.evaluate(()=>scrollY));
if(engine===chromium){
await p.addScriptTag({path:require.resolve('axe-core/axe.min.js')});
console.log('axe',JSON.stringify(await p.evaluate(async()=> (await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa','wcag22aa']}})).violations.map(r=>[r.id,r.nodes[0].target]))));
}
const no=await b.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});await no.goto(host);
assert.equal(await no.locator('section:visible').count(),8);await no.close();
console.log('errors',errors.slice(0,5));assert.equal(errors.length,0)
}finally{await b.close()}
}
})().catch(e=>{console.log(e.message.slice(0,380));process.exitCode=1})
