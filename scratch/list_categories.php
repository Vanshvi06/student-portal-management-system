<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;

try {
    $categories = Category::all();
    if ($categories->isEmpty()) {
        echo "No categories found.\n";
    } else {
        foreach ($categories as $cat) {
            echo "ID: {$cat->id}, Name: {$cat->name}\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
