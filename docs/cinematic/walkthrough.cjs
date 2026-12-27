const {chromium}=require('@playwright/test');
const fs=require('fs');
const dir='storage/framework/cache/setugeo-preview/orbit-video/',host='http://127.0.0.1:8000/';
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
 if(!mobile){
  await film.mouse.move(1090,550);await film.mouse.move(1200,680,{steps:36});await film.mouse.move(1000,430,{steps:36});
  await film.waitForTimeout(600)
 }
 for(const i of [1,2,3,4,5,6,7]){
   await film.evaluate(async i=>{
     const start=scrollY,end=start+document.querySelectorAll('.broadcast,.mission,.frequency,.facts,.orbit-directory,.studio,.quote-plan,.outro')[i].getBoundingClientRect().top-80,t0=performance.now();
     await new Promise(done=>requestAnimationFrame(function tick(t){
       const k=Math.max(0,Math.min((t-t0)/1550,1));scrollTo(0,start+(end-start)*k*k*(3-2*k));
       if(k<1)requestAnimationFrame(tick);else done()
     }))
   },i);
   await film.waitForTimeout(750);
   if(i===4)await film.click('#location summary');
   if(i===5)await film.selectOption('#sample',{index:2});
   await film.waitForTimeout(750)
 }
 const video=film.video();await film.close();await video.saveAs(dir+(mobile?'mobile':'desktop')+'.webm');
 }finally{await b.close()}
}
})().catch(e=>{console.log(e.message.slice(0,450));process.exitCode=1});
