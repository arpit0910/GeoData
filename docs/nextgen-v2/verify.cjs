const {chromium,webkit}=require('@playwright/test'),fs=require('fs'),assert=require('node:assert/strict');
const origin='http://127.0.0.1:8000/',out='storage/framework/cache/setugeo-preview/production/';
fs.mkdirSync(out,{recursive:true});
(async()=>{
for (const engine of [chromium,webkit]){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});try{
const p=await b.newPage({reducedMotion:engine===chromium?'no-preference':'reduce'});p.setDefaultTimeout(3400);
const errors=[];p.on('pageerror',e=>errors.push(e.message));p.on('response',r=>{if(r.status()>=400)errors.push(r.status()+r.url())});
const shot=async (name,fullPage=false)=>{await p.waitForTimeout(270);await p.screenshot({path:out+name+'.png',fullPage})};
for(const page of engine===chromium?['location','index']:['index']){
await p.goto(origin+(page==='location'?'solutions/pincode-address':''));await p.evaluate(()=>document.fonts.ready);
for(const w of [320,375,390,768,941,1024,1141,1280,1440,1920]){
await p.evaluate(()=>document.activeElement?.blur());await p.setViewportSize({width:w,height:w<600?844:960});await p.evaluate(()=>scrollTo(0,0));await p.waitForTimeout(130);
const result=await p.evaluate(()=>[document.documentElement.scrollWidth-innerWidth,document.querySelector('header').offsetHeight]);
if(result[0]>0||result[1]>88)throw Error(page+' '+w+': '+result);
if([390,768,1440].includes(w)&&engine===chromium){
await shot(page+'-hero-'+w);await shot(page+'-full-'+w,true);
}
if(w===390&&page==='index'){
for(const n of [1,2,3,0]){await p.click('[data-tab="'+n+'"]');if(engine===chromium)await shot('mobile-tab-'+n)}
await p.click('.mobile summary');await p.click('.products summary');await p.waitForSelector('.products section a:visible');if(engine===chromium)await shot('mobile-menu');await p.keyboard.press('Escape');
}
}
if(page==='location'){
  await p.selectOption('.explorer select','400001');assert.match(await p.innerText('[data-address]'),/Mumbai/);
}
if(page!=='index')continue;
await p.setViewportSize({width:1440,height:960});
await p.evaluate(()=>scrollTo(0,0));await p.click('.products summary');if(engine===chromium)await shot('desktop-menu');await p.keyboard.press('Escape');
for(const n of [1,2,3,0]){
 await p.click('[data-tab="'+n+'"]');const choices=await p.locator('.explorer select option').count();
 if(!choices && n>=2){
   assert.match(await p.innerText('.explorer pre'),/No dated records/);
   continue;
 }
 await p.selectOption('.explorer select',{index:Math.min(1,choices-1)});
 const json=JSON.parse(await p.innerText('.explorer pre'));assert.ok(json.success);
 if(engine===chromium)await shot('tab-'+n)
}
for(const i of [0,1,2,3,2,1,0]){
await p.locator('#step-'+i).evaluate(el=>el.scrollIntoView({block:'center',behavior:'instant'}));await p.waitForTimeout(130);
const data=await p.evaluate(i=>{const box=document.querySelector('#step-'+i+' .scene').getBoundingClientRect();return [document.querySelector('.track [aria-current]')?.hash,box.top,box.bottom]},i);
if(data[0]!=='#step-'+i||data[1]<120||data[2]>960)throw Error('chapter '+i+': '+data);
if(engine===chromium)await shot('chapter-'+i);
}
await p.click('[data-post="400001"]');assert.match(await p.innerText('#city'),/Mumbai/);
for(const name of ['playground','plans','footer']){
 await p.locator(name==='footer'?'footer':'#'+name).evaluate(el=>el.scrollIntoView({block:'center'}));
 if(engine===chromium)await shot(name);
}
await p.selectOption('[data-endpoint]','Banking');
for(const name of ['Node.js','PHP','JavaScript','Python','cURL']){
await p.click('[data-lang="'+name+'"]');assert.match(await p.innerText('.desk pre'),/bank\/ifsc/)}
await p.click('[data-run]');await p.waitForTimeout(310);assert.match(await p.innerText('[data-status]'),/200/);
if(engine===chromium){
const no=await b.newPage({javaScriptEnabled:false,viewport:{width:390,height:844}});
await no.goto(origin);assert.equal(await no.locator('.chapter:visible').count(),4);await no.close();
await p.addScriptTag({path:require.resolve('axe-core/axe.min.js')});console.log('axe',JSON.stringify(await p.evaluate(async()=> (await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']}})).violations.map(v=>[v.id,v.nodes.slice(0,2).map(n=>n.target)]))));
}
}
console.log(engine.name(),errors);assert.equal(errors.length,0)
}finally{await b.close()}}
})().catch(e=>{console.log(e.message.slice(0,460));process.exitCode=1})
