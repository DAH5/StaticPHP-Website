---
layout: src/_includes/layout-2025-09.php
staticphp_nav_item: home
javascript_urls:
- /assets/javascripts/anti-email-harvesting.--- StaticPHP.BuildID ---.min.js
---

<main>
<section class="home-hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">THE STATIC SITE GENERATOR, WRITTEN IN PHP</p>
            <h1>Your PHP.<br>Your ideas.<br><span>A simpler website.</span></h1>
            <p class="intro">Turn the code you love into a fast, static website. Write PHP, HTML or Markdown. Let StaticPHP take it from there.</p>
            <div class="actions"><a class="button primary" href="/docs/Getting-Started/">Start building</a><a class="button secondary" href="/download/">Download StaticPHP</a></div>
            <p class="hero-note">Made by David Hunter. Built for the joy of making things.</p>
        </div>
        <div class="workbench" aria-label="Example of PHP source becoming a static HTML page">
            <div class="editor-bar"><span class="window-dots" aria-hidden="true">● ● ●</span><span>hello, static world.</span><span class="php-pill">PHP</span></div>
            <div class="file-tab">src/index.php</div>
            <pre class="example-code"><code><span class="code-purple">&lt;?php</span>
<span class="code-comment">// A little PHP goes a long way.</span>
<span class="code-blue">$message</span> = <span class="code-green">'Hello, static world.'</span>;
<span class="code-purple">?&gt;</span>

&lt;<span class="code-red">h1</span>&gt;<span class="code-purple">&lt;?=</span> <span class="code-blue">$message</span> <span class="code-purple">?&gt;</span>&lt;/<span class="code-red">h1</span>&gt;
&lt;<span class="code-red">p</span>&gt;Made with a little PHP.&lt;/<span class="code-red">p</span>&gt;</code></pre>
            <div class="terminal-line"><span>$</span> php StaticPHP-Launcher.php</div>
            <div class="output-preview"><div class="output-label"><span>public/index.html</span><span>STATIC HTML</span></div><h2>Hello, static world.</h2><p>Made with a little PHP.</p></div>
            <div class="editor-bottom">PHP in. Static files out. That's it.</div>
        </div>
    </div>
</section>
<div class="format-strip"><div class="container"><span>FAMILIAR INGREDIENTS. FRESH POSSIBILITIES.</span><div>PHP <i>+</i> HTML <i>+</i> Markdown <i>=</i> <strong>Your next website</strong></div></div></div>
<section class="possibilities">
    <div class="container">
        <div class="section-intro"><div><p class="eyebrow">LESS FRICTION. MORE CREATING.</p><h2>Keep the good parts.<br>Make the rest static.</h2></div><p>Your own files, your own workflow, your own website. A small tool with plenty of room for your ideas.</p></div>
        <div class="benefit-grid">
            <article><span class="feature-symbol" aria-hidden="true">&lt;?&gt;</span><h3>Feels like home</h3><p>Use PHP and HTML you already know, with Markdown when you just want to write.</p><a href="/docs/PHP-Files/">Working with PHP</a></article>
            <article><span class="feature-symbol" aria-hidden="true">{ }</span><h3>Simple, with superpowers</h3><p>Reusable layouts, metadata and functional blocks give your site structure without getting in the way.</p><a href="/features/">Explore the features</a></article>
            <article><span class="feature-symbol" aria-hidden="true">.html</span><h3>Ready for the web</h3><p>Generate static files, with friendly URLs and optional minification. Then deploy them to your server.</p><a href="/docs/Customisation/">Make it your own</a></article>
        </div>
    </div>
</section>
<section class="workflow"><div class="container workflow-grid"><div><p class="eyebrow">FROM IDEA TO INDEX.HTML</p><h2>A refreshingly<br>short workflow.</h2><p>No mystery. Just source files becoming a website.</p><a class="text-link" href="/docs/Getting-Started/">Read the getting started guide</a></div><div class="steps"><article><code>src/</code><div><h3>Make something yours</h3><p>Add your pages, layouts and assets to the source directory.</p></div></article><article><code>php</code><div><h3>Run the launcher</h3><p>StaticPHP processes your source, fetches remote content and generates the site.</p></div></article><article><code>public/</code><div><h3>Put it out into the world</h3><p>Upload the generated files to your host. Keep editing in src; public is rebuilt each time.</p></div></article></div></div></section>
<section class="personal"><div class="container personal-grid"><div class="maker-mark" aria-hidden="true">&lt;?php<br><span>// made with care</span></div><div><p class="eyebrow">A PERSONAL PROJECT. AN OPEN INVITATION.</p><h2>Hi, I'm David.</h2><p>StaticPHP is my static site generator, and this website is built with it. Even the documentation starts as remote Markdown and becomes part of the site.</p><p>Have a feature idea, spotted a bug, or built something with StaticPHP? I'd love to hear from you.</p><p class="contact-line"><span class="email-address">contact [at] staticphp [dot] com</span><a href="/blog/">Notes from the project</a></p></div></div></section>
</main>
