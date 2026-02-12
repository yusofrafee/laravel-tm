<?php
// Script to check if users exist
$users = \App\Models\User::all(['id', 'email', 'user_type', 'first_name']);
foreach ($users as $user) {
    echo "User ID: {$user->id}, Email: {$user->email}, Type: {$user->user_type}, Name: {$user->first_name}\n";
}
if ($users->isEmpty()) {
    echo "No users found.\n";
}
