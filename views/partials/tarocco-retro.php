<?php
/** Il retro di una carta: disegnato qui, nello stile del portale. */
?>
<svg class="tarocco-retro" viewBox="0 0 300 515" role="img" aria-label="Il retro di una carta" xmlns="http://www.w3.org/2000/svg">
  <rect x="3" y="3" width="294" height="509" rx="14" class="tr-fondo"/>
  <rect x="16" y="16" width="268" height="483" rx="8" class="tr-cornice"/>
  <rect x="24" y="24" width="252" height="467" rx="5" class="tr-cornice tr-sottile"/>
  <?php for ($i = 0; $i < 60; $i++): $x = 36 + (($i * 97) % 228); $y = 40 + (($i * 151) % 432); $r = ($i % 7 === 0) ? 1.8 : 0.9; ?>
    <circle cx="<?= $x ?>" cy="<?= $y ?>" r="<?= $r ?>" class="tr-stella"/>
  <?php endfor; ?>
  <circle cx="150" cy="257" r="62" class="tr-cornice"/>
  <circle cx="150" cy="257" r="48" class="tr-cornice tr-sottile"/>
  <?php for ($i = 0; $i < 12; $i++): $a = deg2rad($i * 30); ?>
    <line x1="<?= round(150 + 48 * cos($a), 1) ?>" y1="<?= round(257 + 48 * sin($a), 1) ?>"
          x2="<?= round(150 + 62 * cos($a), 1) ?>" y2="<?= round(257 + 62 * sin($a), 1) ?>" class="tr-cornice tr-sottile"/>
  <?php endfor; ?>
  <path d="M150 222 l9 26 27 0 -22 16 8 26 -22 -16 -22 16 8 -26 -22 -16 27 0z" class="tr-astro"/>
</svg>
