<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\postJson;
use function Pest\Laravel\getJson;
use App\Models\User;

uses(RefreshDatabase::class);

it('can register and login a user', function () {
    $register = postJson('/api/register', [
        'name' => 'Flow User',
        'email' => 'flow@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $register->assertCreated();
    $register->assertJsonStructure(['user', 'token']);

    $login = postJson('/api/login', [
        'email' => 'flow@example.com',
        'password' => 'password',
    ]);

    $login->assertSuccessful();
    $login->assertJsonStructure(['user', 'token']);
});

it('can create a match via swipes and send a message', function () {
    $this->seed();

    $alice = User::where('email', 'alice@example.com')->first();
    $bob = User::where('email', 'bob@example.com')->first();

    // Alice likes Bob
    $this->actingAs($alice, 'sanctum');
    $response = postJson('/api/swipe', [
        'to_user_id' => $bob->id,
        'direction' => 'like'
    ]);

    $response->assertSuccessful();

    // Bob likes Alice -> should create a match
    // Bob likes Alice -> should create a match
    $this->actingAs($bob, 'sanctum');
    $response2 = postJson('/api/swipe', [
        'to_user_id' => $alice->id,
        'direction' => 'like'
    ]);

    $response2->assertSuccessful();

    // Ensure swipes were recorded
    $swipeCount = \App\Models\Swipe::count();
    expect($swipeCount)->toBe(2);

    // Find match created
    $match = \App\Models\UserMatch::where(function ($q) use ($alice, $bob) {
        $q->where('user_a_id', $alice->id)->where('user_b_id', $bob->id);
    })->orWhere(function ($q) use ($alice, $bob) {
        $q->where('user_a_id', $bob->id)->where('user_b_id', $alice->id);
    })->first();

    if (is_null($match)) {
        // dump swipes and matches to help debug
        $swipes = \App\Models\Swipe::get()->map(function ($s) {
            return $s->toArray();
        });
        $matches = \App\Models\UserMatch::get()->map(function ($m) {
            return $m->toArray();
        });
        throw new \Exception('Match not created. Swipes: ' . json_encode($swipes) . ', Matches: ' . json_encode($matches));
    }

    expect($match)->not->toBeNull();

    // Alice sends a message
    $this->actingAs($alice, 'sanctum');
    $msg = postJson('/api/messages', [
        'match_id' => $match->id,
        'to_user_id' => $bob->id,
        'body' => 'Hello Bob'
    ]);

    // Expect created; structure may vary depending on MessageResource
    $msg->assertStatus(201);

    // Verify the message exists in DB
    $this->assertDatabaseHas('messages', [
        'match_id' => $match->id,
        'from_user_id' => $alice->id,
        'to_user_id' => $bob->id,
        'body' => 'Hello Bob'
    ]);
});

it('can block and unblock and unmatch', function () {
    $this->seed();

    $alice = User::where('email', 'alice@example.com')->first();
    $bob = User::where('email', 'bob@example.com')->first();

    $this->actingAs($alice, 'sanctum');
    $block = postJson('/api/block/' . $bob->id, []);
    $block->assertSuccessful();
    $block->assertJson(['blocked' => true]);

    $unblock = $this->deleteJson('/api/block/' . $bob->id, []);
    $unblock->assertSuccessful();
    $unblock->assertJson(['unblocked' => true]);

    // unmatch
    $unmatch = postJson('/api/unmatch/' . $bob->id, []);
    $unmatch->assertSuccessful();
    $unmatch->assertJsonStructure(['unmatched']);
});

it('can submit a report', function () {
    $this->seed();

    $charlie = User::where('email', 'charlie@example.com')->first();
    $bob = User::where('email', 'bob@example.com')->first();

    $this->actingAs($charlie, 'sanctum');

    $resp = postJson('/api/reports', [
        'reported_id' => $bob->id,
        'category' => 'spam',
        'details' => 'Spam messages'
    ]);

    $resp->assertStatus(201);
    $resp->assertJsonStructure(['report' => ['id', 'reporter_id', 'reported_id']]);
});
