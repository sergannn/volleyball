<?php

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return view('admin', [
        'supabaseUrl' => Config::get('services.supabase.url'),
        'supabaseAnonKey' => Config::get('services.supabase.anon_key'),
        'tables' => [
            ['name' => 'profiles', 'label' => 'Profiles', 'keys' => ['id'], 'orderBy' => 'updated_at'],
            ['name' => 'teams', 'label' => 'Teams', 'keys' => ['id'], 'orderBy' => 'created_at'],
            ['name' => 'team_members', 'label' => 'Team Members', 'keys' => ['team_id', 'user_id'], 'orderBy' => 'joined_at'],
            ['name' => 'team_invitations', 'label' => 'Team Invitations', 'keys' => ['id'], 'orderBy' => 'created_at'],
            ['name' => 'notifications', 'label' => 'Notifications', 'keys' => ['id'], 'orderBy' => 'created_at'],
            ['name' => 'password_history', 'label' => 'Password History', 'keys' => ['id'], 'orderBy' => 'created_at'],
        ],
    ]);
});
