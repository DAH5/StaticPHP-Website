---
stylesheet_urls:
- /assets/css/staticphp-2025-09.--- StaticPHP.BuildID ---.min.css
javascript_urls:
- /assets/javascripts/code-color.--- StaticPHP.BuildID ---.min.js
---
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <script src="/assets/javascripts/theme.--- StaticPHP.BuildID ---.min.js"></script>
        <meta name="color-scheme" content="light dark">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="generator" content="StaticPHP">
        <meta name="build-id" content="--- StaticPHP.BuildID ---">

        <title>--- if( page_title ) ------ metadata.page_title --- - --- endif ------ if( post-title ) ------ metadata.post-title --- - Blog - --- endif ------ if( docs_nav_item ) ---Docs - --- endif ---StaticPHP</title>

        --- if( docs_nav_item ) ---
        <base href="/docs/">
        --- endif ---
        --- if( staticphp_nav_item == "download" ) ---
        <base href="/">
        --- endif ---
        
        --- loop( metadata = "stylesheet_urls" ) ---
        <link rel="stylesheet" type="text/css" href="--- loop.item ---">
        --- endloop ---
    </head>

    <body>
        <a class="skip-link" href="#content">Skip to content</a>
        <input type="checkbox" id="staticphp_site_nav_toggle">
        <input type="checkbox" id="staticphp_docs_nav_toggle">

        <header class="small">
            <div class="container">
                <nav>
                    <a href="/namegenerator/"--- if( staticphp_nav_item == "namegenerator" ) --- class="current"--- endif --->Name Generator</a>
                    <a href="https://github.com/DAH5/StaticPHP" target="_blank">GitHub</a>
                    <a href="https://gitlab.com/DAH5/StaticPHP" target="_blank">GitLab</a>
                </nav>
            </div>
        </header>

        <header class="main">
            <div class="container">
                <div class="brand"><a href="/" aria-label="StaticPHP home"><span class="brand-mark" aria-hidden="true">&lt;? </span><span class="static">Static</span><span class="php">PHP</span></a><button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">Menu</button></div>

                <nav id="site-navigation" aria-label="Main navigation">
                    <a href="/features/"--- if( staticphp_nav_item == "features" ) --- class="current"--- endif --->Features</a>
                    <a href="/blog/"--- if( staticphp_nav_item == "blog" ) --- class="current"--- endif --->Blog</a>
                    <a href="/docs/Getting-Started/"--- if( docs_nav_item ) --- class="current"--- endif --->Docs</a>
                </nav>

                <nav class="buttons">
                    <a href="/download/" class="button secondary">Download</a>
                    <a href="/docs/Getting-Started/" class="button primary">Getting Started</a>
                </nav>
            </div>
        </header>

        <div id="content" tabindex="-1">
        --- if( docs_nav_item ) ---
        <section class="doc">
            <div class="container">
                <div class="mobile-nav-header">
                    <button class="docs-toggle" type="button" aria-controls="docs-navigation" aria-expanded="false">Browse docs</button>

                    <p><b><a href="/docs/Getting-Started/">Documentation</a></b></p>

                    <div class="nothing">&nbsp;</div>
                </div>

                <nav id="docs-navigation" aria-label="Documentation">
                    <span class="nav-caption">THE DOCUMENTATION</span>
                    <a href="/docs/Getting-Started/"--- if( docs_nav_item == "getting-started" ) --- class="current"--- endif --->Getting Started</a>
                    <a href="/docs/MetaData/"--- if( docs_nav_item == "metadata" ) --- class="current"--- endif --->MetaData</a>
                    <a href="/docs/Functional-Blocks/"--- if( docs_nav_item == "functional-blocks" ) --- class="current"--- endif --->Functional Blocks</a>
                    <a href="/docs/Customisation/"--- if( docs_nav_item == "customisation" ) --- class="current"--- endif --->Customisation</a>
                    <a href="/docs/HTML-Files/"--- if( docs_nav_item == "html-files" ) --- class="current"--- endif --->HTML Files</a>
                    <a href="/docs/PHP-Files/"--- if( docs_nav_item == "php-files" ) --- class="current"--- endif --->PHP Files</a>
                    <a href="/docs/Markdown-Files/"--- if( docs_nav_item == "markdown-files" ) --- class="current"--- endif --->Markdown Files</a>
                    <a href="/docs/Redirections/"--- if( docs_nav_item == "redirections" ) --- class="current"--- endif --->Redirections</a>
                    <a href="/docs/Remote-Content/"--- if( docs_nav_item == "remote-content" ) --- class="current"--- endif --->Remote Content</a>
                    <a href="/docs/Testing/"--- if( docs_nav_item == "testing" ) --- class="current"--- endif --->Testing</a>
                </nav>

                <main>
        --- endif ---

        --- if( staticphp_nav_item == "blog" ) ---
        <section class="hero">
            <div class="container">
                <div class="heading"><a href="/blog">Blog</a></div>
                <div class="text">News, Updates, Tutorials, and More</div>
            </div>
        </section>
        --- endif ---

        --- if( archive-page ) ---
        <section class="blog-archive">
            <div class="container">
        --- endif ---

        --- if( author ) ---Author: --- metadata.author ------ endif ---
        
        --- if( year ) ---<a href="/blog/--- metadata.year ---/">--- metadata.year ---</a>--- endif ---
        --- if( month ) --- / <a href="/blog/--- metadata.year ---/--- metadata.month ---/">--- metadata.month ---</a>--- endif ---
        --- if( day ) --- / <a href="/blog/--- metadata.year ---/--- metadata.month ---/--- metadata.day ---/">--- metadata.day ---</a>--- endif ---
        
        --- if( archive-page ) ---
            </div>
        </section>
        --- endif ---

        --- if( post-title ) ---
        <section class="posts">
            <div class="container">
                <div class="post standalone">
                    <div class="post-title">--- metadata.post-title ---</div>
                    <div class="post-meta">Posted by <a href="/blog/author/--- metadata.post-author-slug ---">--- metadata.post-author-name ---</a> on <a href="/blog/--- metadata.post-year ---/">--- metadata.post-year ---</a>/<a href="/blog/--- metadata.post-year ---/--- metadata.post-month ---/">--- metadata.post-month ---</a>/<a href="/blog/--- metadata.post-year ---/--- metadata.post-month ---/--- metadata.post-day ---/">--- metadata.post-day ---</a> at --- metadata.post-time ---.</div>
        --- endif ---
        
        {{ content }}

        --- if( post-title ) ---
                </div>
            </div>
        </section>
        --- endif ---

        --- if( docs_nav_item ) ---
                </main>
            </div>
        </section>
        --- endif ---

        </div>
        <footer>
            <div class="container">
                <div class="footer-brand"><a href="/">&lt;? StaticPHP</a><p>A little PHP. A whole lot of possibility.</p>
                <div class="theme-control"><label for="theme-preference">Appearance</label><select id="theme-preference"><option value="system">System</option><option value="light">Light</option><option value="dark">Dark</option></select></div></div>
                <div><p>Made by <a href="https://www.davidhunter.scot" target="_blank" rel="noopener">David Hunter</a> · A <a href="https://www.dah5.me.uk" target="_blank" rel="noopener">DAH5</a> project.</p>
                <p>This website runs on StaticPHP. View its source on <a href="https://github.com/DAH5/StaticPHP-Website" target="_blank" rel="noopener">GitHub</a> or <a href="https://gitlab.com/DAH5/StaticPHP-Website" target="_blank" rel="noopener">GitLab</a>.</p></div>
            </div>
        </footer>

        --- loop( metadata = "javascript_urls" ) ---
        <script type="text/javascript" src="--- loop.item ---"></script>
        --- endloop ---
        <script src="/assets/javascripts/site.--- StaticPHP.BuildID ---.min.js"></script>
    </body>
</html>