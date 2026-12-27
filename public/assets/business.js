(() => {
    const $=selector=>document.querySelector(selector);
    const all=selector=>Array.from(document.querySelectorAll(selector));
    const node=(tag,text)=>Object.assign(document.createElement(tag),{textContent:text});
    // Emit only fixed event names for the host's optional, consent-managed analytics.
    function measure(event){
        window.dispatchEvent(new CustomEvent('setugeo:conversion',{detail:{event}}));
    }
    const search=$('#catalogue-search');
    if(search){
        const buttons=all('.filters button'), entries=all('.operation');
        function filter(){
            const category=$('.filters [aria-pressed="true"]').textContent.trim();
            const query=search.value.toLowerCase().trim();
            let count=0;
            for(const item of entries){
                item.hidden=(category!=='All'&&item.dataset.category!==category)||!item.textContent.toLowerCase().includes(query);
                if(!item.hidden)count++;
            }
            $('#matches').textContent=count?count+' matching '+(count===1?'entry':'entries'):'No matches. Try a different term or select All.';
        }
        search.oninput=filter;
        search.onchange=()=>measure('catalogue_search');
        for(const button of buttons)button.onclick=()=>{
            buttons.forEach(b=>b.setAttribute('aria-pressed',b===button));filter();
        };
        filter();
        const workflow=$('#workflow-type');
        function showFlow(){
            all('#recommendation article').forEach((card,i)=>card.hidden=i!==workflow.selectedIndex);
        }
        workflow.onchange=()=>{showFlow();measure('workflow_selected')};
        showFlow();
        for(const a of all('[data-demo]'))a.onclick=()=>{
            const endpoint=$('[data-endpoint]');
            endpoint.value=a.dataset.demo;
            endpoint.dispatchEvent(new Event('change'));
        };
    }
    const form=$('#estimate-form');
    if(form){
        const plans=JSON.parse($('#offers').textContent);
        const result=$('#estimate-results');
        const format=n=>Number(n).toLocaleString('en-IN',{maximumFractionDigits:2});
        function calculate(){
            result.replaceChildren();
            const enquiry=new URL(form.dataset.sales);
            enquiry.searchParams.set('subject','Enterprise sales');
            const sales=$('#estimate-sales');
            sales.href=enquiry.href;
            const fields=new FormData(form),products=fields.getAll('products');
            if(!products.length || !form.checkValidity()){
                result.append(node('p','Choose at least one product and enter valid request and growth estimates.'));
                return;
            }
            const count=Math.ceil(Number(fields.get('volume'))*(100+Number(fields.get('growth')))/100);
            result.append(node('h3',format(count)+' credits per month'));
            const matches=plans.filter(p=>p.period===fields.get('billing')&&(p.credits===null||p.credits>=count)&&products.every(key=>p.products.includes(key))).sort((a,b)=>a.price-b.price);
            if(!matches.length)result.append(node('p','No listed plan covers this combination and volume. Contact sales for options.'));
            matches.forEach((plan,i)=>{
                const link=node('a','');
                link.className='estimate-match';
                link.href=plan.url;
                link.append(node('strong',(i?'':'Lowest matching price · ')+plan.name),node('span','₹'+format(plan.price)+' / '+(plan.period==='monthly'?'month':'year')+' · '+(plan.credits===null?'Unlimited':format(plan.credits))+' credits per month →'));
                result.append(link);
            });
            for(const key of products)enquiry.searchParams.append('products[]',key);
            enquiry.searchParams.set('volume',count);
            sales.href=enquiry.href;
        }
        form.oninput=calculate;
        form.onsubmit=e=>{e.preventDefault();calculate();measure('estimate_compared');result.scrollIntoView({block:'center'})};
        calculate();
    }
    const topic=$('[data-topic]'),enterprise=$('[data-enterprise]');
    if(topic&&enterprise){
        const toggle=()=>enterprise.hidden=enterprise.disabled=topic.value!=='Enterprise sales';
        topic.addEventListener('change',toggle);toggle();
    }
    document.addEventListener('click',event=>{
        for(const [selector,key] of [['[data-copy],#copy','copy_clicked'],['[data-run],[data-key]','demo_selected'],['.plan,.estimate-match','plan_selected'],['a[href*="/register"]','registration_started'],['a[href*="/contact"]','enquiry_started'],['a[href*="/docs"]','documentation_clicked']]){
            if(event.target.closest(selector)){measure(key);break}
        }
    });
})();
