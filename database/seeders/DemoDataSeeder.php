<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем обычного пользователя
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User', 
                'password' => Hash::make('password'), 
                'role' => 'user'
            ]
        );

        // Создаем пост для этого пользователя
        Post::updateOrCreate(
            [
                'title' => 'Мой пост', 
                'user_id' => $user->id
            ],
            [
                'body' => 'Текст поста обычного пользователя.'
            ]
        );

        // Создаем второго пользователя и чужой пост
        $other = User::factory()->create([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);
        
        Post::factory()->create(['user_id' => $other->id]);
    }
}