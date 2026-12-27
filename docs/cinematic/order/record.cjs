const {chromium}=require('@playwright/test');
const fs=require('fs');
const dir='storage/framework/cache/setugeo-preview/order-video/',host='http://127.0.0.1:8032/';
fs.mkdirSync(dir,{recursive:true});
(async()=>{
for(const mobile of [false,true]){
 const b=await chromium.launch({channel:'chrome'});
 try{
 const size=mobile?{width:390,height:844}:{width:1440,height:900},p=await b.newPage({viewport:size});
 await p.goto(host);await p.addStyleTag({content:'html{scroll-behavior:auto!important}'});await p.waitForTimeout(500);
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
 await film.goto(host);await film.addStyleTag({content:'html{scroll-behavior:auto!important}'});await film.waitForTimeout(1650);
 for(const i of [1,2,3,4,5,6]){
   await film.evaluate(async i=>{
     const start=scrollY,end=start+document.querySelectorAll('.lead,.beat,.source,.beyond,#pricing')[i].getBoundingClientRect().top,t0=performance.now();
     await new Promise(done=>requestAnimationFrame(function tick(t){
       const k=Math.max(0,Math.min((t-t0)/1550,1));scrollTo(0,start+(end-start)*k*k*(3-2*k));
       if(k<1)requestAnimationFrame(tick);else done()
     }))
   },i);
   await film.waitForTimeout(750);
   if(i===1)await film.click('[data-key="400001"]');
   if(i===2)await film.click('[data-key="HDFC0000001"]');
   if(i===5&&await film.locator('#instrument option').count()>1)await film.selectOption('#instrument',{index:1});
   if(i===4)await film.selectOption('#endpoint','Location');
   await film.waitForTimeout(750)
 }
 const video=film.video();await film.close();await video.saveAs(dir+(mobile?'mobile':'desktop')+'.webm');
 }finally{await b.close()}
}
})().catch(e=>{console.log(e.message.slice(0,450));process.exitCode=1});
