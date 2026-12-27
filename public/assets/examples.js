(() => {
    const demos = JSON.parse(document.getElementById('example-contracts').textContent);
    function snippets(url, response) {
        return {
            Response: JSON.stringify(response, null, 2).replace(/^ +/gm, spaces => ' '.repeat(spaces.length / 2)),
            cURL: `curl --request GET \\\n  --url '${url}' \\\n  --header "Authorization: Bearer $SETUGEO_TOKEN" \\\n  --header "Accept: application/json"`,
            JavaScript: `async function lookup(token) {
  const res = await fetch('${url}', {
    headers: { Authorization: 'Bearer ' + token,
               Accept: 'application/json' }
  });
  return res.json();
}`,
            'Node.js': `// Node.js 18+, ES module
const response = await fetch('${url}', {
  headers: {
    Authorization: 'Bearer ' + process.env.SETUGEO_TOKEN,
    Accept: 'application/json'
  }
});
console.log(await response.json());`,
            Python: `import os, requests

response = requests.get(
    '${url}',
    headers={'Authorization': 'Bearer ' + os.environ['SETUGEO_TOKEN'],
             'Accept': 'application/json'},
    timeout=10
)
print(response.json())`,
            PHP: `<?php
$ch = curl_init('${url}');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . getenv('SETUGEO_TOKEN'),
    'Accept: application/json',
]);
echo curl_exec($ch);`
        };
    }
    function paint(code, value) {
        code.replaceChildren();
        for (const part of value.split(/("[^"]*"|'[^']*'|\b(?:true|false|const|await|async|function|return|import|echo)\b)/g)) {
            const span = document.createElement('span');
            span.textContent = part;
            if (/^["']/.test(part)) span.className = 'literal';
            else if (/^\w+$/.test(part)) span.className = 'keyword';
            code.append(span);
        }
    }
    document.querySelectorAll('[data-lab]').forEach(lab => {
        const find = selector => lab.querySelector(selector);
        const endpoint = find('[data-endpoint]'), param = find('[data-param]');
        const code = find('code'), status = find('[data-status]');
        let language = 'Response', timer;
        function render() {
            clearTimeout(timer);
            const demo = demos[endpoint.value];
            const path = demo.path === 'indices/snapshot' ? demo.path : demo.path + encodeURIComponent(param.value);
            const response = {success:true, data:demo.samples[param.value]};
            const request = snippets(lab.dataset.base + path, response);
            if (find('[data-path]')) find('[data-path]').textContent = 'GET /api/v1/' + path;
            status.textContent = language === 'Response' ? '200 OK · Sample excerpt' : 'GET · ' + language;
            paint(code, request[language]);
            code.parentElement.scrollTop = 0;
            code.parentElement.scrollLeft = 0;
            lab.querySelectorAll('[data-lang]').forEach(button => button.setAttribute('aria-pressed', button.dataset.lang === language));
            lab.querySelectorAll('[data-example]').forEach(button => button.setAttribute('aria-pressed', button.dataset.example === endpoint.value));
        }
        function select() {
            const demo = demos[endpoint.value];
            param.setAttribute('aria-label',demo.label);
            param.replaceChildren(...Object.keys(demo.samples).map(value => new Option(value, value)));
            render();
        }
        endpoint.onchange = select;
        param.onchange = render;
        lab.querySelectorAll('[data-example]').forEach(button => button.onclick = () => {
            endpoint.value = button.dataset.example;
            select();
        });
        lab.querySelectorAll('[data-lang]').forEach(button => button.onclick = () => {
            language = button.dataset.lang;
            render();
        });
        find('[data-run]').onclick = () => {
            clearTimeout(timer);
            language = 'Response';
            status.textContent = 'Loading sample…';
            timer = setTimeout(render, 250);
        };
        find('[data-copy]').onclick = e => window.copyExample(e.currentTarget, code);
        render();
    });
})();
