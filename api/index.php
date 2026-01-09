<?php

// Simple shim so Vercel's PHP builder can find a function entrypoint.
// This forwards requests to the Laravel `public/index.php` front controller.

chdir(__DIR__ . '/..');

require __DIR__ . '/../public/index.php';
