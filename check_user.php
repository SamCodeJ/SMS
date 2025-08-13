<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "Checking user we@school.com...\n";

$user = User::where('email', 'we@school.com')->first();

if ($user) {
    echo "User found:\n";
    echo "- Name: " . $user->name . "\n";
    echo "- Email: " . $user->email . "\n";
    echo "- Role: " . ($user->role->slug ?? 'No role') . "\n";
    echo "- School ID: " . ($user->school_id ?? 'No school') . "\n";
    
    if ($user->teacher) {
        echo "- Teacher: Yes\n";
        echo "- Employee ID: " . $user->teacher->employee_id . "\n";
        echo "- Qualification: " . $user->teacher->qualification . "\n";
    } else {
        echo "- Teacher: No\n";
    }
} else {
    echo "User not found!\n";
} 