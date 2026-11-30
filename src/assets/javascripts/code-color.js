(function () {
    var pattern = new RegExp('(<!--[\\s\\S]*?-->|\\x2f\\x2f[^\\n]*|\\x2f\\* [\\s\\S]*?\\*\\x2f)|("(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\')|(\\$[a-zA-Z_][\\w]*)|(\\b(?:function|return|var|let|const|if|else|foreach|as|new|class|public|private|echo|include|require|true|false|null)\\b)|(\\b[0-9]+(?:\\.[0-9]+)?\\b)|(<\\x2f?[a-zA-Z][\\w-]*|<\\?php|\\?>)', 'g');
    document.querySelectorAll('pre code').forEach(function (code) {
        if (!/codeblock-(html|php|js|javascript|css)/.test(code.className)) return;
        var source = code.textContent;
        var fragment = document.createDocumentFragment();
        var offset = 0;
        source.replace(pattern, function (match, comment, string, variable, keyword, number, tag, position) {
            fragment.appendChild(document.createTextNode(source.slice(offset, position)));
            var token = document.createElement('span');
            token.className = 'syntax-' + (comment ? 'comment' : string ? 'string' : variable ? 'attribute' : keyword ? 'keyword' : number ? 'number' : 'tag');
            token.textContent = match;
            fragment.appendChild(token);
            offset = position + match.length;
            return match;
        });
        fragment.appendChild(document.createTextNode(source.slice(offset)));
        code.textContent = '';
        code.appendChild(fragment);
    });
})();
