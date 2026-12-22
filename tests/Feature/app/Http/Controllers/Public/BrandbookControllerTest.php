<?php

use App\Models\Permission;
use App\Models\User;

describe('brandbook page', function () {
    test('it can view the brandbook page with the required permission', function () {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::create(['name' => 'access brandbook']));

        $this->actingAs($user)
            ->get(route('brandbook.index'))
            ->assertSuccessful()
            ->assertViewIs('public.brandbook');
    });

    test('it denies the brandbook page to authenticated users without the permission', function () {
        $this->actingAs(User::factory()->create())
            ->get(route('brandbook.index'))
            ->assertForbidden();
    });

    test('it denies the brandbook page to guests', function () {
        $this->get(route('brandbook.index'))
            ->assertForbidden();
    });
});
