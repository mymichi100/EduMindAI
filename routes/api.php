<?php

use App\Http\Controllers\WhatsAppWebhookController;
use App\Http\Middleware\VerifyWhatsAppSignature;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WhatsApp Cloud API Webhook
|--------------------------------------------------------------------------
|
| Rute ini berada di grup `api`: tanpa session, CSRF, maupun SetLocale.
| Meta memanggil GET sekali saat verifikasi dan POST untuk setiap event.
| Signature X-Hub-Signature-256 wajib valid untuk semua POST.
|
*/
Route::prefix('webhooks/whatsapp')->name('whatsapp.webhook.')->group(function () {
    Route::get('/', [WhatsAppWebhookController::class, 'verify'])
        ->middleware('throttle:whatsapp-webhook')
        ->name('verify');

    Route::post('/', [WhatsAppWebhookController::class, 'receive'])
        ->middleware(['throttle:whatsapp-webhook', VerifyWhatsAppSignature::class])
        ->name('receive');
});
