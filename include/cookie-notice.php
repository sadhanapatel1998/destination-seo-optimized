<!-- cookie notice -->
<div class="cookie-notice" id="cookie-notice" role="dialog" aria-label="Cookie notice">
    <span>This website uses cookies (for example through the embedded Google Map) to work properly. See our <a href="<?= $BASE ?>/privacy-policy">Privacy Policy</a>.</span>
    <button type="button" id="cookie-accept">OK</button>
</div>
<script>
(function () {
    var box = document.getElementById('cookie-notice');
    if (!box) { return; }
    var accepted = false;
    try { accepted = window.localStorage.getItem('dvp_cookie_ok') === '1'; } catch (e) {}
    if (!accepted) { box.className += ' show'; }
    document.getElementById('cookie-accept').addEventListener('click', function () {
        try { window.localStorage.setItem('dvp_cookie_ok', '1'); } catch (e) {}
        box.className = 'cookie-notice';
    });
})();
</script>
