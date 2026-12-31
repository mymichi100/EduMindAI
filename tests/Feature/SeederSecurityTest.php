<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class SeederSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_seeder_does_not_use_a_public_default_password(): void
    {
        $this->seed(DemoDataSeeder::class);

        $user = User::where('email', DemoDataSeeder::DEMO_EMAIL)->firstOrFail();

        $this->assertFalse(Hash::check('password', $user->password));

        $originalPassword = $user->password;
        $this->seed(DemoDataSeeder::class);

        $this->assertSame($originalPassword, $user->refresh()->password);
    }

    public function test_demo_data_seeder_is_blocked_in_production_environment(): void
    {
        $originalEnvironment = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->app->make(DemoDataSeeder::class)->run();
            $this->fail('DemoDataSeeder seharusnya menolak berjalan di production.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('production', $exception->getMessage());
        } finally {
            $this->app['env'] = $originalEnvironment;
        }

        $this->assertDatabaseMissing('users', ['email' => DemoDataSeeder::DEMO_EMAIL]);
    }

    public function test_database_seeder_does_not_create_test_user_in_production_environment(): void
    {
        config()->set('admin.initial_email', 'superadmin@edumindai.test');
        config()->set('admin.initial_password', 'RahasiaAwal123!');

        $originalEnvironment = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->app->make(DatabaseSeeder::class)->run();
        } finally {
            $this->app['env'] = $originalEnvironment;
        }

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
        $this->assertDatabaseHas('users', [
            'email' => 'superadmin@edumindai.test',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
    }
}
