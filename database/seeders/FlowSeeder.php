<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Swipe;
use App\Models\UserMatch;
use App\Models\Message;
use App\Models\Report;
use Illuminate\Support\Str;

class FlowSeeder extends Seeder
{
    public function run(): void
    {
        // Create 3 users: alice, bob, charlie
        User::factory()->create(["email" => "alice@example.com", "name" => "Alice"]);
        User::factory()->create(["email" => "bob@example.com", "name" => "Bob"]);
        User::factory()->create(["email" => "charlie@example.com", "name" => "Charlie"]);
    }
}
