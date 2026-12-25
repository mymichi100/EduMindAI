<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialCategory;
use App\Models\QuizSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class RouteSecurityAndPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensitive_ai_routes_have_verification_and_web_routes_have_csrf_protection(): void
    {
        $sensitiveRoutes = [
            'ai-assistant.messages.send',
            'ai-assistant.messages.stream',
            'ai-assistant.conversations.regenerate',
            'materials.store',
            'materials.summary',
            'materials.ask',
            'materials.quiz',
            'summaries.store',
            'library.material.tutor',
        ];

        foreach ($sensitiveRoutes as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, 'Route '.$name.' tidak ditemukan.');
            $this->assertContains('email.verified', $route->gatherMiddleware(), 'Route '.$name.' harus dibatasi verifikasi email.');
            $this->assertContains('web', $route->gatherMiddleware(), 'Route '.$name.' harus memakai grup web (session + CSRF).');
        }

        foreach (['dashboard', 'materials.index', 'library.index', 'quiz.index', 'profile', 'settings'] as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, 'Route '.$name.' tidak ditemukan.');
            $this->assertContains('auth', $route->gatherMiddleware(), 'Route '.$name.' harus membutuhkan login.');
        }

        $loginRoute = Route::getRoutes()->getByName('login');
        $this->assertNotNull($loginRoute);
        $this->assertContains('web', $loginRoute->gatherMiddleware());
    }

    public function test_profile_settings_and_auth_forms_include_csrf_tokens_and_do_not_expose_secrets(): void
    {
        config([
            'services.gemini.key' => 'very-secret-gemini-api-key',
            'mail.mailers.smtp.password' => 'very-secret-smtp-password',
        ]);

        $user = User::factory()->unverified()->create();

        foreach ([
            route('profile'),
            route('settings'),
            route('verification.notice'),
        ] as $url) {
            $response = $this->actingAs($user)->get($url)->assertOk();
            $content = $response->getContent();

            $this->assertStringContainsString('name="_token"', $content);
            $this->assertStringNotContainsString('very-secret-gemini-api-key', $content);
            $this->assertStringNotContainsString('very-secret-smtp-password', $content);
        }

        auth()->logout();

        $login = $this->get(route('login'))->assertOk();
        $this->assertStringContainsString('name="_token"', $login->getContent());
        $this->assertStringNotContainsString('very-secret-gemini-api-key', $login->getContent());

        $register = $this->get(route('register'))->assertOk();
        $this->assertStringContainsString('name="_token"', $register->getContent());
        $this->assertStringNotContainsString('very-secret-smtp-password', $register->getContent());
    }

    public function test_guest_and_student_cannot_reach_admin_or_other_users_data(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('ai-assistant.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $student = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();

        $conversation = $other->conversations()->create(['title' => 'Percakapan Pribadi Lain']);
        $this->actingAs($student)
            ->get(route('ai-assistant.conversations.show', $conversation))
            ->assertNotFound();
        $this->actingAs($student)
            ->delete(route('ai-assistant.conversations.destroy', $conversation))
            ->assertNotFound();
        $this->assertDatabaseHas('conversations', ['id' => $conversation->id]);
    }

    public function test_material_catalog_and_admin_listing_query_count_does_not_grow_with_more_materials(): void
    {
        $student = User::factory()->create();
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $category = MaterialCategory::query()->create([
            'name' => 'Fisika',
            'slug' => 'fisika',
            'description' => 'Kategori fisika.',
            'icon' => 'atom',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $subject = QuizSubject::query()->create([
            'name' => 'Fisika',
            'slug' => 'fisika',
            'icon' => 'atom',
            'color' => 'brand',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $makeMaterials = function (int $count) use ($category, $subject): void {
            for ($i = 1; $i <= $count; $i++) {
                $title = 'Materi Fisika '.$i.' '.Str::random(4);
                LearningMaterial::query()->create([
                    'quiz_subject_id' => $subject->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'description' => 'Deskripsi materi.',
                    'category' => $category->name,
                    'material_category_id' => $category->id,
                    'grade_level' => 'sma',
                    'content' => 'Isi materi.',
                    'status' => LearningMaterial::STATUS_PUBLISHED,
                ]);
            }
        };

        $makeMaterials(2);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($student)->get(route('materials.index'))->assertOk();
        $studentQueries = count(DB::getQueryLog());
        DB::disableQueryLog();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($admin)->get(route('admin.materials.index'))->assertOk();
        $adminQueries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $makeMaterials(7);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($student)->get(route('materials.index'))->assertOk();
        $studentQueriesAfter = count(DB::getQueryLog());
        DB::disableQueryLog();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($admin)->get(route('admin.materials.index'))->assertOk();
        $adminQueriesAfter = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertLessThanOrEqual(8, $studentQueriesAfter - $studentQueries, 'Katalog materi tidak boleh menambah query per materi (N+1).');
        $this->assertLessThanOrEqual(8, $adminQueriesAfter - $adminQueries, 'Daftar materi admin tidak boleh menambah query per materi (N+1).');
        $this->assertLessThanOrEqual(60, $studentQueriesAfter);
        $this->assertLessThanOrEqual(40, $adminQueriesAfter);
    }
}
