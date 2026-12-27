const {chromium,webkit,devices}=require('@playwright/test');
const fs=require('fs'),assert=require('node:assert/strict');
const dir='storage/framework/cache/setugeo-preview/frames/',host='http://127.0.0.1:8031/';
fs.mkdirSync(dir,{recursive:true});
(async()=>{
for(const type of [chromium,webkit]){
 const b=await type.launch(type===chromium?{channel:'chrome'}:{});
 try{
 const mobile=await b.newPage({...devices['iPhone 13'],defaultBrowserType:undefined});
 await mobile.goto(host);await mobile.tap('header summary');await mobile.tap('header details a[href="#banking"]');
 await mobile.tap('[data-key="HDFC0000001"]');assert.match(await mobile.innerText('#banking output'),/Mumbai/);
 await mobile.tap('header summary');await mobile.tap('header details a[href="#location"]');
 await mobile.tap('[data-key="400001"]');assert.match(await mobile.innerText('#location output'),/Mumbai/);
 console.log(type.name(),'touch passed');
 await mobile.close();
 if(type===webkit)continue;
 const size={width:1440,height:900},p=await b.newPage({viewport:size});
 await p.goto(host);await p.waitForTimeout(500);
 console.log('frame timing',await p.evaluate(async()=>{
   const gaps=[];let last=performance.now();
   for(let i=0;i<=90;i++){
     scrollTo(0,innerHeight*i/30);await new Promise(requestAnimationFrame);
     const t=performance.now();gaps.push(t-last);last=t;
   }
   gaps.sort((a,b)=>a-b);return [gaps[45],gaps[86],gaps.at(-1)]
 }));
 await p.close();
 const film=await b.newPage({viewport:size,recordVideo:{dir,size}});
 await film.goto(host);await film.waitForTimeout(1650);
 for(const i of [1,2,3,4,5,6,7]){
   await film.evaluate(async i=>{
     const start=scrollY,end=document.querySelectorAll('section')[i].offsetTop,t0=performance.now();
     await new Promise(done=>requestAnimationFrame(function tick(t){
       const k=Math.max(0,Math.min((t-t0)/1550,1));scrollTo(0,start+(end-start)*k*k*(3-2*k));
       if(k<1)requestAnimationFrame(tick);else done()
     }))
   },i);
   await film.waitForTimeout(750);
   if(i===1)await film.click('[data-key="400001"]');
   if(i===2)await film.click('[data-key="HDFC0000001"]');
   if(i===3&&await film.locator('#instrument option').count()>1)await film.selectOption('#instrument',{index:1});
   if(i===6)await film.selectOption('#delivery','400001');
   await film.waitForTimeout(750)
 }
 const video=film.video();await film.close();await video.saveAs(dir+'walkthrough.webm');
 }finally{await b.close()}
}
})().catch(e=>{console.log(e.message.slice(0,450));process.exitCode=1});
