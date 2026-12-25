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

    private const INITIAL_EMAIL = 'superadmin@edumindai.test';

    private const INITIAL_PASSWORD = 'RahasiaAwal123!';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('admin.initial_email', self::INITIAL_EMAIL);
        config()->set('admin.initial_password', self::INITIAL_PASSWORD);
    }

    public function test_admin_seeder_creates_super_admin_from_config_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', self::INITIAL_EMAIL)->firstOrFail();

        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertSame(User::STATUS_ACTIVE, $admin->status);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertNotSame(self::INITIAL_PASSWORD, $admin->password);
        $this->assertTrue(Hash::check(self::INITIAL_PASSWORD, $admin->password));
    }

    public function test_admin_seeder_uses_admin_initial_email_not_a_hardcoded_email(): void
    {
        config()->set('admin.initial_email', 'Pemilik.Baru@Example.Test');

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'pemilik.baru@example.test',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
        $this->assertDatabaseMissing('users', ['email' => 'admin@gmail.com']);
    }

    public function test_admin_seeder_with_empty_password_does_not_create_account(): void
    {
        config()->set('admin.initial_password', '');

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\AdminSeeder'])
            ->expectsOutputToContain('ADMIN_INITIAL_PASSWORD')
            ->assertSuccessful();

        $this->assertDatabaseMissing('users', ['email' => self::INITIAL_EMAIL]);
    }

    public function test_admin_seeder_with_missing_password_does_not_create_account(): void
    {
        config()->set('admin.initial_password', null);

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => self::INITIAL_EMAIL]);
    }

    public function test_admin_seeder_with_empty_or_invalid_email_does_not_create_account(): void
    {
        config()->set('admin.initial_email', '');

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\AdminSeeder'])
            ->expectsOutputToContain('ADMIN_INITIAL_EMAIL')
            ->assertSuccessful();

        $this->assertSame(0, User::count());

        config()->set('admin.initial_email', 'bukan-email');

        $this->seed(AdminSeeder::class);

        $this->assertSame(0, User::count());
    }

    public function test_admin_seeder_rejects_short_initial_password(): void
    {
        config()->set('admin.initial_password', 'pendek');

        $this->seed(AdminSeeder::class);

        $this->assertDatabaseMissing('users', ['email' => self::INITIAL_EMAIL]);
    }

    public function test_admin_seeder_is_idempotent_and_does_not_overwrite_existing_password(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', self::INITIAL_EMAIL)->firstOrFail();
        $admin->forceFill(['password' => Hash::make('PasswordBaru123!')])->save();

        config()->set('admin.initial_password', 'PasswordLainLagi123!');

        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('email', self::INITIAL_EMAIL)->count());

        $admin->refresh();
        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('PasswordBaru123!', $admin->password));
        $this->assertFalse(Hash::check('PasswordLainLagi123!', $admin->password));
        $this->assertFalse(Hash::check(self::INITIAL_PASSWORD, $admin->password));
    }

    public function test_admin_seeder_keeps_existing_super_admin_when_config_is_empty(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', self::INITIAL_EMAIL)->firstOrFail();
        $originalPassword = $admin->password;

        config()->set('admin.initial_email', '');
        config()->set('admin.initial_password', '');

        $this->seed(AdminSeeder::class);

        $admin->refresh();
        $this->assertSame(User::ROLE_SUPER_ADMIN, $admin->role);
        $this->assertSame($originalPassword, $admin->password);
        $this->assertTrue(Hash::check(self::INITIAL_PASSWORD, $admin->password));
    }

    public function test_admin_seeder_upgrades_existing_admin_but_not_regular_user(): void
    {
        $oldAdmin = User::factory()->create([
            'email' => self::INITIAL_EMAIL,
            'password' => Hash::make('PasswordLama123!'),
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertSame(User::ROLE_SUPER_ADMIN, $oldAdmin->refresh()->role);
        $this->assertTrue(Hash::check('PasswordLama123!', $oldAdmin->password));

        User::where('email', self::INITIAL_EMAIL)->delete();

        $regularUser = User::factory()->create([
            'email' => self::INITIAL_EMAIL,
            'password' => Hash::make('PasswordSiswa123!'),
            'role' => User::ROLE_USER,
        ]);

        $this->seed(AdminSeeder::class);

        $this->assertSame(User::ROLE_USER, $regularUser->refresh()->role);
        $this->assertTrue(Hash::check('PasswordSiswa123!', $regularUser->password));
        $this->assertSame(1, User::where('email', self::INITIAL_EMAIL)->count());
    }

    public function test_database_seeder_can_be_run_twice_without_duplicate_admin(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('email', self::INITIAL_EMAIL)->count());
        $this->assertDatabaseHas('users', [
            'email' => self::INITIAL_EMAIL,
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }

    public function test_super_admin_can_login_and_access_admin_panel(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post(route('login'), [
            'email' => self::INITIAL_EMAIL,
            'password' => self::INITIAL_PASSWORD,
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $admin = User::where('email', self::INITIAL_EMAIL)->firstOrFail();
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
