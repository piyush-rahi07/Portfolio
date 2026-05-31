<?php
require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;
use App\Models\BlogPost;

Setting::updateOrCreate(['key' => 'about_text'], ['value' => 'I am a BCA student at Silver Oak University, Ahmedabad, graduating in 2026. I am passionate about software and web development and enjoy building real-world projects with modern technologies.']);

BlogPost::where('slug', 'laravel-portfolio-best-practices')->update(['published_at' => '2026-05-27 00:00:00']);

echo "OK\n";
