<?php

use App\Models\User;

$user = User::first();
if ($user) {
    $user->first_name = ['en' => 'Mahmoud', 'ar' => 'محمود'];
    $user->last_name = ['en' => 'Developer', 'ar' => 'المطور'];
    $user->title = ['en' => 'Senior Software Engineer', 'ar' => 'مهندس برمجيات أول'];
    $user->bio = ['en' => 'Passionate developer.', 'ar' => 'مطور شغوف.'];
    $user->location = ['en' => 'Cairo, Egypt', 'ar' => 'القاهرة، مصر'];
    $user->save();
    echo "User updated with bilingual data.\n";
} else {
    echo "No user found.\n";
}
