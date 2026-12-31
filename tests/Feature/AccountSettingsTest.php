<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'theme' => 'light',
            'notify_study' => '1',
            'notify_schedule' => '1',
            'learning_subjects' => ['Matematika', 'Fisika'],
            'learning_level' => 'sma',
            'learning_difficulty' => 'sulit',
            'explanation_style' => 'analogi',
            'reminder_enabled' => '1',
            'reminder_time' => '19:30',
            'reminder_days' => [1, 3, 5],
            'reminder_timezone' => 'Asia/Makassar',
        ], $overrides);
    }

    public function test_guest_cannot_access_or_update_settings(): void
    {
        $this->get(route('settings'))->assertRedirect(route('login'));
        $this->put(route('settings.update'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_settings_page_renders_defaults_without_stored_preferences(): void
    {
        $this->assertSame(0, UserPreference::count());

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings'))
            ->assertOk()
            ->assertSee('Pengaturan Tampilan')
            ->assertSee('Tersimpan di akunmu')
            ->assertSee('Pengaturan Notifikasi')
            ->assertSee('Pengingat Belajar');
    }

    public function test_student_settings_are_persisted_to_database(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.update'), $this->payload())
            ->assertRedirect(route('settings'))
            ->assertSessionHas('status', 'Pengaturan berhasil disimpan ke akunmu.')
            ->assertSessionHasNoErrors();

        $preference = $user->preference()->firstOrFail();

        $this->assertSame('light', $preference->theme);
        $this->assertTrue($preference->notify_study);
        $this->assertTrue($preference->notify_schedule);
        $this->assertFalse($preference->notify_activity);
        $this->assertSame(['Matematika', 'Fisika'], $preference->learning_subjects);
        $this->assertSame('sma', $preference->learning_level);
        $this->assertSame('sulit', $preference->learning_difficulty);
        $this->assertSame('analogi', $preference->explanation_style);
        $this->assertTrue($preference->reminder_enabled);
        $this->assertSame('19:30:00', $preference->reminder_time);
        $this->assertSame([1, 3, 5], $preference->reminder_days);
        $this->assertSame('Asia/Makassar', $preference->reminder_timezone);
    }

    public function test_saved_settings_are_shown_again_on_next_visit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), $this->payload());

        $this->actingAs($user->refresh())
            ->get(route('settings'))
            ->assertOk()
            ->assertSee('Pengaturan berhasil disimpan ke akunmu.')
            ->assertSee('value="light"', false)
            ->assertSee('value="19:30"', false)
            ->assertSee('value="Asia/Makassar" selected', false)
            ->assertSee('value="Matematika"', false)
            ->assertSee('value="sma" selected', false);
    }

    public function test_theme_is_persisted_and_rendered_server_side(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), $this->payload(['theme' => 'light']));

        $response = $this->actingAs($user->refresh())->get(route('settings'));
        $response->assertOk();
        $response->assertSee("const accountTheme = 'light';", false);
    }

    public function test_each_account_has_its_own_settings(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();

        $this->actingAs($first)->put(route('settings.update'), $this->payload([
            'theme' => 'dark',
            'learning_difficulty' => 'mudah',
            'learning_subjects' => ['Biologi'],
            'notify_study' => '1',
        ]))->assertRedirect(route('settings'));

        $secondPayload = $this->payload([
            'theme' => 'light',
            'learning_difficulty' => 'sulit',
            'learning_subjects' => ['Sejarah'],
        ]);
        unset($secondPayload['notify_study'], $secondPayload['reminder_enabled'], $secondPayload['reminder_time'], $secondPayload['reminder_days']);

        $this->actingAs($second)->put(route('settings.update'), $secondPayload)->assertRedirect(route('settings'));

        $firstPreference = $first->preference()->firstOrFail();
        $secondPreference = $second->preference()->firstOrFail();

        $this->assertSame($first->id, $firstPreference->user_id);
        $this->assertSame($second->id, $secondPreference->user_id);
        $this->assertNotSame($firstPreference->id, $secondPreference->id);

        $this->assertSame('dark', $firstPreference->theme);
        $this->assertSame('mudah', $firstPreference->learning_difficulty);
        $this->assertSame(['Biologi'], $firstPreference->learning_subjects);
        $this->assertTrue($firstPreference->notify_study);
        $this->assertTrue($firstPreference->reminder_enabled);

        $this->assertSame('light', $secondPreference->theme);
        $this->assertSame('sulit', $secondPreference->learning_difficulty);
        $this->assertSame(['Sejarah'], $secondPreference->learning_subjects);
        $this->assertFalse($secondPreference->notify_study);
        $this->assertFalse($secondPreference->reminder_enabled);
        $this->assertNull($secondPreference->reminder_time);
        $this->assertSame([], $secondPreference->reminder_days);

        // Halaman pengaturan masing-masing tetap dapat dibuka dengan nilainya sendiri.
        $this->actingAs($first)->get(route('settings'))->assertOk();
        $this->actingAs($second)->get(route('settings'))->assertOk();
    }

    public function test_unchecked_notifications_are_saved_as_false_and_reminder_disabled(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), [
            'theme' => 'system',
            'learning_difficulty' => 'sedang',
            'reminder_timezone' => 'Asia/Jakarta',
        ])->assertRedirect(route('settings'))->assertSessionHasNoErrors();

        $preference = $user->preference()->firstOrFail();

        $this->assertFalse($preference->notify_study);
        $this->assertFalse($preference->notify_schedule);
        $this->assertFalse($preference->notify_activity);
        $this->assertFalse($preference->reminder_enabled);
        $this->assertNull($preference->reminder_time);
        $this->assertSame([], $preference->reminder_days);
        $this->assertSame([], $preference->learning_subjects);
        $this->assertNull($preference->learning_level);
    }

    public function test_update_replaces_existing_preferences_without_creating_duplicate_rows(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), $this->payload());
        $this->actingAs($user)->put(route('settings.update'), $this->payload([
            'theme' => 'dark',
            'learning_subjects' => ['Kimia'],
        ]));

        $this->assertSame(1, UserPreference::where('user_id', $user->id)->count());
        $this->assertSame('dark', $user->preference()->firstOrFail()->theme);
        $this->assertSame(['Kimia'], $user->preference()->firstOrFail()->learning_subjects);
    }

    public function test_invalid_settings_input_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), [
            'theme' => 'neon',
            'learning_subjects' => ['Matematika', 'Pelanggaran'],
            'learning_level' => 'doktor',
            'learning_difficulty' => 'ekstrem',
            'explanation_style' => 'acak',
            'reminder_enabled' => '1',
            'reminder_time' => '99:99',
            'reminder_days' => [0, 9],
            'reminder_timezone' => 'Invalid/Zone',
        ])->assertSessionHasErrors([
            'theme',
            'learning_subjects.1',
            'learning_level',
            'learning_difficulty',
            'explanation_style',
            'reminder_time',
            'reminder_days.0',
            'reminder_days.1',
            'reminder_timezone',
        ]);

        $this->assertSame(0, UserPreference::count());
    }

    public function test_settings_update_ignores_other_user_id_in_payload(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->put(route('settings.update'), array_merge($this->payload(), [
            'user_id' => $other->id,
        ]))->assertRedirect(route('settings'));

        $this->assertNull($other->preference()->first());
        $this->assertSame($user->id, UserPreference::firstOrFail()->user_id);
    }
}
