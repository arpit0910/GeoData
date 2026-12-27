const {chromium}=require('@playwright/test');
const fs=require('fs');
const dir='storage/framework/cache/setugeo-preview/signal-video/',host=process.env.SIGNAL_URL||'http://127.0.0.1:8034/';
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
  await film.mouse.move(140,390);await film.mouse.move(1160,610,{steps:36});await film.mouse.move(1000,430,{steps:36});
  await film.waitForTimeout(600)
 }
 for(const i of [0,.5,.95,1.37]){
   await film.evaluate(async i=>{
     const start=scrollY,end=start+document.querySelector('.journey').getBoundingClientRect().top+i*(document.querySelector('.journey').offsetHeight-document.querySelector('.horizon').offsetHeight),t0=performance.now();
     await new Promise(done=>requestAnimationFrame(function tick(t){
       const k=Math.max(0,Math.min((t-t0)/1550,1));scrollTo(0,start+(end-start)*k*k*(3-2*k));
       if(k<1)requestAnimationFrame(tick);else done()
     }))
   },i);
   await film.waitForTimeout(750);


   await film.waitForTimeout(750)
 }
 const video=film.video();await film.close();await video.saveAs(dir+(mobile?'mobile':'desktop')+'.webm');
 }finally{await b.close()}
}
})().catch(e=>{console.log(e.message.slice(0,450));process.exitCode=1});
