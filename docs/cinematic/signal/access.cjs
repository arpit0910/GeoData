const {chromium}=require('@playwright/test'),assert=require('node:assert/strict');
const base=process.env.SIGNAL_URL||'http://127.0.0.1:8034/';
(async()=>{
 const b=await chromium.launch({channel:'chrome'});
 try{
 for(const mode of ['mouse','reduce','no-js']){
  const p=await b.newPage({viewport:mode==='mouse'?{width:1440,height:900}:{width:390,height:844},javaScriptEnabled:mode!=='no-js',reducedMotion:mode==='reduce'?'reduce':'no-preference'});
  await p.goto(base);await p.evaluate(()=>document.fonts.ready);
  if(mode==='mouse'){
   for(const [x,y] of [[70,112],[1300,520],[150,617]]){
    await p.mouse.move(x,y);await p.waitForTimeout(360);
    const rect=await p.locator('.pointer-ring').boundingBox();
    assert.ok(rect&&Math.abs(rect.x+rect.width/2-x)<2&&Math.abs(rect.y+rect.height/2-y)<2);
   }
   await p.locator('.down').focus();await p.keyboard.press('Enter');await p.waitForTimeout(950);
   await p.keyboard.press('PageDown');await p.waitForTimeout(600);
   assert.equal(await p.locator('.chapters article:nth-child(2)').isVisible(),true);
   await p.keyboard.press('PageDown');await p.waitForTimeout(600);
   assert.equal(await p.locator('.chapters a').isVisible(),true);
   await p.reload();await p.waitForTimeout(700);
   assert.equal(await p.locator('.chapters .current').count(),1);
   await p.emulateMedia({reducedMotion:'reduce'});await p.waitForTimeout(300);
  }
  assert.equal(await p.locator('.chapters article:visible').count(),3);
  assert.equal(await p.locator('.pointer-ring').count(),0);
  await p.locator('.chapters a').scrollIntoViewIfNeeded();
  await p.screenshot({path:'storage/framework/cache/setugeo-preview/build/s-'+mode+'.png'});
  console.log(mode,'passed');await p.close();
 }
 }finally{await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1})
