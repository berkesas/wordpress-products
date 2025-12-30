<?php
// Load all shortcode files
foreach (glob(__DIR__ . "/*.php") as $file) {
    if (basename($file) !== 'index.php') {
        require $file;
    }
}