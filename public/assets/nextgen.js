(() => {
const $=s=>document.querySelector(s), all=s=>[...document.querySelectorAll(s)];
addEventListener('scroll',()=>document.body.classList.toggle('scrolled',scrollY>35),{passive:true});
const menu=$('.sg-top');
if(menu){
 const mobile=menu.querySelector('.mobile');
 const groups=all('.sg-top .products');
 function closeOthers(except){
   for(const group of groups)if(group!==except)group.open=false;
 }
 for(const group of groups){
   group.addEventListener('toggle',()=>{if(group.open)closeOthers(group)});
 }
 mobile.addEventListener('toggle',()=>{
  mobile.querySelector('summary').setAttribute('aria-label',mobile.open?'Close main navigation':'Open main navigation');
  if(!mobile.open)closeOthers();
 });
 menu.addEventListener('focusout',e=>{
   if(!e.relatedTarget)return;
   // On touch, collapsing the preceding section before click would move the next summary.
   if(!mobile.open)closeOthers(e.relatedTarget.closest('.products'));
   if(!menu.contains(e.relatedTarget))mobile.open=false;
 });
 document.addEventListener('keydown',e=>{
   if(e.key!=='Escape')return;
   const open=groups.find(group=>group.open)||(mobile.open?mobile:null);
   if(open){open.open=false;open.querySelector('summary').focus({preventScroll:true})}
 });
 document.addEventListener('click',e=>{
   const link=e.target.closest('a');
   closeOthers(link?null:e.target.closest('.products'));
   if(link||!menu.contains(e.target))mobile.open=false;
 });
 matchMedia('(min-width:1141px)').addEventListener('change',()=>{mobile.open=false;closeOthers()});
}
for(const button of all('[data-ifsc]')){
 button.addEventListener('click',()=>{
  const code=button.dataset.ifsc;
  const kind=button.dataset.kind;
  all('[data-ifsc]').forEach(item=>item.setAttribute('aria-pressed',String(item===button)));
  $('[data-ifsc-prefix]').textContent=code.slice(0,4);
  $('[data-ifsc-reserved]').textContent=code.slice(4,5);
  $('[data-ifsc-suffix]').textContent=code.slice(5);
  $('[data-ifsc-bank]').textContent=button.dataset.bank;
  $('[data-ifsc-kind]').textContent=kind;
  $('[data-ifsc-location]').textContent=button.dataset.location;
  $('[data-ifsc-summary]').textContent=kind+' record · Sample';
 });
}
function selectButton(selector,button){all(selector).forEach(b=>b.setAttribute('aria-pressed',b===button))}
if($('.explorer')) {
 const copy=$('.explorer [data-copy]'), compact=matchMedia('(max-width:680px)');
 function moveCopy(){ $('.explorer '+(compact.matches?'.result>div':'.endpoint')).append(copy) }
 compact.addEventListener('change',moveCopy);moveCopy();
 copy.onclick=()=>window.copyExample(copy,$('.explorer pre'));
 const canvas=$('.explorer canvas'),ctx=canvas.getContext('2d'),param=$('.explorer select'),items=Object.values(JSON.parse($('#samples').textContent));
 let lastDraw,mode=Number($('.explorer').dataset.mode),output='json',record;
 function refresh(reset=false){
    const [prefix,samples,explanation]=items[mode];
    if(reset)param.replaceChildren(...Object.keys(samples).map(v=>new Option(v,v)));
    param.setAttribute('aria-label',['Sample PIN code','Sample IFSC','Index in snapshot','Sample fund ISIN'][mode]);
    param.disabled=copy.disabled=!param.value;
    if(!param.value){
      $('.stage').hidden=true;
      $('.result small').textContent='Unavailable';
      lastDraw=null;
      $('[data-path]').textContent=prefix;
      $('.explorer pre').textContent='No dated records are available.';
      $('.description').textContent=explanation;
      return
    }
    $('.stage').hidden=false;
    const key=param.value,data=samples[key];
    record=Array.isArray(data)?data[0]:data;
    $('[data-path]').textContent=prefix;
    const label=[record.city,record.bank_name,record.name,record.scheme_name][mode];
    const value=[record.state+' · IN',record.branch||record.city,'Close · '+record.close+(record.change_percent==null?'':' ('+Number(record.change_percent).toFixed(2)+'%)'),'NAV · ₹'+record.nav][mode];
    $('.stage').dataset.mode=mode;
    $('.marker b').textContent=label;$('.marker small').textContent=value;
    $('.stamp').textContent=['Illustrative map','Branch illustration','Snapshot · '+record.updated_at,'NAV · '+record.nav_date][mode];
    if($('[data-address]')){
      $('[data-address]').textContent=record.city+' '+record.pincode;
      $('[data-region]').textContent=record.state+', '+record.country
    }
    const path='/api/v1/'+prefix+(mode===2?'':encodeURIComponent(key));
    const json=JSON.stringify({success:true,data},null,1).replace(/\n */g,' ');
    $('.result small').textContent=output==='json'?'200 OK · Sample':'Bearer token required';
    $('pre').textContent=output==='json'?json:'curl '+$('.explorer').dataset.base+path+' -H "Authorization: Bearer $TOKEN"';
    if(output==='json'){
      const pre=$('.explorer pre');pre.replaceChildren();
      for(const token of json.split(/("[^"]*"(?=:))/g)){
        const el=document.createElement('span');el.textContent=token;
        if(token.startsWith('"'))el.className='field';pre.append(el)
      }
    }
    $('.explorer').setAttribute('aria-label',explanation);
    $('.description').textContent=explanation;
    draw();
    if(!matchMedia('(prefers-reduced-motion: reduce)').matches)canvas.animate([{opacity:.5},{opacity:1}],{duration:220});
 }
 function draw(){
    if(!param.value)return;
    const density=Math.min(devicePixelRatio,2);
    const signature=[mode,param.value,canvas.clientWidth,canvas.clientHeight,density].join('/');
    if(signature===lastDraw)return;
    lastDraw=signature;
    canvas.width=canvas.clientWidth*density;canvas.height=canvas.clientHeight*density;
    ctx.setTransform(canvas.width/800,0,0,canvas.height/390,0,0);
    const gold='#ffae21';
    let seed=param.selectedIndex?251:182;
    function random(){seed=seed*16807%2147483647;return seed/2147483647}
    function path(points,fill,line,width=1){
      ctx.beginPath();points.forEach(([x,y])=>ctx.lineTo(x,y));
      if(fill){ctx.closePath();ctx.fillStyle=fill;ctx.fill()}
      if(line){ctx.strokeStyle=line;ctx.lineWidth=width;ctx.stroke()}
    }
    if(mode===1)return; // The branch uses a scalable architectural drawing.
    if(mode>=2){
      for(let i=0;i<19;i++)path([[i*45,0],[i*45,400]],null,'#252525');
      for(let i=0;i<10;i++)path([[0,i*45],[800,i*45]],null,'#252525');
      ctx.font='24px Consolas';ctx.fillStyle='#fff';
      if(mode===2 && record.open!=null && record.low!=null && Number(record.high)>Number(record.low)){
        const pos=n=>130+(n-record.low)*540/(record.high-record.low);
        const closeY=Math.abs(pos(record.open)-pos(record.close))<215?345:180;
        path([[130,225],[670,225]],null,'#666',5);
        path([[pos(record.open),225],[pos(record.close),225]],null,record.change_percent<0?'#ff796f':'#61d9a4',7);
        ctx.textAlign='center';
        for(const [field,y] of [['low',290],['high',290],['open',180],['close',closeY]]){
          const x=pos(record[field]);
          path([[x,210],[x,240]],null,'white',2);
          ctx.fillText(field+' '+record[field],Math.max(168,Math.min(632,x)),y)
        }
      } else {
        ctx.fillStyle=gold;ctx.font='bold 48px Consolas';ctx.fillText(mode===3?'₹ '+record.nav:record.close,115,224);
        ctx.font='22px Consolas';ctx.fillStyle='#ccc';ctx.fillText(mode===3?'ISIN  '+param.value:'Closing level',115,270);
      }
      return;
    }
    const proj=(x,y,h=0)=>[400+(x-y)*.92,213+(x+y)*.46-h];
    const line=(a,b,col,w)=>path([proj(...a),proj(...b)],null,col,w);
    const lit=(x,y)=>Math.abs(x)<62&&Math.abs(y)<62;
    function block(x,y,w,d,h,hot){
      const a=proj(x,y,h),b=proj(x+w,y,h),c=proj(x+w,y+d,h),e=proj(x,y+d,h);
      const edge=hot?'#ffd17a':'#666764';
      path([e,c,proj(x+w,y+d),proj(x,y+d)],hot?'#9c5505':'#202121',edge,.65);
      path([c,b,proj(x+w,y),proj(x+w,y+d)],hot?'#cc7504':'#141515',edge,.65);
      path([a,b,c,e],hot?gold:random()>.6?'#484947':'#30312f',edge,.75);
      if(h>21)for(let z=4;z<h-2;z+=5){
        line([x+2,y+d,z],[x+w-2,y+d,z],hot?'#ffc34f':'#565653',.9);
        for(let j=3;j<d;j+=5)line([x+w,y+j,z],[x+w,y+j,z+2],random()>.95?gold:'#555550',1.6);
      }
    }
    for(let i=-10;i<=10;i++){
      const k=i*68+34;
      for(const offset of [-6,0,6]){
        line([k+offset,-700],[k+offset,700],offset?'#373734':'#222',1);
        line([-700,k+offset],[700,k+offset],offset?'#373734':'#222',1);
      }
    }
    for(let i=-8;i<=8;i++)for(let j=-8;j<=8;j++){
       const a=i*68,b=j*68;
       if(!i&&!j)continue;
       if(i+j < -6 || i+j > 7 || Math.abs(i-j)>6)continue;
       const tower=random()>.87&&Math.abs(i-j)>1;
       if(tower){block(a-17,b-17,32,32,48+random()*86,false);continue}
       for(let l=0;l<4;l++){
         const x=a-25+l%2*27,y=b-25+Math.floor(l/2)*27;
         if(random()<.14)continue;
         block(x,y,13+random()*11,14+random()*10,5+random()*random()*45,lit(a,b))
       }
    }
    path([proj(-450,34),proj(34,34),proj(34,-450)],null,gold,2.1);
    path([proj(-34,-34),proj(34,-34),proj(34,34),proj(-34,34)],'#ffae2130',gold,2);
    {
      for(let r=12;r<58;r+=18){ctx.beginPath();ctx.ellipse(400,213,r,r/2,0,0,7);ctx.strokeStyle=gold;ctx.stroke()}
      const enamel=ctx.createLinearGradient(360,115,431,190);
      enamel.addColorStop(0,'#ffe1a1');enamel.addColorStop(.55,gold);enamel.addColorStop(1,'#df7800');
      ctx.fillStyle=enamel;ctx.beginPath();ctx.moveTo(400,213);ctx.bezierCurveTo(395,195,366,165,366,145);ctx.arc(400,145,34,Math.PI,2*Math.PI);ctx.bezierCurveTo(434,165,405,195,400,213);ctx.fill();
      ctx.fillStyle='#111';ctx.beginPath();ctx.arc(400,145,13,0,7);ctx.fill();ctx.strokeStyle='#ffdd93';ctx.lineWidth=2;ctx.stroke()
    }
 }
 all('[data-tab]').forEach(button=>button.onclick=()=>{mode=+button.dataset.tab;selectButton('[data-tab]',button);refresh(true)});
 all('[data-output]').forEach(button=>button.onclick=()=>{output=button.dataset.output;selectButton('[data-output]',button);refresh()});
 param.onchange=()=>refresh();
 all('[data-story-mode]').forEach(button=>button.addEventListener('click',()=>{
   const targetMode=Number(button.dataset.storyMode);
   const tab=$(`.explorer [data-tab="${targetMode}"]`);
   if(tab && mode!==targetMode)tab.click();
   param.value=button.dataset.key;
   param.dispatchEvent(new Event('change',{bubbles:true}));
   $('.explorer').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',block:'center'});
 }));
 new ResizeObserver(draw).observe(canvas);
 refresh(true)
}

const steps=all('.journey .chapter'), links=all('.track a');
if(steps.length){
  const media=matchMedia('(min-width:941px) and (prefers-reduced-motion:no-preference)');
  let last=-1;
  const update=()=>{
    const focus=innerHeight*.52;
    const active=Math.max(0,steps.findLastIndex(step=>step.getBoundingClientRect().top<=focus));
    if(active===last)return;
    last=active;
    links.forEach((a,i)=>i===active?a.setAttribute('aria-current','step'):a.removeAttribute('aria-current'));
    if(media.matches && steps[active].getBoundingClientRect().top<innerHeight)steps[active].querySelector('.scene').animate([{opacity:.78,transform:'translateY(6px)'},{opacity:1,transform:'translateY(0)'}],{duration:220,easing:'ease-out'})
  };
  let frame;
  const queue=()=>{if(!frame)frame=requestAnimationFrame(()=>{frame=0;update()})};
  addEventListener('scroll',queue,{passive:true});addEventListener('resize',queue);
  document.fonts.ready.then(queue);
  const examples=JSON.parse($('#samples').textContent);
  for(const button of all('[data-post]'))button.onclick=()=>{
    selectButton('[data-post]',button);
    const r=examples.Location[1][button.dataset.post];
    $('#city').textContent=r.city+', '+r.state;
    $('#location code').textContent='GET /api/v1/pincode/'+button.dataset.post;
  };
}

})();
