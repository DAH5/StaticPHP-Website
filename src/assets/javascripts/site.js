document.querySelectorAll('.menu-toggle, .docs-toggle').forEach(function(button) {
    button.addEventListener('click', function() {
        var open = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(open));
        var isDocs = button.classList.contains('docs-toggle');
        document.getElementById(isDocs ? 'staticphp_docs_nav_toggle' : 'staticphp_site_nav_toggle').checked = open;
    });
});

document.querySelector('.skip-link').addEventListener('click', function(event) {
    event.preventDefault();
    document.getElementById('content').focus();
    document.getElementById('content').scrollIntoView();
});

var themeSelect = document.getElementById('theme-preference');
if (themeSelect) {
    themeSelect.value = document.documentElement.dataset.theme || 'system';
    themeSelect.addEventListener('change', function () {
        document.documentElement.dataset.theme = themeSelect.value;
        try { localStorage.setItem('staticphp-theme', themeSelect.value); } catch (error) {}
    });
    window.addEventListener('storage', function (event) {
        if (event.key !== 'staticphp-theme' && event.key !== null) return;
        var preference = event.newValue;
        if (preference !== 'light' && preference !== 'dark') preference = 'system';
        document.documentElement.dataset.theme = preference;
        themeSelect.value = preference;
    });
}
document.querySelectorAll('pre').forEach(function (pre) {
    if (pre.classList.contains('example-code')) return;
    var code = pre.querySelector('code');
    var raw = (code || pre).textContent.replace(/^\n/, '').replace(/\s+$/, '');
    var match = code && code.className.match(/codeblock-([\w-]+)/);
    var language = match ? match[1] : 'text';
    var names = {bash: 'Terminal', plaintext: 'Plain text', text: 'Plain text', js: 'JavaScript'};
    var frame = document.createElement('div');
    frame.className = 'code-frame';
    var bar = document.createElement('div');
    bar.className = 'code-toolbar';
    var label = document.createElement('span');
    label.textContent = names[language] || language.toUpperCase();
    bar.appendChild(label);
    var status = document.createElement('span');
    status.className = 'copy-status';
    status.setAttribute('role', 'status');
    bar.appendChild(status);
    if (navigator.clipboard && window.isSecureContext) {
        var copy = document.createElement('button');
        copy.type = 'button';
        copy.textContent = 'Copy';
        copy.setAttribute('aria-label', 'Copy ' + label.textContent + ' code');
        copy.addEventListener('click', function () {
            navigator.clipboard.writeText(raw).then(function () {
                status.textContent = 'Copied';
            }).catch(function () {
                status.textContent = 'Select the code to copy';
            });
        });
        bar.appendChild(copy);
    }
    pre.parentNode.insertBefore(frame, pre);
    frame.appendChild(bar);
    frame.appendChild(pre);
    pre.tabIndex = 0;
    pre.setAttribute('aria-label', label.textContent + ' code');
});
