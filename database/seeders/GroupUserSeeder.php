<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Group;
use App\Models\User;

class GroupUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $family = Group::firstOrCreate(['name' => 'Family']);

        $family->users()->attach($user->id);
    }
}
