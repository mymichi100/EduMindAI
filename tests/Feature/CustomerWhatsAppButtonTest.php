<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerWhatsAppButtonTest extends TestCase
{
    use RefreshDatabase;

    private const MESSAGE = 'Halo Admin EduMindAI, saya ingin bertanya mengenai layanan EduMindAI.';

    public function test_button_links_to_the_configured_whatsapp_number_with_prefilled_message(): void
    {
        config([
            'services.whatsapp.cs_number' => '+62 812-3456-7890',
            'services.whatsapp.cs_message' => self::MESSAGE,
        ]);

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk();
        $response->assertSee(
            'https://wa.me/6281234567890?text='.rawurlencode(self::MESSAGE),
            false,
        );
        $response->assertSee('Chat WhatsApp Customer Service');
    }

    public function test_button_is_hidden_when_the_customer_service_number_is_not_configured(): void
    {
        config([
            'services.whatsapp.cs_number' => '',
            'services.whatsapp.cs_message' => self::MESSAGE,
        ]);

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('wa.me/', false);
    }

    public function test_token_and_app_secret_are_never_exposed_on_customer_pages(): void
    {
        config([
            'services.whatsapp.cs_number' => '6281234567890',
            'services.whatsapp.token' => 'token-rahasia-uji',
            'services.whatsapp.app_secret' => 'secret-rahasia-uji',
            'services.whatsapp.verify_token' => 'verify-rahasia-uji',
        ]);

        $response = $this->actingAs(User::factory()->create())->get('/dashboard');

        $response->assertOk();
        $response->assertDontSee('token-rahasia-uji');
        $response->assertDontSee('secret-rahasia-uji');
        $response->assertDontSee('verify-rahasia-uji');
    }
}
