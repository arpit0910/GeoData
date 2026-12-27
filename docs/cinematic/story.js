(() => {
const $=s=>document.querySelector(s), all=s=>Array.from(document.querySelectorAll(s));
const samples=JSON.parse($('#samples').textContent);
const el=(tag,text)=>Object.assign(document.createElement(tag),{textContent:text});
let pin='302001',branch='SBIN0000691',quote;
const nav=$('header details');
addEventListener('click',e=>{if(!e.target.closest('header summary'))nav.open=false});
addEventListener('keydown',e=>{if(e.key==='Escape'&&nav.open){nav.open=false;nav.querySelector('summary').focus()}});
function showExample(){
 const type=$('#endpoint').value,key=type==='Location'?pin:branch;
 $('#request').textContent='GET /api/v1/'+samples[type][0]+key;
 $('#response').textContent=JSON.stringify({success:true,data:samples[type][1][key]},null,2);
}
$('#endpoint').onchange=showExample;
showExample();
$('#copy').onclick=async e=>{
 const b=e.currentTarget;
 try{await navigator.clipboard.writeText($('#response').textContent);b.textContent='Copied'}
 catch{const r=new Range();r.selectNodeContents($('#response'));getSelection().removeAllRanges();getSelection().addRange(r);b.textContent='Selected · copy manually'}
 setTimeout(()=>b.textContent='Copy sample JSON',1800)
};
for(const section of all('.lookup')){
 const [path,records]=samples[section.dataset.set],input=section.querySelector('input'),output=section.querySelector('output');
 function lookup(){
  const key=input.value.trim().toUpperCase();
  const valid=Object.hasOwn(records,key);
  section.querySelector('code span').textContent=path+(valid?key:'');
  output.replaceChildren();
  if(!valid){output.textContent='Sample unavailable. Choose one of the examples above.';return}
  if(path==='pincode/')pin=key;else branch=key;
  for(const [field,value] of Object.entries(records[key])){
    const line=el('div','');line.append(el('span',field.replaceAll('_',' ')),String(value));output.append(line);
  }
  showExample();schedule();
 }
 section.querySelector('form').onsubmit=e=>{e.preventDefault();lookup()};
 for(const btn of section.querySelectorAll('[data-key]'))btn.onclick=()=>{input.value=btn.dataset.key;lookup()};
}
$('#delivery').onchange=e=>{
 const row=samples.Location[1][e.target.value];$('#destination').textContent=row.city+', '+row.state;
};
function market(){
 const [type,key]=$('#instrument').value.split('|');
 if(!key)return;
 quote=samples[type][1][key][0];
 const box=$('#quote'),index=type==='Stocks';
 box.replaceChildren(el('small',index?quote.name:'Mutual fund · NAV'),el('b',index?quote.close:'₹'+quote.nav));
 if(index && +quote.high>+quote.low && quote.open!=null){
  const pos=v=>Math.max(0,Math.min(100,100*(v-quote.low)/(quote.high-quote.low)));
  const a=pos(quote.open),b=pos(quote.close),fig=el('figure',''),bar=el('div',''),caption=el('figcaption','Low '+quote.low);
  bar.className='meter';bar.style.cssText='--low:'+Math.min(a,b)+'%;--width:'+Math.abs(a-b)+'%;--close:'+b+'%';
  bar.append(el('i',''));caption.append(el('span','High '+quote.high));fig.append(caption,bar);box.append(fig,el('p','Open '+quote.open+' → Close '+quote.close));
 }else if(!index)box.append(el('p',quote.scheme_name));
 box.append(el('p','As of '+(quote.updated_at||quote.nav_date)+' · Stored sample'));
}
market();$('#instrument').onchange=()=>{market();schedule()};

// All geometry shares a world coordinate system and one scroll position.
const canvas=$('canvas'),ctx=canvas.getContext('2d'),sections=all('main>section'),links=all('footer a');
const state={position:0},motion=matchMedia('(prefers-reduced-motion: reduce)');
const gold='#ffae21',mix=(a,b,k)=>a+(b-a)*k,clamp=x=>Math.max(0,Math.min(1,x));
const smooth=x=>clamp(x)**2*(3-2*clamp(x));
let W,H,phone,bounds=[],frame=0,pointer=0,active=-1,timeline;
function schedule(){if(!frame)frame=requestAnimationFrame(draw)}
function resize(){
 const d=Math.min(devicePixelRatio,1.6);
 W=canvas.clientWidth;H=canvas.clientHeight;phone=W<=760;
 canvas.width=Math.round(W*d);canvas.height=Math.round(H*d);
 ctx.setTransform(d,0,0,d,0,0);
 bounds=sections.map(s=>s.offsetTop);
 schedule();
}
function stroke(points,color,width=1){
 ctx.beginPath();for(const p of points)ctx.lineTo(p[0],p[1]);ctx.strokeStyle=color;ctx.lineWidth=width;ctx.stroke()
}
function dot(x,y,r,color){ctx.beginPath();ctx.arc(x,y,r,0,Math.PI*2);ctx.fillStyle=color;ctx.fill()}
function ring(x,y,r,color){
 ctx.beginPath();ctx.arc(x,y,r,0,Math.PI*2);ctx.strokeStyle=color;ctx.lineWidth=1;ctx.stroke()
}
function curve(x,y,ex,ey,height,alpha){
 ctx.beginPath();ctx.moveTo(x,y);ctx.quadraticCurveTo((x+ex)/2,(y+ey)/2-height,ex,ey);
 ctx.strokeStyle='rgba(255,178,59,'+alpha+')';ctx.lineWidth=1.25;ctx.stroke();
}
// Project rows of surveyed-looking points as a schematic, never a boundary map.
function terrain(t,z){
 const cols=phone?84:Math.min(220,Math.ceil(W/7)),rows=phone?43:58;
 const sin=Math.sin,cos=Math.cos;
 const rise=phone?.48:.49;
 const palette=['#302419','#48331d','#68451e','#936023','#cc8125','#ffaa23','#ffd292'];
 for(let r=0;r<rows;r++){
  const v=r/rows;
  for(let i=0;i<cols;i++){
   const u=i/cols,x=(u-.5)*(1+v*.36)+.5;
   const noise=.043*sin(14*x+v*4)+.033*cos(26*x-v*6)+.02*sin(40*x+v*9)+.012*cos(81*x-v*3);
   const depth=.22+.25*v-Math.abs(.5-x)*.3;
   const Y=rise+depth+noise+pointer*(x-.5)*.018;
   const X=(x-.5)*(1+t*2)+.5;
   if(X<0||X>1)continue;
   const y=(Y-.77)*(1+t*2)+.77-z;
   if(y>1||y<0)continue;
   const light=Math.floor(Math.min(6,Math.max(0,2.3+1.9*cos(14*x+v*4)+1.4*sin(26*x-v*6)+cos(v*12)+v)));
   const size=(phone?.85:1.1)+v*1.1;
   ctx.fillStyle=palette[light];ctx.fillRect(W*X,H*y,size,size);
  }
 }
}
function blocks(x,y,power){
 const scale=Math.min(W/950,H/700)*(phone?1.45:1);
 ctx.save();ctx.translate(x,y);ctx.scale(scale,scale);
 const grid=(a,b,h=0)=>[(a-b)*38,(a+b)*18-h];
 for(let s=-12;s<12;s++)for(let a=-10;a<=10;a++){
  const b=s-a;if(Math.abs(b)>9||Math.abs(a-b)>15)continue;
  const [px,py]=grid(a,b);
  const h=(a===0&&b===0?0:5+Math.pow(Math.cos(a*6.89+b*1.2),8)*72)*power;
  const face=(points,color)=>{ctx.beginPath();for(const [dx,dy] of points)ctx.lineTo(px+dx,py+dy);ctx.closePath();ctx.fillStyle=color;ctx.fill();ctx.strokeStyle='#625037';ctx.lineWidth=.7;ctx.stroke()};
  face([[-31,0],[0,15],[0,15-h],[-31,-h]],'#181614');
  face([[31,0],[0,15],[0,15-h],[31,-h]],'#25211a');
  face([[-31,-h],[0,-h-15],[31,-h],[0,15-h]],'#302c24');
  for(let j=7;j<h-2;j+=7)stroke([[px+3,py+13-j],[px+26,py+2-j]],j%5?'#564529':gold,1.2);
 }
 stroke([[-360,170],[0,0],[315,150]],gold,3);
 ctx.restore();
}
function draw(){
 frame=0;
 const raw=Math.max(0,Math.min(7,state.position)),n=Math.min(6,Math.floor(raw)),k=smooth((raw-n-.10)/.80),p=n+k;
 const current=Math.round(raw);
 if(current!==active){
  active=current;links.forEach((a,i)=>i===current?a.setAttribute('aria-current','step'):a.removeAttribute('aria-current'));
 }
 ctx.clearRect(0,0,W,H);
 const weight=i=>Math.max(0,1-Math.abs(p-i));
 const intro=weight(0),location=weight(1),bank=weight(2),market=weight(3),car=weight(4);
 const anchors=all('.nodes a').map(a=>{const r=a.getBoundingClientRect();return [r.left+r.width/2,r.bottom]});
 const center=phone?.5:pin==='302001'?.55:.49;
 const X=[anchors[0][0],center*W,.51*W,.54*W,.72*W,.54*W,.5*W,.54*W];
 const Y=[anchors[0][1],H*(phone?.58:.48),H*(phone?.565:.83),H*(phone?.58:.81),H*.58,H*.47,H*.52,H*.5];
 if(quote?.close && +quote.high>+quote.low)X[3]=W*(.1+.8*(quote.close-quote.low)/(quote.high-quote.low));
 // Follow the shared field through the gap between the two records.
 const lift=(phone?.08:.29)*H*(n===2?Math.sin(k*Math.PI):0);
 const x=mix(X[n],X[n+1],k),y=mix(Y[n],Y[n+1],k)-lift;
 if(intro){
  ctx.globalAlpha=intro;terrain(k,Math.min(.22,scrollY/H*.32));
  const [a,b,c]=anchors;
  for(const [from,to,arc] of [[a,b,.18],[b,c,.24],[a,c,.125]]){
   curve(...from,...to,H*arc,.86);
   for(let i=0;i<5;i++)curve(...from,...to,H*arc+i*7,.14);
  }
  for(const point of anchors){
   for(let i=0;i<7;i++){
    const end=(i/6)*W;
    curve(...point,end,H*(.87+.08*Math.cos(i*24)),H*.12,.21);
   }
  }
 }
 if(location){
  ctx.globalAlpha=location*(phone?.38:.65);blocks(x,y,location);
 }
 if(bank){
  ctx.globalAlpha=Math.sqrt(bank);
  const digits=branch.split('');
  const collapse=smooth(p-2);
  const base=H*(phone?.61:.83)-lift;
  for(let i=0;i<11;i++){
   const bx=W*(phone?.11+i*.076:.15+i*.068);
   const height=(1-collapse)*H*(phone?.055+.009*(digits[i].charCodeAt(0)%9):.08+.019*(digits[i].charCodeAt(0)%9))*bank;
   const width=.045*W;
   for(let j=0;j<9;j++)stroke([[bx+j*width/9,base],[bx+j*width/9,base-height]],j%3?'#423725':'#977338',1);
   stroke([[bx,base-height],[bx+width,base-height]],gold,2);
   ctx.fillStyle=gold;ctx.font='16px Consolas';ctx.fillText(digits[i],bx+width*.36,base+24);
   if(!phone && (i===0||i===4||i===5)){
     const span=i===0?3:i===4?0:5;
     stroke([[bx,base+38],[bx+width+span*.068*W,base+38]],'#78522b');
     ctx.font='12px Consolas';ctx.fillStyle='#cec7ba';ctx.fillText(i===0?'BANK':i===4?'RESERVED':'BRANCH',bx,base+57)
   }
  }
 }
 if(market && quote?.nav){
  ctx.globalAlpha=market;ctx.fillStyle=gold;ctx.font=(phone?'16':'26')+'px Consolas';
  ctx.fillText('NAV   ₹'+quote.nav+'   /   '+quote.nav_date,W*.12,H*(phone?.58:.81));
 }
 if(market && quote?.high>0 && +quote.high>+quote.low){
  ctx.globalAlpha=Math.sqrt(market)*(phone?.55:1);
  const left=W*.1,right=W*.9;
  if(lift>0 && !phone){
    ctx.globalAlpha=Math.sin(k*Math.PI);
    ctx.font='600 32px Inter, sans-serif';ctx.textAlign='center';ctx.fillStyle='#ffae21';
    ctx.fillText('GET /api/v1/indices/snapshot',W*.5,H*.345);ctx.textAlign='left';
    ctx.globalAlpha=market*market;
  }
  const axis=v=>left+(right-left)*(v-quote.low)/(quote.high-quote.low);
  const base=H*(phone?.58:.81)-lift;
  for(let i=0;i<=80;i++){const t=left+i*(right-left)/80;stroke([[t,base-4],[t,base+(i%10?5:15)]],'#776649')}
  if(quote.open!=null){
    const a=axis(quote.open),b=axis(quote.close);
    const shade=ctx.createLinearGradient(0,base,0,base-74);
    shade.addColorStop(0,'#ffae213d');shade.addColorStop(1,'#ffae2100');
    ctx.fillStyle=shade;ctx.fillRect(a,base-74,b-a,74);
    stroke([[a,base],[mix(a,b,market),base]],gold,4);
   }
  for(const key of ['low','high','open','close']){if(quote[key]==null)continue;const pos=axis(quote[key]);dot(pos,base,4,'white');
  if(!phone){ctx.font='14px Consolas';ctx.fillStyle='#eae6db';ctx.textAlign='center';ctx.fillText(key.toUpperCase()+' '+quote[key],pos,base+(key==='open'?-24:key==='close'?-50:38));ctx.textAlign='left'}}
 }
 $('.car').style.opacity=car;
 ctx.globalAlpha=1;
 if(p>0){
  const radius=phone?10:21;
  if(p>=4){
    ctx.globalAlpha=1-car;
    for(let j=-3;j<=3;j++){
      const origin=mix(0,W,weight(6));
      curve(origin,H*(.55+j*.1),x,y,j*H*.12,.32);
      curve(x,y,W-origin,H*(.5+j*.025),j*H*.04,.5);
    }
  }
  ring(x,y,radius*1.8,'#ffae2155');ring(x,y,radius,gold);dot(x,y,5,gold);
  if(location>.25){ctx.globalAlpha=location;ctx.fillStyle=gold;ctx.beginPath();ctx.arc(x,y-42,19,0,Math.PI*2);ctx.fill();ctx.beginPath();ctx.moveTo(x-17,y-33);ctx.lineTo(x,y);ctx.lineTo(x+17,y-33);ctx.fill();dot(x,y-42,7,'#111')}
 }
 ctx.globalAlpha=1;
}
function fallback(){
 let i=bounds.findLastIndex(y=>y<=scrollY+H*.46);
 state.position=Math.max(0,i);schedule()
}
function init(){
 timeline?.scrollTrigger?.kill();timeline?.kill();timeline=null;
 removeEventListener('scroll',fallback);resize();
 if(motion.matches||!window.gsap||!window.ScrollTrigger||navigator.connection?.saveData){
   addEventListener('scroll',fallback,{passive:true});fallback();return
 }
 gsap.registerPlugin(ScrollTrigger);
 state.position=0;
 timeline=gsap.timeline({defaults:{ease:'none'},onUpdate:schedule,scrollTrigger:{
   trigger:'main',start:'top top',end:()=>'+='+bounds.at(-1),scrub:true,invalidateOnRefresh:true
 }});
 for(let i=1;i<sections.length;i++)timeline.to(state,{position:i,duration:bounds[i]-bounds[i-1]});
 timeline.progress(clamp(scrollY/bounds.at(-1)));schedule()
}
let timer;
addEventListener('resize',()=>{clearTimeout(timer);timer=setTimeout(init,120)});
addEventListener('pageshow',e=>{if(e.persisted)init()});
motion.addEventListener('change',init);
$('#network').addEventListener('pointermove',e=>{if(!motion.matches&&!phone){pointer=e.clientX/W-.5;schedule()}});
// Let the browser paint the server-rendered heading before measuring chapters.
requestAnimationFrame(()=>requestAnimationFrame(()=>{
 init();
 if(document.fonts.status==='loading')document.fonts.ready.then(()=>{
   resize();window.ScrollTrigger?.refresh()
 });
}));
})();
