<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class ApproveExistingUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = User::where('is_approved', false)->update(['is_approved' => true]);
        
        $this->command->info("Successfully approved {$count} existing users.");
    }
} 