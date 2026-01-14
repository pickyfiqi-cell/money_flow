<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo users
        $user1 = User::create([
            'name' => 'Admin User',
            'email' => 'admin@moneyflow.com',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
        ]);

        $user3 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Seed transactions for each user
        $this->call([
            TransactionSeeder::class,
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('📧 Login credentials:');
        $this->command->info('   Email: admin@moneyflow.com | Password: password123');
        $this->command->info('   Email: john@example.com | Password: password123');
        $this->command->info('   Email: jane@example.com | Password: password123');
    }
}
