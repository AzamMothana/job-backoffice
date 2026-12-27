<?php

use App\Models\User;

test('create user with name and email only ', function () {
    $data = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'password' => 'password123',
        'role' => 'admin',
    ];

    $user = User::create($data);
    expect($user->name)->toBe($data['name']);
    expect($user->email)->toBe($data['email']);
    expect($user->role)->toBe($data['role']);

});

test('create user that will fail validation', function () {
    $data = [
        'name' => '',
        'email' => 'john@example.com',
       
    ];

    try {
        $user = User::create($data);
        $failed = false;
    } catch (\Illuminate\Database\QueryException $e) {
        $failed = true;
    }

    expect($failed)->toBeTrue();
    expect(User::where('email', $data['email'])->exists())->toBeFalse();
});