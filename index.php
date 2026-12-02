<?php

use Composer\Semver\Semver;
use Kirby\Cms\App as Kirby;

// Validate Kirby version
if (Semver::satisfies(Kirby::version() ?? '0.0.0', '~6.0') === false) {
  throw new Exception('The reload on save plugin requires Kirby 6');
}

Kirby::plugin('junohamburg/reload-on-save', [
  'options' => [
    'active' => false
  ],
  'snippets' => [
    'reload-on-save/client' => __DIR__ . '/snippets/client.php',
  ],
  'hooks' => [
    'page.render:after' => function ($contentType, $data, $html, $page) {
      if ($contentType === 'html') {
        $html = str_replace('</head>', snippet('reload-on-save/client', [], true) . '</head>', $html);
      }

      return $html;
    }
  ]
]);
