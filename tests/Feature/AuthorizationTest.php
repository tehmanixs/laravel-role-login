<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_protected_pages(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->get(route('admin.users.create'))->assertRedirect(route('login'));
    }

    public function test_every_role_can_open_the_dashboard(): void
    {
        $roles = [
            User::ROLE_SUPER_ADMIN => 'Super Admin',
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_USER => 'User',
        ];

        foreach ($roles as $role => $label) {
            $user = User::factory()->create(['role' => $role]);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertOk()
                ->assertSee($label);
        }
    }

    public function test_regular_user_cannot_access_user_management(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $target = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'role' => User::ROLE_USER,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.edit', $target))->assertForbidden();
        $this->actingAs($user)->put(route('admin.users.update', $target), [
            'name' => 'Diubah',
            'email' => $target->email,
            'role' => User::ROLE_USER,
        ])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.users.destroy', $target))->assertForbidden();
    }

    public function test_admin_can_view_users_but_cannot_change_them(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create(['name' => 'Target Pengguna']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Target Pengguna')
            ->assertDontSee('Tambah Pengguna');

        $this->actingAs($admin)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'role' => User::ROLE_USER,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($admin)->get(route('admin.users.edit', $target))->assertForbidden();
        $this->actingAs($admin)->put(route('admin.users.update', $target), [
            'name' => 'Diubah',
            'email' => $target->email,
            'role' => User::ROLE_USER,
        ])->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $target))->assertForbidden();
    }

    public function test_super_admin_can_open_user_management_pages(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create(['name' => 'Target Pengguna']);

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Target Pengguna')
            ->assertSee('Tambah Pengguna');

        $this->actingAs($superAdmin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($superAdmin)
            ->get(route('admin.users.edit', $target))
            ->assertOk()
            ->assertSee($target->email);
    }
}
