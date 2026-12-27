(()=>{
const $=selector=>document.querySelector(selector);
const all=selector=>Array.from(document.querySelectorAll(selector));
const samples=JSON.parse($('#samples').textContent);
const keys={Location:'302001',Banking:'SBIN0000691'};
const motion=matchMedia('(prefers-reduced-motion: reduce)');
function fill(selector,text){
 for(const element of all(selector))element.textContent=text;
}
function showCode(){
 const type=$('#endpoint').value,key=keys[type];
 const [path,records]=samples[type];
 $('#request').textContent='GET /api/v1/'+path+key;
 $('#response').textContent=JSON.stringify({success:true,data:records[key]},null,2);
}
function update(section,choice){
 const type=section.dataset.set;
 const key=keys[type]=choice.dataset.key;
 const record=samples[type][1][key];
 for(const option of section.querySelectorAll('button'))option.setAttribute('aria-pressed',option===choice);
 const location=type==='Location';
 if(location){
   fill('[data-city]',record.city);
   fill('[data-pin]',key);
   fill('[data-region]',record.state);
 }else{
   fill('[data-bank]',record.bank_name);
   fill('[data-ifsc]',key);
   fill('[data-branch]',record.branch||[record.city,record.state].filter(Boolean).join(', '));
 }
 section.querySelector('output').textContent=location?record.city+' · '+record.state:record.bank_name+' · '+(record.branch||record.city);
 if(!motion.matches && window.gsap){
  gsap.fromTo([$(location?'.address':'.beneficiary'),section.querySelector('output')],{opacity:.5,y:5},{opacity:1,y:0,duration:.28,overwrite:true});
 }
 $('#endpoint').value=type;
 showCode();
}
for(const button of all('[data-key]'))button.onclick=()=>update(button.closest('[data-set]'),button);
$('#endpoint').onchange=showCode;
showCode();
$('#copy').onclick=async e=>{
 const b=e.currentTarget;
 try{await navigator.clipboard.writeText($('#response').textContent);b.textContent='Copied'}
 catch{const r=new Range();r.selectNodeContents($('#response'));getSelection().removeAllRanges();getSelection().addRange(r);b.textContent='Selected · copy manually'}
 setTimeout(()=>b.textContent='Copy sample JSON',1800);
};
function market(){
 const [type,key]=$('#instrument').value.split('|');
 if(!key){$('#instrument').disabled=true;return}
 const record=samples[type][1][key][0];
 $('#quote').textContent=type==='Stocks'?record.close+' points · '+record.updated_at:'NAV ₹'+record.nav+' · '+record.nav_date;
}
$('#instrument').onchange=market;
market();

// Scroll position is the only source of scene progress. Sample choices never reset on reverse.
const scenes=all('.lead,.beat');
const photos=all('.scene-photo');
const packageArt=$('.package'),sky=$('.sky'),path=$('.sky path'),signal=$('#signal');
const length=path.getTotalLength();
const clamp=x=>Math.min(1,Math.max(x,0));
const ease=x=>clamp(x)**2*(3-2*clamp(x));
// Narrow layouts reserve a separate, non-overlapping label slot in each scene.
for(const beat of all('.beat')){
 const slot=$('.carrier').cloneNode(true);
 slot.className='slip';
 beat.prepend(slot);
}
let stops=[],frame=0,driver;
function measure(){
 stops=scenes.map(section=>section.getBoundingClientRect().top+scrollY);
}
function render(){
 frame=0;
 const y=scrollY;
 const cuts=stops.slice(1).map((top,i)=>{
   const progress=(y-stops[i])/(top-stops[i]);
   return motion.matches ? Number(progress>.48) : ease((progress-.2)/.61);
 });
 const [address,bank,ship]=cuts;
 const still=motion.matches;
 const hero=$('.lead').offsetHeight;
 const short=matchMedia('(max-width:760px),(max-height:550px)').matches;
 const point=path.getPointAtLength(length*(clamp(y/hero)*.89));
 $('#radar').setAttribute('cx',point.x);
 $('#radar').setAttribute('cy',point.y);
 signal.setAttribute('cx',point.x);
 signal.setAttribute('cy',point.y);
 sky.style.opacity=(1-ease((address-.72)/.28))*($('.wide') ? .63 : 1);
 sky.style.scale=still?1:1+address*1.32;
 photos.forEach((photo,i)=>{
   const visible=cuts[i]>0 && cuts[i+1]!==1;
   photo.style.opacity=visible?1:0;
   // The city opens from the globe. The next cut follows the receipt's lower edge.
   photo.style.clipPath=cuts[i]===1?'none':i===0
     ? 'circle('+cuts[i]*125+'% at '+(short?'50% 65%':'73% 46%')+')'
     : 'inset('+(100-100*cuts[i])+'% 0 0)';
   photo.style.scale=still?1:1.17-.17*cuts[i]+(cuts[i+1]||0)*.1;
 });
 $('.carrier .pending').style.opacity=1-ease(bank*5);
 if(short){
    packageArt.style.transform='none';
 }else{
   packageArt.style.transform=still?'none':'rotateX('+(ship*15)+'deg) rotateZ('+(-5+bank*9-ship*11)+'deg) scale('+(1-ship*.23)+')';
 }
 $('.carrier .carton').style.opacity=ship;
 $('.carrier .beneficiary').style.clipPath='inset(0 0 '+(100-ease((bank-.2)/.8)*100)+'% 0)';
}
function schedule(){if(!frame)frame=requestAnimationFrame(render)}
function start(){
 driver?.kill();
 removeEventListener('scroll',schedule);
 measure();render();
 if(!window.gsap||!window.ScrollTrigger||motion.matches){
   addEventListener('scroll',schedule,{passive:true});
   return;
 }
 gsap.registerPlugin(ScrollTrigger);
 driver=ScrollTrigger.create({trigger:'.reel',start:'top top',end:'bottom top',onRefresh:()=>{measure();schedule()},onUpdate:schedule});
}
motion.addEventListener('change',start);
addEventListener('pageshow',()=>{measure();schedule()});
new ResizeObserver(()=>{measure();schedule()}).observe($('.reel'));
start();
})();
