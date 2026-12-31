<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\LoginAttempt;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function subjectWithTopic(): array
    {
        $subject = QuizSubject::create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'icon' => 'calculator',
            'color' => 'brand',
            'is_active' => true,
        ]);

        $topic = QuizTopic::create([
            'quiz_subject_id' => $subject->id,
            'name' => 'Aljabar',
        ]);

        return [$subject, $topic];
    }

    private function quiz(): Quiz
    {
        [$subject, $topic] = $this->subjectWithTopic();

        return Quiz::create([
            'quiz_subject_id' => $subject->id,
            'quiz_topic_id' => $topic->id,
            'title' => 'Latihan Aljabar',
            'difficulty' => Quiz::DIFFICULTY_EASY,
            'seconds_per_question' => 60,
            'is_active' => true,
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => User::ROLE_USER, 'status' => User::STATUS_ACTIVE]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        // Akun nonaktif langsung diakhiri sesinya oleh middleware active.
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_INACTIVE]))
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_open_all_five_admin_pages(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Ringkasan Platform');
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee('Manajemen Pengguna');
        $this->actingAs($admin)->get(route('admin.materials.index'))->assertOk()->assertSee('Materi Pembelajaran');
        $this->actingAs($admin)->get(route('admin.quizzes.index'))->assertOk()->assertSee('Latihan Soal');
        $this->actingAs($admin)->get(route('admin.security.index'))->assertOk()->assertSee('Cyber Security');
        $this->actingAs($admin)->get(route('admin.account.edit'))->assertOk()->assertSee('Ganti Password Admin');
    }

    public function test_admin_can_create_update_deactivate_and_delete_a_user(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'siswa@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));
        $this->assertNotSame('Password123!', $user->password);

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Siswa Diperbarui',
            'email' => 'siswa@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_INACTIVE,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('Siswa Diperbarui', $user->refresh()->name);
        $this->assertSame(User::STATUS_INACTIVE, $user->status);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['email' => 'siswa@example.com']);
    }

    public function test_admin_cannot_delete_or_deactivate_own_account(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('delete');

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $admin))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'status' => User::STATUS_ACTIVE]);
    }

    public function test_user_validation_rejects_duplicate_email_and_short_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Duplikat',
            'email' => $admin->email,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_can_manage_materials_with_upload(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        [$subject] = $this->subjectWithTopic();

        $this->actingAs($admin)->post(route('admin.materials.store'), [
            'title' => 'Persamaan Kuadrat',
            'quiz_subject_id' => $subject->id,
            'description' => 'Materi dasar persamaan kuadrat.',
            'category' => 'Aljabar',
            'grade_level' => 'sma',
            'content' => 'Bentuk umum persamaan kuadrat.',
            'status' => LearningMaterial::STATUS_PUBLISHED,
            'document' => UploadedFile::fake()->create('materi.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('admin.materials.index'));

        $material = LearningMaterial::where('title', 'Persamaan Kuadrat')->firstOrFail();
        $this->assertSame('persamaan-kuadrat', $material->slug);
        Storage::disk('public')->assertExists($material->document_path);

        $this->actingAs($admin)->get(route('admin.materials.show', $material))->assertOk()->assertSee('Persamaan Kuadrat');
        $this->actingAs($admin)->get(route('admin.materials.edit', $material))->assertOk();

        $this->actingAs($admin)->put(route('admin.materials.update', $material), [
            'title' => 'Persamaan Kuadrat Lanjutan',
            'quiz_subject_id' => $subject->id,
            'description' => 'Materi lanjutan.',
            'category' => 'Aljabar',
            'grade_level' => 'sma',
            'content' => 'Konten diperbarui.',
            'status' => LearningMaterial::STATUS_DRAFT,
        ])->assertRedirect(route('admin.materials.index'));

        $this->assertSame('persamaan-kuadrat-lanjutan', $material->refresh()->slug);

        $path = $material->document_path;
        $this->actingAs($admin)->delete(route('admin.materials.destroy', $material))
            ->assertRedirect(route('admin.materials.index'));

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('learning_materials', ['id' => $material->id]);
    }

    public function test_admin_can_create_quiz_with_multiple_choice_and_essay_questions(): void
    {
        $admin = $this->admin();
        [$subject, $topic] = $this->subjectWithTopic();

        $this->actingAs($admin)->post(route('admin.quizzes.store'), [
            'quiz_subject_id' => $subject->id,
            'quiz_topic_id' => $topic->id,
            'title' => 'Latihan Aljabar Baru',
            'difficulty' => Quiz::DIFFICULTY_MEDIUM,
            'description' => 'Latihan dari admin.',
            'seconds_per_question' => 60,
            'is_active' => '1',
        ])->assertRedirect();

        $quiz = Quiz::where('title', 'Latihan Aljabar Baru')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.questions.store', $quiz), [
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'body' => 'Nilai x dari 2x = 10 adalah ...',
            'explanation' => 'x = 5.',
            'options' => ['3', '4', '5', '6'],
            'correct_answer' => 2,
        ])->assertRedirect(route('admin.quizzes.show', $quiz));

        $question = $quiz->questions()->firstOrFail();
        $this->assertSame(Question::TYPE_MULTIPLE_CHOICE, $question->type);
        $this->assertCount(4, $question->options);
        $this->assertSame('C', $question->options->firstWhere('is_correct', true)->label);

        $this->actingAs($admin)->post(route('admin.questions.store', $quiz), [
            'type' => Question::TYPE_ESSAY,
            'body' => 'Jelaskan cara menyelesaikan persamaan linear.',
            'explanation' => 'Gunakan operasi yang sama di kedua ruas.',
        ])->assertRedirect(route('admin.quizzes.show', $quiz));

        $essay = $quiz->questions()->where('type', Question::TYPE_ESSAY)->firstOrFail();
        $this->assertCount(0, $essay->options);

        $this->actingAs($admin)->get(route('admin.quizzes.show', $quiz))->assertOk()->assertSee('Nilai x dari 2x = 10');
    }

    public function test_multiple_choice_question_requires_four_options_and_a_key(): void
    {
        $admin = $this->admin();
        $quiz = $this->quiz();

        $this->actingAs($admin)->post(route('admin.questions.store', $quiz), [
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'body' => 'Soal tanpa opsi lengkap?',
            'options' => ['A', 'B'],
        ])->assertSessionHasErrors(['options', 'correct_answer']);

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_quiz_with_attempts_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $quiz = $this->quiz();

        QuizAttempt::create([
            'user_id' => $admin->id,
            'quiz_id' => $quiz->id,
            'status' => QuizAttempt::STATUS_COMPLETED,
            'question_count' => 0,
            'started_at' => now(),
            'completed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.quizzes.destroy', $quiz))
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('quizzes', ['id' => $quiz->id]);
    }

    public function test_admin_can_change_own_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.account.password'), [
            'current_password' => 'password',
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('PasswordBaru123!', $admin->refresh()->password));

        $this->actingAs($admin)->put(route('admin.account.password'), [
            'current_password' => 'password-lama',
            'password' => 'PasswordBaru456!',
            'password_confirmation' => 'PasswordBaru456!',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_inactive_user_login_is_rejected_and_logged(): void
    {
        $user = User::factory()->create([
            'email' => 'nonaktif@example.com',
            'password' => Hash::make('Password123!'),
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'Password123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseHas('login_attempts', [
            'email' => $user->email,
            'successful' => false,
        ]);
        $this->assertSame(1, LoginAttempt::where('email', $user->email)->count());
    }
}
