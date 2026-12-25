<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private const INITIAL_PASSWORD = 'RahasiaAwal123!';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('admin.initial_password', self::INITIAL_PASSWORD);
    }

    public function test_admin_seeder_creates_super_admin_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->status);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertNotSame(self::INITIAL_PASSWORD, $admin->password);
        $this->assertTrue(Hash::check(self::INITIAL_PASSWORD, $admin->password));
    }

    public function test_admin_seeder_without_env_generates_random_password_not_hardcoded_one(): void
    {
        config()->set('admin.initial_password', null);

        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();

        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertFalse(Hash::check('admin12345#', $admin->password));
    }

    public function test_admin_seeder_rejects_short_initial_password(): void
    {
        config()->set('admin.initial_password', 'pendek');

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => 'admin@gmail.com']);
    }

    public function test_admin_seeder_is_idempotent_and_does_not_overwrite_existing_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $admin->forceFill(['password' => Hash::make('PasswordBaru123!')])->save();

        config()->set('admin.initial_password', 'PasswordLainLagi123!');

        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@gmail.com')->count());

        $admin->refresh();
        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('PasswordBaru123!', $admin->password));
        $this->assertFalse(Hash::check('PasswordLainLagi123!', $admin->password));
    }

    public function test_admin_seeder_upgrades_existing_admin_but_not_regular_user(): void
    {
        $oldAdmin = User::factory()->create([
            'email' => 'admin@gmail.com',
            'password' => Hash::make('PasswordLama123!'),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertSame(User::ROLE_SUPER_ADMIN, $oldAdmin->refresh()->role);
        $this->assertTrue(Hash::check('PasswordLama123!', $oldAdmin->password));

        User::where('email', 'admin@gmail.com')->delete();

        $regularUser = User::factory()->create([
            'email' => 'admin@gmail.com',
            'role' => User::ROLE_USER,
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertSame(User::ROLE_USER, $regularUser->refresh()->role);
        $this->assertSame(1, User::where('email', 'admin@gmail.com')->count());
    }

    public function test_database_seeder_can_be_run_twice_without_duplicate_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@gmail.com')->count());
        $this->assertDatabaseHas('users', [
            'email' => 'admin@gmail.com',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }

    public function test_super_admin_can_login_and_access_admin_panel(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post(route('login'), [
            'email' => 'admin@gmail.com',
            'password' => self::INITIAL_PASSWORD,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.materials.index'))->assertOk();
        $this->get(route('admin.quizzes.index'))->assertOk();
        $this->get(route('admin.security.index'))->assertOk();
        $this->get(route('admin.whatsapp.dashboard'))->assertOk();
        $this->get(route('admin.ai-assistant.knowledge.index'))->assertOk();
        $this->get(route('admin.account.edit'))->assertOk();
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_regular_admin_cannot_grant_or_modify_super_admin(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Super Admin Palsu',
            'email' => 'palsu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'palsu@example.com']);

        $this->actingAs($admin)->put(route('admin.users.update', $superAdmin), [
            'name' => 'Diubah Admin',
            'email' => $superAdmin->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ])->assertForbidden();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $superAdmin))->assertForbidden();
        $this->actingAs($admin)->patch(route('admin.users.status', $superAdmin))->assertForbidden();

        $this->assertSame(User::ROLE_SUPER_ADMIN, $superAdmin->refresh()->role);
        $this->assertSame(User::STATUS_ACTIVE, $superAdmin->status);
    }

    public function test_super_admin_can_manage_other_admins(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($superAdmin)->post(route('admin.users.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin-baru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'admin-baru@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        $lastSuperAdmin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        // Super Admin tidak dapat menurunkan role akunnya sendiri.
        $this->actingAs($superAdmin)->put(route('admin.users.update', $lastSuperAdmin), [
            'name' => $lastSuperAdmin->name,
            'email' => $lastSuperAdmin->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame(User::ROLE_SUPER_ADMIN, $lastSuperAdmin->refresh()->role);
    }
}
