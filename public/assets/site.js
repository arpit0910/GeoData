(() => {
    const $ = (selector, root = document) => root.querySelector(selector);
    const all = (selector, root = document) => [...root.querySelectorAll(selector)];
    window.copyExample = async (button, code) => {
        const label = button.textContent;
        try {
            await navigator.clipboard.writeText(code.textContent);
            button.textContent = 'Copied';
        } catch {
            const range = document.createRange();
            range.selectNodeContents(code);
            getSelection().removeAllRanges();
            getSelection().addRange(range);
            button.textContent = 'Selected · copy manually';
        }
        setTimeout(() => button.textContent = label, 1800);
    };
    const share = $('[data-share]');
    if (share) share.onclick = async () => {
        if (navigator.share) {
            try { await navigator.share({title:document.title,url:location.href}); } catch {}
        } else {
            try { await navigator.clipboard.writeText(location.href); share.textContent = 'Link copied'; }
            catch { window.prompt('Copy article URL',location.href); }
        }
    };
    const form = $('[data-enquiry]');
    if ($('#interest .sg-notice')) $('#interest').scrollIntoView();
    if (form) {
        form.addEventListener('submit', () => {
            const submit = $('[type=submit]',form);
            submit.disabled = true;
            submit.textContent = 'Sending…';
        });
        const topic = $('[data-topic]',form);
        if (topic) topic.onchange = () => {
            const subject = $('#subject',form);
            if (!subject.value || all('option',topic).some(o=>o.value === subject.value)) subject.value = topic.value;
        };
    }
    for (const section of all('.quotes')) {
        function chart(days) {
            for (const card of all('[data-series]',section)) {
                const series = JSON.parse(card.dataset.series).slice(-days);
                const root = $('.spark',card);
                if (series.length < 2) {root.textContent = 'History unavailable';continue;}
                const prices = series.map(row=>row[1]);
                const low = Math.min(...prices), span = Math.max(...prices) - low;
                const points = prices.map((p,i)=>[i*300/(series.length-1),span ? 63-(p-low)*58/span : 35]);
                const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
                const line = document.createElementNS(svg.namespaceURI,'polyline');
                svg.setAttribute('viewBox','0 0 300 70');
                svg.setAttribute('role','img');
                svg.setAttribute('aria-label', 'Daily closes from '+series[0].join(' at ')+' to '+series.at(-1).join(' at '));
                line.setAttribute('points',points.join(' '));
                line.setAttribute('stroke','currentColor');
                line.setAttribute('stroke-width',2);
                line.setAttribute('fill','none');
                line.classList.add(prices.at(-1)>=prices[0]?'gain':'loss');
                const readout = document.createElement('small');
                const slider = document.createElement('input');
                slider.type = 'range'; slider.min=0;slider.max=series.length-1;slider.value=slider.max;
                slider.setAttribute('aria-label','Inspect '+$('h3',card).textContent+' close');
                slider.oninput=()=> {
                    readout.textContent = series[slider.value].join(' · ');
                    slider.setAttribute('aria-valuetext',readout.textContent);
                };
                slider.oninput();
                svg.append(line);
                root.replaceChildren(svg,slider,readout);
            }
        }
        all('[data-days]',section).forEach(button=>button.onclick=()=>{
            all('[data-days]',section).forEach(b=>b.setAttribute('aria-pressed',b===button));
            chart(+button.dataset.days);
        });
        chart(30);
    }
    all('.market-pagination span[aria-label]').forEach(el => el.setAttribute('role','img'));
    const search = $('#docs-search');
    if (!search) return;
    const results = $('[data-results]');
    const sections = all('#api-docs section[id]');
    const links = all('[data-docs-nav] a[href^="#"]');
    const index = sections.map(section => {
        const link = links.find(a=>a.hash === '#'+section.id);
        const label = (link || $('h2,h3',section) || section).textContent.trim().replace(/\s+/g,' ').slice(0,80);
        return {section,label,text:section.textContent.toLowerCase()};
    });
    function anchor(id, text) {
        const a = document.createElement('a');
        a.href = '#'+id; a.textContent = text;
        return a;
    }
    index.forEach(({section},i)=>{
        const nav = document.createElement('div');
        nav.className='doc-steps';
        if (i) nav.append(anchor(index[i-1].section.id,'← '+index[i-1].label));
        if (index[i+1]) nav.append(anchor(index[i+1].section.id,index[i+1].label+' →'));
        section.append(nav);
    });
    all('#api-docs pre').filter(pre=>!pre.closest('[data-lab]')).forEach(pre=>{
        const copy = document.createElement('button');
        copy.type='button'; copy.className='docs-copy';copy.textContent='Copy code';
        copy.onclick=()=>window.copyExample(copy,pre);
        pre.before(copy);
    });
    all('[data-docs-nav] ul').forEach(ul=>{
        const title = ul.previousElementSibling;
        if (!title) return;
        const details=document.createElement('details'), summary=document.createElement('summary');
        summary.textContent=title.textContent;
        details.open=true;
        title.replaceWith(details);
        details.append(summary,ul);
    });
    search.oninput = () => {
        results.replaceChildren();
        const q = search.value.toLowerCase().trim();
        if (!q) return;
        for (const item of index.filter(item=>item.text.includes(q)||item.label.toLowerCase().includes(q))) {
            results.append(anchor(item.section.id,item.label));
        }
        if (!results.children.length) results.textContent='No matches. Try an API path or a shorter search.';
    };
    results.onclick = () => { results.replaceChildren(); search.value=''; };
    search.onkeydown = e => { if(e.key==='Escape') results.onclick(); };
})();
