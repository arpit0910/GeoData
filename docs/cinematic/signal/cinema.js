(()=>{
const one=s=>document.querySelector(s),all=s=>Array.from(document.querySelectorAll(s));
const reduced=matchMedia('(prefers-reduced-motion:reduce)');
const menu=one('.orb-nav details');
if(!menu)return;
menu.closest('header').addEventListener('focusout',e=>{
 if(e.relatedTarget&&!menu.closest('header').contains(e.relatedTarget))menu.open=false;
});
menu.addEventListener('toggle',()=>{
 if(menu.open&&window.gsap&&!reduced.matches)gsap.fromTo('.orb-nav nav a',{opacity:.1,y:12},{opacity:1,y:0,stagger:.045,duration:.32,clearProps:'all'});
});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&menu.open){menu.open=false;menu.querySelector('summary').focus()}});
document.addEventListener('click',e=>{if(!menu.contains(e.target))menu.open=false});
for(const link of all('[data-roll]')){
 if(link.querySelector('.roll-line'))continue;
 const text=link.textContent.trim();
 link.setAttribute('aria-label',text);
 const line=document.createElement('span');
 line.className='roll-line';line.setAttribute('aria-hidden','true');
 Array.from(text).forEach((c,i)=>{
  const glyph=document.createElement('span');
  glyph.textContent=c;glyph.style.setProperty('--j',i);line.append(glyph);
 });
 link.replaceChildren(line);
}
if(!one('.broadcast'))return;
const samples=JSON.parse(one('#samples').textContent);
function example(){
 const [group,key]=one('#sample').value.split('|');
 const [path,records]=samples[group];
 one('#request').textContent='GET /api/v1/'+path+key;
 one('#response').textContent=JSON.stringify({success:true,data:records[key]},null,2)
}
one('#sample').onchange=example;example();
one('#copy').onclick=async e=>{
 const button=e.currentTarget;
 try{await navigator.clipboard.writeText(one('#response').textContent);button.textContent='Copied'}
 catch{window.getSelection().selectAllChildren(one('#response'));button.textContent='Selected for copying'}
 setTimeout(()=>button.textContent='Copy JSON',1600);
};
const jump=()=>{
 const target=document.getElementById(location.hash.slice(1));
 if(!target)return;
 const details=target.closest('details');
 if(details){details.open=true;requestAnimationFrame(()=>target.scrollIntoView())}
};
addEventListener('hashchange',jump);jump();
const hero=one('.broadcast'),screen=one('.observatory svg');
const journey=one('.journey'),stage=one('.horizon');
const frames=all('.chapters article');
const clamp=n=>Math.max(0,Math.min(n,1));
if(!window.gsap||!window.ScrollTrigger)return;
gsap.registerPlugin(ScrollTrigger);
gsap.matchMedia().add('(hover:hover) and (pointer:fine) and (prefers-reduced-motion:no-preference)',()=>{
 const ring=document.createElement('span');
 ring.className='pointer-ring';ring.hidden=true;ring.setAttribute('aria-hidden','true');
 document.body.append(ring);
 gsap.set(ring,{xPercent:-50,yPercent:-50});
 const x=gsap.quickTo(ring,'x',{duration:.16}),y=gsap.quickTo(ring,'y',{duration:.16});
 const pan=gsap.quickTo('.starlight','x',{duration:.7}),tilt=gsap.quickTo('.starlight','y',{duration:.7});
 const aim=gsap.quickTo(screen,'rotation',{duration:.6});
 function follow(e){
  if(e.pointerType==='touch')return;
  if(ring.hidden)gsap.set(ring,{x:e.clientX,y:e.clientY});
  ring.hidden=false;
  ring.classList.toggle('over',!!e.target.closest('a,summary,input,button,select'));
  x(e.clientX);y(e.clientY);
  if(scrollY<hero.offsetHeight){
   pan((.5-e.clientX/innerWidth)*55);tilt((.5-e.clientY/innerHeight)*45);
   aim((e.clientX/innerWidth-.5)*9);
  }
 }
 const hide=()=>ring.hidden=true;
 document.addEventListener('pointermove',follow);
 document.documentElement.addEventListener('pointerleave',hide);
 window.addEventListener('blur',hide);
 return ()=>{
  document.removeEventListener('pointermove',follow);
  document.documentElement.removeEventListener('pointerleave',hide);
  window.removeEventListener('blur',hide);ring.remove();
 };
});
gsap.matchMedia().add('(prefers-reduced-motion:no-preference) and (min-height:560px)',()=>{
 journey.classList.add('moving');
 const story=gsap.timeline({paused:true,defaults:{ease:'none'}});
 story.fromTo('.daybreak',{y:265,scale:.45,transformOrigin:'center'},{y:-10,scale:1,duration:.82},0)
  .fromTo('.ridge',{y:100},{y:0,duration:.9},0)
  .fromTo('.pink-city',{y:312},{y:0,duration:.62},.08)
  .fromTo('.flight',{strokeDasharray:1,strokeDashoffset:1},{strokeDashoffset:0,duration:.41},.19)
  .fromTo('.arrival',{scale:0,transformOrigin:'50% 100%'},{scale:1,ease:'back.out(2)',duration:.13},.60)
  .fromTo('.meter',{scaleX:0},{scaleX:1,duration:1},0);
 const draw=()=>{
  const rect=journey.getBoundingClientRect();
  const progress=clamp(-rect.top/Math.max(1,rect.height-stage.offsetHeight));
  story.progress(progress);
  const index=progress<.26?0:progress<.63?1:2;
  frames.forEach((frame,i)=>{
   frame.classList.toggle('current',i===index);
   if(i!==index)return;
   const start=[0,.26,.63][i],end=[.26,.63,1][i];
   const enter=i===0?0:1-clamp((progress-start)/.1);
   const leave=i===2?0:1-clamp((end-progress)/.1);
   frame.style.transform='translateY('+((enter-leave)*30)+'px)';
   frame.style.opacity=1-(enter+leave)*.24;
  });
 };
 ScrollTrigger.create({trigger:journey,start:'top top',end:'bottom bottom',onUpdate:draw,onRefresh:draw});
 draw();
 return ()=>{
  journey.classList.remove('moving');
  frames.forEach(frame=>{frame.classList.remove('current');frame.removeAttribute('style')});
 };
});
for(const details of all('.orbit-directory details')){
 details.addEventListener('toggle',()=>{
  if(details.open&&!reduced.matches)gsap.fromTo(details.querySelector('.excerpt'),{y:-10,opacity:.25},{y:0,opacity:1,duration:.36,clearProps:'all'});
  ScrollTrigger.refresh();
 });
}
const bands=all('.strip>div');
const ticker=one('.ticker>div'),frequency=one('.frequency'),facts=one('.facts');
if(!ticker||!frequency||!facts)return;
gsap.matchMedia().add('(prefers-reduced-motion:no-preference)',()=>{
 gsap.from('.observatory',{yPercent:19,opacity:0,ease:'power3.out',duration:1.08,clearProps:'transform,opacity'});
 gsap.from('.orb-nav nav .roll-line span',{yPercent:105,stagger:.011,duration:.6,clearProps:'transform'});
 const marker=one('.orbital-mark');
 // Keep the exact product values readable at every scroll position.
 const tickers=all('.facts b');
 function render(){
  const h=innerHeight,offset=hero.getBoundingClientRect();
  const t=clamp(-offset.top/offset.height);
  hero.querySelector('h1').style.transform='translateX('+(-t*46)+'%)';
  one('.observatory').style.marginBottom=(-t*hero.offsetHeight*.29)+'px';
  one('.skyline').style.transform='rotate('+(t*90)+'deg) scale('+(1+t*.65)+')';
  const intro=clamp(1-journey.getBoundingClientRect().top/h);
  all('.digits span').forEach((digit,i)=>{
   const amount=clamp((intro-.1-i*.066)*2);
   digit.style.transform='translateY('+((1-amount)*55)+'px)';
   digit.style.opacity=.4+.6*amount;
  });
  const strip=frequency.getBoundingClientRect();
  const step=clamp((h-strip.top)/(h+strip.height));
  ticker.style.transform='translateX('+(-step*innerWidth*.8)+'px)';
  bands.forEach((band,i)=>band.style.transform='translateX('+(-(i?1-step:step)*band.offsetWidth/3)+'px)');

  marker.style.transform='rotateY('+(step*720)+'deg) rotateZ('+(-34+step*68)+'deg)';
  const reveal=clamp((h-facts.getBoundingClientRect().top)/(.35*h));
  tickers.forEach((b,i)=>{
    const part=clamp(1.4*reveal-i*.1);
    b.style.transform='translateY('+(1-part)*14+'px)';
    b.style.opacity=.6+part*.4;
  });
 }
 const driver=ScrollTrigger.create({trigger:hero,start:'top top',end:'max',onRefresh:render,onUpdate:render});
 render();
 return ()=>{driver.kill();all('.digits span').forEach(el=>el.removeAttribute('style'));hero.querySelector('h1').style.transform='';one('.observatory').style.marginBottom='';one('.skyline').style.transform='';for(const b of tickers)b.removeAttribute('style');screen.style.transform='none'}
});
})();
const satellite=document.querySelector('.orbital-mark');
if(satellite && window.gsap && window.ScrollTrigger){
 gsap.to(satellite,{rotation:360,duration:14,ease:'none',repeat:-1,transformOrigin:'50% 50%'});
 gsap.to(satellite,{y:-9,duration:1.8,ease:'sine.inOut',repeat:-1,yoyo:true});
}