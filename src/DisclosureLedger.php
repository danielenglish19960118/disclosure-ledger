<?php
declare(strict_types=1);
namespace DanielVerse\DisclosureLedger;
final class DisclosureLedger {
private array $records = [];
public function record(string $assetId, string $provider, string $status, string $date): array {
$prev = $this->records ? end($this->records)['hash'] : 'GENESIS';
$r = ['asset_id' => $assetId, 'provider' => $provider, 'status' => $status, 'date' => $date, 'prev' => $prev];
$r['hash'] = hash('sha256', json_encode($r, JSON_UNESCAPED_SLASHES));
$this->records[] = $r;
return $r;
}
public function verify(): bool {
$prev = 'GENESIS';
foreach ($this->records as $r) {
if ($r['prev'] !== $prev) return false;
$h = $r['hash'];
unset($r['hash']);
if (hash('sha256', json_encode($r, JSON_UNESCAPED_SLASHES)) !== $h) return false;
$prev = $h;
}
return true;
}
public function exportJson(): string {
return json_encode($this->records, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
}
