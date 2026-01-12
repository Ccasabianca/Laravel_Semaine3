<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{

    public function run(): void
    {
        $user = User::where('email', 'test@example.com')->first();


        Order::create([
            'user_id' => $user->id,
            'status'  => 'paid',
            'amount'  => 50.00,
        ]);
    }
}
