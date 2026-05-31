<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Post;

$posts = Post::where('fr_category_id', 7)->get();
if ($posts->isEmpty()) {
    echo "No posts found for category ID 7 (gk).\n";
} else {
    foreach ($posts as $p) {
        echo "ID: {$p->id}, Title: {$p->title}\n";
    }
}
