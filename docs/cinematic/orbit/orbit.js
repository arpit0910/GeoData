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
const lens=all('#lens circle,.glass,.sun');
const screen=one('.observatory svg');
const hero=one('.broadcast');
const pos={x:265,y:244};
function paint(){
 for(const circle of lens){
  circle.setAttribute('cx',pos.x);circle.setAttribute('cy',pos.y);
 }
}
function track(e){
 const matrix=one('.aim').getScreenCTM();
 if(!matrix)return;
 const p=new DOMPoint(e.clientX,e.clientY).matrixTransform(matrix.inverse());
 // Keep the reveal on the receiver, even when the pointer crosses the type.
 p.y=Math.max(114,Math.min(518,p.y));
 const center=180+Math.min(153,(p.y-86)*.47);
 p.x=Math.max(center-98,Math.min(center+95,p.x));
 if(reduced.matches||!window.gsap){Object.assign(pos,{x:p.x,y:p.y});paint();return}
 gsap.to(pos,{x:p.x,y:p.y,duration:.26,overwrite:true,onUpdate:paint});
}
hero.addEventListener('pointermove',track);
hero.addEventListener('pointerdown',track);
addEventListener('resize',()=>{pos.x=265;pos.y=244;paint()});
hero.addEventListener('pointerleave',()=>{if(window.gsap&&!reduced.matches)gsap.to(pos,{x:265,y:244,overwrite:true,onUpdate:paint,duration:.6})});
if(!window.gsap||!window.ScrollTrigger)return;
gsap.registerPlugin(ScrollTrigger);
const mission=one('.mission p');
for(const parent of [mission,mission.querySelector('em')]){
 for(const node of Array.from(parent.childNodes)){
  if(node.nodeType!==3)continue;
  const parts=node.textContent.split(/(\s+)/).map(text=>{
    if(!text.trim())return text;
    const word=document.createElement('span');word.textContent=text;return word
  });
  node.replaceWith(...parts)
 }
}
for(const details of all('.directory details')){
 details.addEventListener('toggle',()=>{
  if(details.open&&!reduced.matches)gsap.fromTo(details.querySelector('.excerpt'),{y:-10,opacity:.25},{y:0,opacity:1,duration:.36,clearProps:'all'});
  ScrollTrigger.refresh();
 });
}
const words=all('.mission p span'),bands=all('.strip>div');
const clamp=n=>Math.max(0,Math.min(n,1));
gsap.matchMedia().add('(prefers-reduced-motion:no-preference)',()=>{
 gsap.from('.identity',{rotateY:120,scale:.6,duration:.9,ease:'power3.out',clearProps:'transform'});
 gsap.from('.observatory',{yPercent:19,opacity:0,ease:'power3.out',duration:1.08,clearProps:'transform,opacity'});
 gsap.from('.orb-nav nav .roll-line span',{yPercent:105,stagger:.011,duration:.6,clearProps:'transform'});
 const marker=one('.orbital-mark');
 // Keep the exact product values readable at every scroll position.
 const tickers=all('.facts b');
 function render(){
  const h=innerHeight,offset=hero.getBoundingClientRect();
  const t=clamp(-offset.top/offset.height);
  screen.style.transform='translateY('+t*25+'%) rotate('+(-t*12)+'deg)';
  if(matchMedia('(pointer:coarse)').matches && t>0){
    pos.y=220+230*t;pos.x=245+130*t;paint();
  }
  const paragraph=mission.getBoundingClientRect();
  const progress=clamp((h*.95-paragraph.top)/(h*.5+paragraph.height*.55));
  words.forEach((w,i)=>w.style.opacity=.19+.81*clamp(progress*(words.length+4)-i));
  const strip=one('.frequency').getBoundingClientRect();
  const step=clamp((h-strip.top)/(h+strip.height));
  one('.ticker>div').style.transform='translateX('+(-step*innerWidth*.8)+'px)';
  bands.forEach((band,i)=>band.style.transform='translateX('+(-(i?1-step:step)*band.offsetWidth/3)+'px)');

  marker.style.transform='rotateY('+(step*720)+'deg) rotateZ('+(-34+step*68)+'deg)';
  const reveal=clamp((h-one('.facts').getBoundingClientRect().top)/(.35*h));
  tickers.forEach((b,i)=>{
    const part=clamp(1.4*reveal-i*.1);
    b.style.transform='translateY('+(1-part)*14+'px)';
    b.style.opacity=.6+part*.4;
  });
 }
 const driver=ScrollTrigger.create({trigger:hero,start:'top top',end:'max',onRefresh:render,onUpdate:render});
 render();
 return ()=>{driver.kill();for(const w of words)w.style.opacity=1;for(const b of tickers)b.removeAttribute('style');screen.style.transform='none'}
});
})();
