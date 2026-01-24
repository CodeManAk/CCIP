<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;

$case = App\Models\Cases::first();
if (!$case) {
    echo "NO_CASE\n";
    exit(1);
}

$req = Request::create('/', 'POST', [
    'case_id' => $case->id,
    'judgment_date' => date('Y-m-d'),
    'title' => 'Automated Title',
    'summary' => 'Automated summary',
    'judge_name' => 'Hon. Test'
]);

$controller = new App\Http\Controllers\Admin\JudgmentController();
try {
    $controller->store($req);
    $j = App\Models\Judgment::latest()->first();
    if ($j) {
        echo "CREATED_JUDGMENT_ID:" . $j->id . "\n";
        echo "FILE_PATH:" . ($j->file_path ?? 'none') . "\n";
        echo "DB_ROW:\n";
        print_r($j->toArray());
        $full = storage_path('app/public/' . ($j->file_path ?? ''));
        echo "FILE_EXISTS:" . (file_exists($full) ? 'yes' : 'no') . "\n";
    } else {
        echo "NO_JUDGMENT_FOUND\n";
    }
} catch (Exception $e) {
    echo "ERROR:" . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}


