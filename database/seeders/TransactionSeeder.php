<?php

namespace Database\Seeders;

use App\Models\TransactionModel;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $incomeDescriptions = [
            'Salary Payment',
            'Freelance Project',
            'Investment Return',
            'Bonus',
            'Side Hustle Income',
            'Dividend Payment',
            'Refund',
            'Gift Money',
            'Commission',
            'Rental Income',
        ];

        $expenseDescriptions = [
            'Grocery Shopping',
            'Restaurant Bill',
            'Electricity Bill',
            'Internet Subscription',
            'Transportation',
            'Medical Expenses',
            'Shopping',
            'Entertainment',
            'Gym Membership',
            'Phone Bill',
            'Rent Payment',
            'Insurance Premium',
            'Car Maintenance',
            'Coffee Shop',
            'Online Shopping',
        ];

        foreach ($users as $user) {
            // Create 15-25 random transactions per user
            $transactionCount = rand(15, 25);

            for ($i = 0; $i < $transactionCount; $i++) {
                $type = rand(0, 100) > 40 ? 'expense' : 'income'; // 60% expense, 40% income
                
                if ($type === 'income') {
                    $amount = rand(500000, 10000000); // 500k - 10jt
                    $description = $incomeDescriptions[array_rand($incomeDescriptions)];
                } else {
                    $amount = rand(50000, 2000000); // 50k - 2jt
                    $description = $expenseDescriptions[array_rand($expenseDescriptions)];
                }

                TransactionModel::create([
                    'id_user' => $user->id,
                    'transaction_type' => $type,
                    'amount' => $amount,
                    'description' => $description,
                    'created_at' => now()->subDays(rand(0, 60))->subHours(rand(0, 23)),
                ]);
            }
        }

        $this->command->info('✅ Transactions seeded successfully!');
    }
}
