const $=s=>document.querySelector(s), all=s=>[...document.querySelectorAll(s)];
addEventListener('scroll',()=>document.body.classList.toggle('scrolled',scrollY>35),{passive:true});
function closeMenus(){
  for(const d of all('header details[open]').reverse()){d.open=false;d.querySelector('summary').focus({preventScroll:true})}
}
addEventListener('keydown',e=>{if(e.key==='Escape')closeMenus()});
addEventListener('click',e=>{if(!e.target.closest('header'))all('header details').forEach(d=>d.open=false)});
function selectButton(selector,button){all(selector).forEach(b=>b.setAttribute('aria-pressed',b===button))}
for(const button of all('[data-cycle]'))button.onclick=()=>{
  selectButton('[data-cycle]',button);
  for(const section of all('#monthly,#yearly'))section.hidden=section.id!==button.dataset.cycle
};
if($('aside input'))$('aside input').oninput=e=>all('aside a').forEach(a=>a.style.display=a.textContent.toLowerCase().includes(e.target.value.toLowerCase())?'':'none');
if($('[data-copy]'))$('[data-copy]').onclick=async e=>{
  const button=e.currentTarget;
  try{await navigator.clipboard.writeText($('pre').textContent);button.textContent='Copied'}
  catch{const r=new Range();r.selectNodeContents($('pre'));getSelection().removeAllRanges();getSelection().addRange(r);button.textContent='Selected'}
  setTimeout(()=>button.textContent='Copy',1400);
};
window.copyExample=async (button,code)=>{
  try {await navigator.clipboard.writeText(code.textContent);button.textContent='Copied'}
  catch {const r=new Range();r.selectNodeContents(code);getSelection().removeAllRanges();getSelection().addRange(r);button.textContent='Selected'}
  setTimeout(()=>button.textContent='Copy',1500)
};
if($('.lab')) {
 const copy=$('.lab [data-copy]'), compact=matchMedia('(max-width:680px)');
 function moveCopy(){ $('.lab '+(compact.matches?'.result>div':'.endpoint')).append(copy) }
 compact.addEventListener('change',moveCopy);moveCopy();
 const canvas=$('canvas'),ctx=canvas.getContext('2d'),param=$('select'),items=Object.values(JSON.parse($('#samples').textContent));
 let lastDraw,mode=0,output='json',record;
 function refresh(reset=false){
    const [prefix,samples,explanation]=items[mode];
    if(reset)param.replaceChildren(...Object.keys(samples).map(v=>new Option(v,v)));
    param.setAttribute('aria-label',['Sample PIN code','Sample IFSC','Index in snapshot','Sample fund ISIN'][mode]);
    if(!param.value){
      $('.stage').hidden=true;
      $('[data-path]').textContent=prefix;
      $('.lab pre').textContent='No dated records are available.';
      $('.description').textContent=explanation;
      return
    }
    $('.stage').hidden=false;
    const key=param.value,data=samples[key];
    record=Array.isArray(data)?data[0]:data;
    $('[data-path]').textContent=prefix;
    const label=[record.city,record.bank_name,record.name,record.scheme_name][mode];
    const value=[record.state+' · IN',record.branch||record.city,'Close · '+record.close+' ('+Number(record.change_percent).toFixed(2)+'%)','NAV · ₹'+record.nav][mode];
    $('.stage').dataset.mode=mode;
    $('.marker b').textContent=label;$('.marker small').textContent=value;
    $('.stamp').textContent=['Illustrative map','Branch illustration','Snapshot · '+record.updated_at,'NAV · '+record.nav_date][mode];
    if($('[data-address]')){
      $('[data-address]').textContent=record.city+' '+record.pincode;
      $('[data-region]').textContent=record.state+', '+record.country
    }
    const path='/api/v1/'+prefix+(mode===2?'':encodeURIComponent(key));
    const json=JSON.stringify({success:true,data}).replaceAll('":','": ').replaceAll(',"',', "');
    $('.result small').textContent=output==='json'?'200 OK · Sample':'Bearer token required';
    $('pre').textContent=output==='json'?json:'curl https://setugeo.com'+path+' -H "Authorization: Bearer $TOKEN"';
    if(output==='json'){
      const pre=$('.lab pre');pre.replaceChildren();
      for(const token of json.split(/("[^"]*"(?=:))/g)){
        const el=document.createElement('span');el.textContent=token;
        if(token.startsWith('"'))el.className='field';pre.append(el)
      }
    }
    $('.lab').setAttribute('aria-label',explanation);
    $('.description').textContent=explanation;
    draw();
    if(!matchMedia('(prefers-reduced-motion: reduce)').matches)canvas.animate([{opacity:.5},{opacity:1}],{duration:220});
 }
 function draw(){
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
    if(mode===1){
      ctx.fillStyle='#111';ctx.fillRect(96,52,608,286);
      for(let i=0;i<7;i++){
        const x=142+i*32;
        path([[x,160],[x+18,160],[x+15,241],[x+3,241]],'#393936','#878787');
        path([[x+6,165],[x+6,238]],null,'#aaa');
      }
      path([[120,142],[248,80],[374,142]],'#272727',gold,2);
      for(const y of [150,248,256])path([[119,y],[374,y]],null,'#aaa',3);
      ctx.font='18px Consolas';ctx.fillStyle=gold;ctx.fillText(record.ifsc,170,298);
      ctx.fillStyle='#ccc';ctx.fillText('City',430,206);ctx.fillText(record.city,430,235);
      ctx.fillStyle=gold;ctx.fillText('IFSC lookup',430,298);
      return
    }
    if(mode>=2){
      for(let i=0;i<19;i++)path([[i*45,0],[i*45,400]],null,'#252525');
      for(let i=0;i<10;i++)path([[0,i*45],[800,i*45]],null,'#252525');
      ctx.font='24px Consolas';ctx.fillStyle='#fff';
      if(mode===2 && Number(record.high)>Number(record.low)){
        const pos=n=>130+(n-record.low)*540/(record.high-record.low);
        path([[130,225],[670,225]],null,'#666',5);
        path([[pos(record.open),225],[pos(record.close),225]],null,record.change_percent<0?'#ff796f':'#61d9a4',7);
        ctx.textAlign='center';
        for(const [field,y] of [['low',290],['high',290],['open',180],['close',180]]){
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
      ctx.fillStyle=gold;ctx.beginPath();ctx.moveTo(400,213);ctx.bezierCurveTo(395,195,366,165,366,145);ctx.arc(400,145,34,Math.PI,2*Math.PI);ctx.bezierCurveTo(434,165,405,195,400,213);ctx.fill();
      ctx.fillStyle='#111';ctx.beginPath();ctx.arc(400,145,12,0,7);ctx.fill()
    }
 }
 all('[data-tab]').forEach(button=>button.onclick=()=>{mode=+button.dataset.tab;selectButton('[data-tab]',button);refresh(true)});
 all('[data-output]').forEach(button=>button.onclick=()=>{output=button.dataset.output;selectButton('[data-output]',button);refresh()});
 param.onchange=()=>refresh();
 new ResizeObserver(draw).observe(canvas);
 refresh(true)
}

const steps=all('.chapter'), links=all('.track a');
if(steps.length){
  const media=matchMedia('(min-width:941px) and (prefers-reduced-motion:no-preference)');
  let last=-1;
  const update=()=>{
    const focus=innerHeight*.52;
    const active=steps.findLastIndex(step=>step.getBoundingClientRect().top<=focus);
    if(active===last)return;
    last=active;
    links.forEach((a,i)=>i===active?a.setAttribute('aria-current','step'):a.removeAttribute('aria-current'));
    if(media.matches && active>=0)steps[active].querySelector('.scene').animate([{opacity:.78,transform:'translateY(6px)'},{opacity:1,transform:'translateY(0)'}],{duration:220,easing:'ease-out'})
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
    $('#step-0 code').textContent='GET /api/v1/pincode/'+button.dataset.post;
  };
}
