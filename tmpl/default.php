<?php
defined('_JEXEC') or die;

use Joomla\CMS\Uri\Uri;

$imgBase = Uri::root(true) . '/modules/mod_cfdbadge/images/';
?>
<a class="cfd-badge" href="<?php echo $linkUrl; ?>" target="<?php echo $linkTarget; ?>"<?php echo $linkTarget === '_blank' ? ' rel="noopener noreferrer"' : ''; ?> style="width:<?php echo $badgeWidth; ?>px" aria-label="<?php echo $altText; ?>">
    <span class="cfd-badge__fishlayer">
        <img class="cfd-badge__fish" src="<?php echo $imgBase; ?>cf-fish-logo.svg" alt="<?php echo $altText; ?>" width="990" height="500">
        <span class="cfd-badge__eyelid" aria-hidden="true"></span>
    </span>
    <img class="cfd-badge__text" src="<?php echo $imgBase; ?>cf-fish-logo-text.svg" alt="" width="1000" height="218">
</a>
<style>
.cfd-badge{aspect-ratio: 990/500; display: block; margin: 0 auto; position: relative;}
.cfd-badge__fishlayer{inset: 0; position: absolute; transition: opacity .35s ease;}
.cfd-badge__fishlayer img{height: 100%; left: 0; object-fit: contain; position: absolute; top: 0; width: 100%;}
.cfd-badge__eyelid{background: #000; border-radius: 50%; height: 16%; left: 23.8%; position: absolute; top: 46.1%; transform: translate(-50%, -50%) scaleY(0); transform-origin: center; transition: transform .12s ease-in-out; width: 8.2%;}
.cfd-badge__eyelid.cfd-wink{transform: translate(-50%, -50%) scaleY(1);}
.cfd-badge__text{height: 100%; left: 0; object-fit: contain; opacity: 0; position: absolute; top: 0; transition: opacity .35s ease; width: 100%;}
.cfd-badge:hover .cfd-badge__fishlayer, .cfd-badge:focus-visible .cfd-badge__fishlayer{opacity: 0;}
.cfd-badge:hover .cfd-badge__text, .cfd-badge:focus-visible .cfd-badge__text{opacity: 1;}
@media (prefers-reduced-motion: reduce) {
    .cfd-badge__fishlayer, .cfd-badge__text {
        transition: none;
    }
    .cfd-badge__eyelid {
        display: none;
    }
}
</style>
<?php if ($customCss !== '') : ?>
<style><?php echo $customCss; ?></style>
<?php endif; ?>
<script>
(function () {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    function scheduleWink(el) {
        var delay = 3000 + Math.random() * 5000;
        window.setTimeout(function () {
            el.classList.add('cfd-wink');
            window.setTimeout(function () {
                el.classList.remove('cfd-wink');
                scheduleWink(el);
            }, 160);
        }, delay);
    }
    document.querySelectorAll('.cfd-badge__eyelid').forEach(scheduleWink);
})();
</script>
