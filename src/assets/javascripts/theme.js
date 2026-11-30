(function () {
    var preference = 'system';
    try { preference = localStorage.getItem('staticphp-theme') || 'system'; } catch (error) {}
    if (preference !== 'light' && preference !== 'dark') preference = 'system';
    document.documentElement.dataset.theme = preference;
})();
