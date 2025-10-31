<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('plans')->insert([
            [
                'name' => 'Basic',
                'price' => 10.00,
                'features' => json_encode([
                    'Storage' => '10GB',
                    'Users' => '1 User',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Standard',
                'price' => 25.00,
                'features' => json_encode([
                    'Storage' => '50GB',
                    'Support' => 'Email & Chat Support',
                    'Users' => 'Up to 5 Users',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium',
                'price' => 50.00,
                'features' => json_encode([
                    'Storage' => '200GB',
                    'Support' => 'Priority Support',
                    'Daily reports' => '',
                    'Users' => 'Unlimited Users',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('plans')->whereIn('name', ['Basic', 'Standard', 'Premium'])->delete();
    }
};
