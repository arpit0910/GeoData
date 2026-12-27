// Generate private review files from local assets and actual captured frames.
const fs=require('fs'),dir='storage/framework/cache/setugeo-preview/',read=f=>fs.readFileSync(dir+f,'utf8');
const uri=(file,type)=>'data:'+type+';base64,'+fs.readFileSync(dir+file).toString('base64');
const offline=read('cinema/index.html').replace('url(inter.woff2)','url('+uri('cinema/inter.woff2','font/woff2')+')')
.replace(/<link rel="preload".*?>/,'')
.replace('src="logo.png"','src="'+uri('cinema/logo.png','image/png')+'"')
.replace('href="favicon.png"','href="'+uri('cinema/favicon.png','image/png')+'"')
.replace(/src="(.*?\.js)"/g,(_,f)=>'src="'+uri('cinema/'+f,'text/javascript')+'"');
fs.writeFileSync(dir+'SetuGeo-journey.html',offline);
const frames=[
 ['0','India’s data. Your next product.','Three city labels anchor the relief drawing. The visitor can follow a signal to its API, register or contact sales immediately. Moving the pointer shifts the terrain.'],
 ['0.48','Follow a PIN','On the first scroll, the network spreads into an isometric street grid. The amber marker remains in view. City links bypass the scroll for direct access.'],
 ['1','From PIN to address','Change the sample PIN to move the marker and populate the response. Confirm city and state before sending a shopper to street entry. The product link leads to access and pricing.'],
 ['1.56','From place to branch','The street blocks flatten into the columns of an IFSC. The location request gives way to a bank record on the opposite side. Scrolling back restores the earlier example.'],
 ['2','Check the beneficiary','Pick an IFSC to change the bank result and the corresponding eleven-character illustration. The branch comes from the selected sample. Follow the banking link for coverage.'],
 ['2.5','Cross into markets','The IFSC columns contract into a horizontal scale. A new index request replaces the branch lookup. The two records are independent.'],
 ['3','Read the trading range','The amber target moves to the stored close on the low-to-high scale. Change index or choose a fund to see a dated NAV. Explore the investment APIs.'],
 ['4','Plan vehicle checks','The marker yields to an outlined vehicle. Registration and challan access are planned. Register interest without starting a subscription.'],
 ['5','Inspect the response','The data paths meet at the API boundary. Switch between the selected address and IFSC examples, copy the sample JSON, or open the developer reference.'],
 ['6','Put it to work','The response crosses back into a checkout address. Switch PIN to change the delivery city. The merchant retains its delivery rules. Continue to plans.'],
 ['7','Choose access','The signals resolve into price rows. Read the active monthly offers, open the full billing comparison, start free or enquire about enterprise usage.']
];
const board='<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>SetuGeo · Journey storyboard</title><style>body{background:#090909;color:white;margin:5%;font:17px/1.55 system-ui}article{padding:3vw 0;border-top:1px solid #333}b{color:#ffae21}p{max-width:74ch;color:#ccc}div{display:grid;grid-template-columns:3.45fr 1fr;gap:2%}img{width:100%}h1,h2{letter-spacing:-.04em}@media(max-width:650px){div{display:block}img+img{max-width:300px}}</style><b>SETUGEO / VISUAL REVIEW</b><h1>The journey of data</h1><p>Browser captures at 1440 and 390 pixels. On mobile the record follows its input, numeric chapter links stay within reach and the camera uses a smaller drawing.</p>'+frames.map(([id,title,caption],i)=>'<article><b>'+String(i+1).padStart(2,'0')+' / 11</b><h2>'+title+'</h2><p>'+caption+'</p><div>'+[1440,390].map(w=>'<img loading="lazy" alt="'+title+' at '+w+'px" src="'+uri('frames/'+w+'-'+id+'.png','image/png')+'">').join('')+'</div></article>').join('')+'</html>';
fs.writeFileSync(dir+'SetuGeo-storyboard.html',board);

