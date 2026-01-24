<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;

$j = App\Models\Judgment::latest()->first();
if (!$j) {
    echo "NO_JUDGMENT\n";
    exit(1);
}

$req = Request::create('/', 'POST', [
    'case_id' => $j->case_id,
    'judgment_date' => date('Y-m-d'),
    'title' => 'Automated Updated Title',
    'summary' => 'Updated summary',
    'judge_name' => 'Hon. Updated'
]);
// spoof method
$req->setMethod('PUT');

$controller = new App\Http\Controllers\Admin\JudgmentController();
try {
    $controller->update($req, $j->id);
    $j2 = App\Models\Judgment::find($j->id);
    echo "UPDATED_JUDGMENT_ID:" . $j2->id . "\n";
    print_r($j2->toArray());
} catch (Exception $e) {
    echo "ERROR:" . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
