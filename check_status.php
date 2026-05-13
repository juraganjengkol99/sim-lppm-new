<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProposalPenelitian;
use App\Models\ReviewerPenugasan;

$proposals = ProposalPenelitian::with('reviewerPenugasan')->where('status', '!=', 'DRAFT')->get();

foreach ($proposals as $p) {
    echo "ID: {$p->id_proposal} | Judul: " . substr($p->judul, 0, 50) . "... | Status: {$p->status}\n";
    foreach ($p->reviewerPenugasan as $t) {
        echo "  -> Penugasan ID: {$t->id_penugasan} | Status: {$t->status}\n";
    }
}
