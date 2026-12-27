// Existing Blade utilities, shipped locally for hosts without a Node runtime.
const fs = require('fs');
const path = require('path');
const dest = 'public/assets/vendor';
const fa = path.dirname(require.resolve('@fortawesome/fontawesome-free/package.json'));
fs.mkdirSync(dest + '/webfonts', { recursive: true });
fs.mkdirSync(dest + '/css', { recursive: true });
for (const file of ['css/all.min.css', 'webfonts/fa-solid-900.woff2', 'webfonts/fa-brands-400.woff2', 'webfonts/fa-regular-400.woff2', 'LICENSE.txt']) {
    fs.copyFileSync(path.join(fa, file), dest + '/' + file);
}
const alpine = path.dirname(require.resolve('alpinejs'));
fs.copyFileSync(path.join(alpine, 'cdn.min.js'), dest + '/alpine.js');
for(const library of ['gsap','ScrollTrigger']){
    const file=library+'.min.js';
    fs.copyFileSync('node_modules/gsap/dist/'+file, dest+'/'+file);
}
const postcss = require('postcss');
const utilities = require('tailwindcss')({
    content: ['resources/views/{website,auth,subscriptions,market,errors,layouts}/**/*.blade.php',
        'vendor/laravel/framework/src/Illuminate/Pagination/resources/views/tailwind.blade.php'],
});
postcss([utilities]).process('@tailwind base; @tailwind components; @tailwind utilities;', {from:undefined})
    .then(result => fs.writeFileSync(dest + '/utilities.css', result.css));

const marketing = require('tailwindcss')({
    content: ['resources/views/website/{home,about,solution,contact,faq,status,catalogue}.blade.php',
        'resources/views/website/partials/{navigation,footer,contact-form,playground,solutions,story}.blade.php',
        'resources/views/subscriptions/{_plan-card,catalog,checkout}.blade.php'],
});
postcss([marketing]).process('@tailwind base; @tailwind utilities;', {from:undefined})
    .then(result => fs.writeFileSync(dest + '/marketing.css',result.css));

fs.copyFileSync(path.join(path.dirname(require.resolve('tailwindcss/package.json')), 'LICENSE'), dest + '/tailwind-license.txt');
// Marketing pages need only a handful of icons. Inline masks avoid fetching two complete font files.
const names = ['chevron-down','location-dot','building-columns','chart-line','car-side','code',
    'layer-group','key','book-open','cart-shopping','truck','chart-column','building','twitter','github','linkedin'];
const rules = names.map(name => {
    const dir = ['github','linkedin','twitter'].includes(name) ? 'brands' : 'solid';
    const svg = fs.readFileSync(path.join(fa,'svgs',dir,name+'.svg'),'utf8');
    const url = 'url("data:image/svg+xml;base64,'+Buffer.from(svg).toString('base64')+'") center/contain no-repeat';
    return '.fa-'+name+'{display:inline-block;min-width:1em;height:1em;vertical-align:middle;background:currentColor;--icon:'+url+';-webkit-mask:var(--icon);mask:var(--icon)}';
});
fs.writeFileSync(dest + '/icons.css', rules.join('\n'));
