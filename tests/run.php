<?php
require __DIR__ . '/../src/DisclosureLedger.php';
use DanielVerse\DisclosureLedger\DisclosureLedger;
$l = new DisclosureLedger();
$l->record('post-1', 'ExampleAI', 'ai-generated', '2026-12-25');
if (!$l->verify()) { exit(1); }
echo "packagist ok\n";
