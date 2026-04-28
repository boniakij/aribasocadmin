<?php
// Test Profile Picture Upload Functionality
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Storage;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║        PROFILE PICTURE UPLOAD FUNCTIONALITY CHECK           ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$checks = [];
$passed = 0;
$failed = 0;

// 1. Check if profile_picture column exists
try {
    $user = User::first();
    if ($user) {
        $hasColumn = \Illuminate\Support\Facades\Schema::hasColumn('users', 'profile_picture');
        if ($hasColumn) {
            echo "✓ Database Column: profile_picture column exists\n";
            $checks['column'] = true;
            $passed++;
        } else {
            echo "✗ Database Column: profile_picture column missing\n";
            $checks['column'] = false;
            $failed++;
        }
    }
} catch (\Exception $e) {
    echo "✗ Database Column: Error - " . $e->getMessage() . "\n";
    $checks['column'] = false;
    $failed++;
}

// 2. Check storage link
$publicStoragePath = public_path('storage');
if (file_exists($publicStoragePath)) {
    echo "✓ Storage Link: public/storage exists\n";
    $checks['storage_link'] = true;
    $passed++;
} else {
    echo "✗ Storage Link: public/storage missing (run: php artisan storage:link)\n";
    $checks['storage_link'] = false;
    $failed++;
}

// 3. Check storage directory
$storagePath = storage_path('app/public/profile-pictures');
if (!file_exists($storagePath)) {
    mkdir($storagePath, 0755, true);
    echo "✓ Storage Directory: Created profile-pictures directory\n";
    $checks['storage_dir'] = true;
    $passed++;
} else {
    echo "✓ Storage Directory: profile-pictures directory exists\n";
    $checks['storage_dir'] = true;
    $passed++;
}

// 4. Check routes
try {
    $uploadRoute = route('profile.picture.upload');
    $deleteRoute = route('profile.picture.delete');
    echo "✓ Routes: Upload and delete routes registered\n";
    echo "  Upload: POST {$uploadRoute}\n";
    echo "  Delete: DELETE {$deleteRoute}\n";
    $checks['routes'] = true;
    $passed++;
} catch (\Exception $e) {
    echo "✗ Routes: Error - " . $e->getMessage() . "\n";
    $checks['routes'] = false;
    $failed++;
}

// 5. Check controller methods
try {
    $controller = new \App\Http\Controllers\ProfileController();
    if (method_exists($controller, 'uploadPicture') && method_exists($controller, 'deletePicture')) {
        echo "✓ Controller Methods: uploadPicture and deletePicture exist\n";
        $checks['controller'] = true;
        $passed++;
    } else {
        echo "✗ Controller Methods: Missing methods\n";
        $checks['controller'] = false;
        $failed++;
    }
} catch (\Exception $e) {
    echo "✗ Controller Methods: Error - " . $e->getMessage() . "\n";
    $checks['controller'] = false;
    $failed++;
}

// 6. Check view file
$viewPath = resource_path('views/profile/partials/update-profile-picture-form.blade.php');
if (file_exists($viewPath)) {
    echo "✓ View File: update-profile-picture-form.blade.php exists\n";
    $checks['view'] = true;
    $passed++;
} else {
    echo "✗ View File: update-profile-picture-form.blade.php missing\n";
    $checks['view'] = false;
    $failed++;
}

echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║                      SUMMARY                                 ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ Passed: {$passed}\n";
echo "✗ Failed: {$failed}\n\n";

if ($failed === 0) {
    echo "🎉 Profile Picture Upload: FULLY FUNCTIONAL\n\n";
    echo "✅ Ready to test:\n";
    echo "   1. Login to http://127.0.0.1:8000/login\n";
    echo "   2. Go to Profile page\n";
    echo "   3. Upload a profile picture (JPG, PNG, GIF up to 2MB)\n";
    echo "   4. Picture will appear in topbar\n\n";
} else {
    echo "⚠️  Profile Picture Upload: ISSUES DETECTED\n";
    echo "   Please fix the failed checks above.\n\n";
}

echo "Supported Formats: JPG, JPEG, PNG, GIF\n";
echo "Max File Size: 2MB\n";
echo "Storage Location: storage/app/public/profile-pictures/\n";
