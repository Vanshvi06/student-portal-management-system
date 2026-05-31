<?php

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

// In a real Laravel app, we'd run this via tinker or a command.
// We'll just create a tiny helper to run this one time logic.

$uname = 'vanshvi05';
$user = User::where('uname', $uname)->first();

if ($user) {
    echo "Found user with ID: " . $user->id . "\n";
    
    // Ensure student record exists
    $student = Student::firstOrCreate(
        ['fr_user_id' => $user->id],
        [
            'name' => 'vanshvi ghori',
            'email' => 'vanshu05@gmail.com',
            'contact' => '7359139659',
            'address' => 'india',
            'image' => 'vanshvi_avatar.png'
        ]
    );

    // Update if already existed
    if ($student->wasRecentlyCreated === false) {
        $student->update([
            'name' => 'vanshvi ghori',
            'email' => 'vanshu05@gmail.com',
            'contact' => '7359139659',
            'address' => 'india',
            'image' => 'vanshvi_avatar.png'
        ]);
        echo "Updated existing student record.\n";
    } else {
        echo "Created new student record.\n";
    }
} else {
    echo "User $uname not found!\n";
}
