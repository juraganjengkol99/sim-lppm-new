<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProposalPenelitian;
use App\Models\ReviewerPenugasan;

$id_proposal = 3; // Proposal ID from check_status.php

$p = ProposalPenelitian::find($id_proposal);
if ($p) {
    $p->status = 'DIREVIEW';
    $p->save();
    
    ReviewerPenugasan::where('id_proposal', $id_proposal)->update(['status' => 'BELUM']);
    echo "Successfully reset status for Proposal ID $id_proposal and its Reviewers.\n";
} else {
    echo "Proposal not found.\n";
}
