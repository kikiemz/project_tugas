<?php
// Entry point Vercel Serverless Function (runtime komunitas vercel-php).
// Filesystem Vercel read-only kecuali /tmp, jadi session disimpan di /tmp.
if (is_writable('/tmp')) {
    ini_set('session.save_path', '/tmp');
}
require dirname(__DIR__) . '/public/index.php';
