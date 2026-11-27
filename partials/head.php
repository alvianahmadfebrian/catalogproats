<?php // filename: partials/head.php
/**
 * Partial <head> — memuat tema & CSS variables.
 * Tiket: WA-657428
 */
$theme = require __DIR__ . '/../config/theme.php';
$c     = $theme['colors'];
$ver   = $theme['version'];
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog Alat Musik — Proats Music Center</title>

<!-- Inject warna tema sebagai CSS variables (sumber tunggal: config/theme.php) -->
<style>
:root {
  --color-primary:       <?= htmlspecialchars($c['primary'], ENT_QUOTES) ?>;
  --color-primary-dark:  <?= htmlspecialchars($c['primary_dark'], ENT_QUOTES) ?>;
  --color-primary-light: <?= htmlspecialchars($c['primary_light'], ENT_QUOTES) ?>;
  --color-primary-soft:  <?= htmlspecialchars($c['primary_soft'], ENT_QUOTES) ?>;
  --color-on-primary:    <?= htmlspecialchars($c['on_primary'], ENT_QUOTES) ?>;
  --color-topbar-bg:     <?= htmlspecialchars($c['topbar_bg'], ENT_QUOTES) ?>;
  --color-topbar-text:   <?= htmlspecialchars($c['topbar_text'], ENT_QUOTES) ?>;
  --color-surface:       <?= htmlspecialchars($c['surface'], ENT_QUOTES) ?>;
  --color-border:        <?= htmlspecialchars($c['border'], ENT_QUOTES) ?>;
  --color-text:          <?= htmlspecialchars($c['text'], ENT_QUOTES) ?>;
  --color-text-muted:    <?= htmlspecialchars($c['text_muted'], ENT_QUOTES) ?>;
}
</style>

<!-- Tema utama (nama file dipertahankan agar tidak memutus referensi lama) -->
<link rel="stylesheet" href="assets/css/theme-darkblue.css?v=<?= urlencode($ver) ?>">
