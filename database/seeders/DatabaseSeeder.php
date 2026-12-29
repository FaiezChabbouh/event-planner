<?php

namespace Database\Seeders;
use App\Models\{User, Category, Event};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Comptes de démonstration (usage local uniquement)
    public function run(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password']);
        $admin->forceFill(['role' => 'admin'])->save();
        User::create(['name' => 'Utilisateur', 'email' => 'user@example.com', 'password' => 'password']);
        $cat = Category::create(['name' => 'Conférence']);
        $e = new Event(['title' => 'Journée Cybersécurité', 'description' => 'Événement de démonstration.',
            'start_date' => now()->addWeek(), 'end_date' => now()->addWeek()->addHours(3),
            'capacity' => 30, 'price' => 0, 'category_id' => $cat->id]);
        $admin->events()->save($e);
    }
}
