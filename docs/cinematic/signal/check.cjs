const {chromium,webkit}=require('@playwright/test');
const assert=require('node:assert/strict');
const base=process.env.SIGNAL_URL||'http://127.0.0.1:8034/';
const dir='storage/framework/cache/setugeo-preview/build/';
require('fs').mkdirSync(dir,{recursive:true});
(async()=>{
for(const engine of process.argv.includes('quick')?[chromium]:[chromium,webkit]){
const b=await engine.launch(engine===chromium?{channel:'chrome'}:{});
try{
 const p=await b.newPage();p.on('pageerror',e=>console.error(e.message));p.on('console',m=>{if(m.type()==='warning')console.log(m.text().slice(0,120))});
 await p.goto(base);await p.evaluate(()=>document.fonts.ready);await p.addStyleTag({content:'html{scroll-behavior:auto!important}'});await p.waitForTimeout(1150);
 for(const width of process.argv.includes('quick')?[1440,390,768,320]:[1440,390,768,320,360,375,414,430,1024,1280,1600,1920]){
  await p.setViewportSize({width,height:width===320?568:width<600?844:width===768?1024:900});
  await p.evaluate(()=>scrollTo(0,0));await p.waitForTimeout(320);
  await p.mouse.move(52,160);await p.waitForTimeout(180);
  const record=engine===chromium&&[1440,390,768,320].includes(width);
  if(record)await p.screenshot({path:dir+'s'+width+'-hero.png'});

  for(const step of [0,.3,.5,.95,.04]){
   await p.evaluate(t=>{const el=document.querySelector('.journey');scrollBy(0,el.getBoundingClientRect().top+t*(el.offsetHeight-el.firstElementChild.offsetHeight))},step);
   await p.waitForTimeout(105);
   const vals=await p.evaluate(()=>[document.documentElement.scrollWidth-innerWidth,Math.round(document.querySelector('.horizon').getBoundingClientRect().top),...Array.from(document.querySelectorAll('.chapters article'),a=>getComputedStyle(a).visibility==='visible'?1:0)]);
   assert.equal(vals[0],0);
   assert.ok(Math.abs(vals[1])<=1,'sticky offset '+vals[1]);
   assert.equal(vals.slice(2).reduce((a,b)=>a+b),1);
   assert.deepEqual(vals.slice(2),step<.26?[1,0,0]:step<.63?[0,1,0]:[0,0,1]);
   if(record&&step!==.04)await p.screenshot({path:dir+'s'+width+'-'+step+'.png'});
  }
  console.log(engine.name(),width,'forward and reverse passed');
 }
}finally{await b.close()}
}
})().catch(e=>{console.error(e);process.exitCode=1});
