<?php

declare(strict_types=1);

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Livewire\Livewire;

test('guest cannot access admin panel', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('regular user cannot access admin panel', function () {
    $user = User::factory()->create([
        'email' => 'regular@example.com',
    ]);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

test('admin user can access admin panel dashboard', function () {
    $admin = User::factory()->create([
        'email' => 'john@doe.com',
        'is_admin' => true,
    ]);

    $this->actingAs($admin)->get('/admin')->assertSuccessful();
});

test('admin can view user list page', function () {
    $admin = User::factory()->create([
        'email' => 'john@doe.com',
        'is_admin' => true,
    ]);

    $users = User::factory()->count(3)->create();

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->assertCanSeeTableRecords($users)
        ->assertCanSeeTableRecords([$admin]);
});

test('admin can create a user', function () {
    $admin = User::factory()->create([
        'email' => 'john@doe.com',
        'is_admin' => true,
    ]);

    $this->actingAs($admin);

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'New User From Admin',
            'email' => 'newadmin@example.com',
            'password' => 'secret123',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $this->assertDatabaseHas('users', [
        'name' => 'New User From Admin',
        'email' => 'newadmin@example.com',
    ]);
});

test('admin can edit a user name and email', function () {
    $admin = User::factory()->create([
        'email' => 'john@doe.com',
        'is_admin' => true,
    ]);

    $user = User::factory()->create([
        'name' => 'Target User',
        'email' => 'target@example.com',
    ]);

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $user->id])
        ->fillForm([
            'name' => 'Updated User Name',
            'email' => 'updatedemail@example.com',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User Name',
        'email' => 'updatedemail@example.com',
    ]);
});

test('admin can edit user password optional', function () {
    $admin = User::factory()->create([
        'email' => 'john@doe.com',
        'is_admin' => true,
    ]);

    $user = User::factory()->create([
        'password' => 'initial-password-hash',
    ]);

    $oldPassword = $user->password;

    $this->actingAs($admin);

    Livewire::test(EditUser::class, ['record' => $user->id])
        ->fillForm([
            'name' => $user->name,
            'email' => $user->email,
            'password' => '', // blank password should not overwrite/dehydrate
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();
    expect($user->password)->toBe($oldPassword);
});
