<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'User One',
            'email' => 'user@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user'
        ]);

        Task::create([
            'title' => 'Complete API Task',
            'description' => 'Company assignment',
            'status' => 'Pending',
            'priority' => 'High',
            'due_date' => now()->addDays(5),
            'assigned_to' => 1
        ]);
    }
}