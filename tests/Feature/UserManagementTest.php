<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_user(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $newUser = User::where('email', 'admin.baru@example.com')->firstOrFail();

        $this->assertSame('Admin Baru', $newUser->name);
        $this->assertSame(User::ROLE_ADMIN, $newUser->role);
        $this->assertTrue(Hash::check('rahasia123', $newUser->password));
    }

    public function test_create_user_validates_input(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'bukan-email',
                'role' => 'owner',
                'password' => 'pendek',
                'password_confirmation' => 'beda',
            ]);

        $response->assertRedirect(route('admin.users.create'));
        $response->assertSessionHasErrors(['name', 'email', 'role', 'password']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_super_admin_can_update_a_user_without_changing_the_password(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create(['email' => 'target@example.com']);

        $response = $this->actingAs($superAdmin)->put(route('admin.users.update', $target), [
            'name' => 'Nama Baru',
            'email' => 'target.baru@example.com',
            'role' => User::ROLE_ADMIN,
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $target->refresh();

        $this->assertSame('Nama Baru', $target->name);
        $this->assertSame('target.baru@example.com', $target->email);
        $this->assertSame(User::ROLE_ADMIN, $target->role);
        $this->assertTrue(Hash::check('password', $target->password));
    }

    public function test_super_admin_can_reset_a_user_password(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($superAdmin)->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'role' => $target->role,
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertTrue(Hash::check('passwordbaru', $target->fresh()->password));
    }

    public function test_super_admin_cannot_change_their_own_role(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)
            ->from(route('admin.users.edit', $superAdmin))
            ->put(route('admin.users.update', $superAdmin), [
                'name' => $superAdmin->name,
                'email' => $superAdmin->email,
                'role' => User::ROLE_ADMIN,
            ]);

        $response->assertRedirect(route('admin.users.edit', $superAdmin));
        $response->assertSessionHasErrors('role');
        $this->assertSame(User::ROLE_SUPER_ADMIN, $superAdmin->fresh()->role);
    }

    public function test_super_admin_can_delete_another_user(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($superAdmin)->delete(route('admin.users.destroy', $target));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_super_admin_cannot_delete_their_own_account(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $response = $this->actingAs($superAdmin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $superAdmin));

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    public function test_user_list_can_be_searched_and_filtered_by_role(): void
    {
        $superAdmin = User::factory()->superAdmin()->create(['email' => 'pemilik@example.com']);
        User::factory()->admin()->create(['email' => 'admin.filter@example.com']);
        User::factory()->create(['email' => 'user.filter@example.com']);

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index', ['search' => 'filter@example.com', 'role' => User::ROLE_ADMIN]))
            ->assertOk()
            ->assertSee('admin.filter@example.com')
            ->assertDontSee('user.filter@example.com')
            ->assertDontSee('pemilik@example.com');
    }
}
