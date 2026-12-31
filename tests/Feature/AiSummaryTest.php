<?php

namespace Tests\Feature;

use App\Models\AiSummary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiSummaryTest extends TestCase
{
    use RefreshDatabase;

    private const MATERIAL = 'Fotosintesis adalah proses tumbuhan hijau mengubah energi cahaya matahari menjadi energi kimia. '
        .'Proses ini terjadi di klorofil daun dan membutuhkan air serta karbon dioksida. '
        .'Hasil fotosintesis adalah glukosa dan oksigen yang dilepaskan ke udara.';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function aiPayload(): array
    {
        return [
            'summary' => 'Fotosintesis mengubah cahaya matahari menjadi energi kimia pada tumbuhan hijau.',
            'key_points' => [
                'Terjadi di klorofil daun.',
                'Membutuhkan air dan karbon dioksida.',
                'Menghasilkan glukosa dan oksigen.',
            ],
            'concepts' => [
                ['title' => 'Klorofil', 'explanation' => 'Zat hijau daun yang menangkap cahaya matahari.'],
            ],
            'terms' => [
                ['term' => 'Fotosintesis', 'definition' => 'Proses pembuatan makanan pada tumbuhan.'],
            ],
            'conclusion' => 'Fotosintesis adalah proses penting bagi kehidupan tumbuhan dan penghasil oksigen.',
        ];
    }

    private function fakeGemini(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->aiPayload())]]],
                    'finishReason' => 'STOP',
                ]],
            ]),
        ]);
    }

    /**
     * PDF sederhana dengan lapisan teks, dibuat tanpa dependensi tambahan.
     */
    private function textPdf(): string
    {
        $content = 'BT /F1 11 Tf 40 760 Td 14 TL '
            .'(Fotosintesis adalah proses tumbuhan hijau mengubah energi cahaya matahari menjadi energi kimia.) Tj T* '
            .'(Proses ini terjadi di klorofil daun dan membutuhkan air serta karbon dioksida.) Tj T* '
            .'(Hasil fotosintesis adalah glukosa dan oksigen yang dilepaskan ke udara.) Tj ET';

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Length ".strlen($content)." >>\nstream\n".$content."\nendstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefPosition}\n%%EOF";

        return $pdf;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('summaries.index'))->assertRedirect('/login');
        $this->post(route('summaries.store'), [])->assertRedirect('/login');
    }

    public function test_index_page_renders_form_and_history(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('summaries.index'))
            ->assertOk()
            ->assertSee('Rangkuman AI')
            ->assertSee('Buat Rangkuman Baru')
            ->assertSee('Riwayat Rangkuman')
            ->assertSee('Panjang rangkuman');
    }

    public function test_user_can_generate_and_store_summary_from_pasted_text(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'material' => self::MATERIAL,
            'source_type' => 'teks',
        ]);

        $summary = AiSummary::query()->firstOrFail();

        $response->assertRedirect(route('summaries.show', $summary));

        $this->assertSame($user->id, $summary->user_id);
        $this->assertSame('Fotosintesis', $summary->title);
        $this->assertSame('IPA', $summary->subject);
        $this->assertSame(AiSummary::SOURCE_TEXT, $summary->source_type);
        $this->assertSame($this->aiPayload()['summary'], $summary->summary);
        $this->assertCount(3, $summary->key_points);
        $this->assertSame('Klorofil', $summary->concepts[0]['title']);
        $this->assertSame('Fotosintesis', $summary->terms[0]['term']);

        Http::assertSent(function (ClientRequest $request): bool {
            return str_contains($request->url(), 'gemini-2.5-flash:generateContent')
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key')
                && str_contains($request->body(), 'Fotosintesis adalah proses tumbuhan');
        });
    }

    public function test_summary_detail_shows_structured_result(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'lengkap',
            'material' => self::MATERIAL,
        ]);

        $summary = AiSummary::query()->firstOrFail();

        $this->actingAs($user)
            ->get(route('summaries.show', $summary))
            ->assertOk()
            ->assertSee('Ringkasan Umum')
            ->assertSee('Poin-Poin Penting')
            ->assertSee('Penjelasan Konsep Utama')
            ->assertSee('Istilah Penting')
            ->assertSee('Kesimpulan')
            ->assertSee('Zat hijau daun yang menangkap cahaya matahari.')
            ->assertSee('summary-plain', false);
    }

    public function test_user_can_upload_txt_file(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('materi-fotosintesis.txt', self::MATERIAL);

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis dari file',
            'subject' => 'IPA',
            'summary_length' => 'singkat',
            'source_type' => 'file',
            'file' => $file,
        ])->assertRedirect();

        $summary = AiSummary::query()->firstOrFail();

        $this->assertSame(AiSummary::SOURCE_FILE, $summary->source_type);
        $this->assertSame('materi-fotosintesis.txt', $summary->source_file_name);
        $this->assertStringContainsString('klorofil daun', (string) $summary->source_text);
        $this->assertSame(AiSummary::LENGTH_SHORT, $summary->summary_length);
    }

    public function test_user_can_upload_pdf_file_and_text_is_extracted(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('materi.pdf', $this->textPdf());

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis dari PDF',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'source_type' => 'file',
            'file' => $file,
        ])->assertRedirect();

        $summary = AiSummary::query()->firstOrFail();

        $this->assertSame(AiSummary::SOURCE_FILE, $summary->source_type);
        $this->assertStringContainsString('klorofil daun', (string) $summary->source_text);
    }

    public function test_unreadable_pdf_is_rejected_instead_of_summarized(): void
    {
        $this->fakeGemini();
        $user = User::factory()->create();
        $file = UploadedFile::fake()->createWithContent('scan.pdf', "%PDF-1.4\n%%EOF");

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Materi scan',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'source_type' => 'file',
            'file' => $file,
        ])->assertSessionHasErrors('material');

        $this->assertSame(0, AiSummary::query()->count());
        Http::assertNothingSent();
    }

    public function test_short_material_is_rejected_by_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Terlalu pendek',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'material' => 'Fotosintesis itu penting.',
        ])->assertSessionHasErrors('material');

        Http::assertNothingSent();
        $this->assertSame(0, AiSummary::query()->count());
    }

    public function test_validation_rejects_invalid_length_and_file_type(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Materi',
            'subject' => 'IPA',
            'summary_length' => 'sangat-panjang',
            'source_type' => 'file',
            'file' => UploadedFile::fake()->create('materi.docx', 20, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'),
        ])->assertSessionHasErrors(['summary_length', 'file']);

        $this->assertSame(0, AiSummary::query()->count());
    }

    public function test_user_cannot_access_another_users_summary(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $summary = AiSummary::query()->create([
            'user_id' => $owner->id,
            'title' => 'Rangkuman Privat',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'source_type' => 'teks',
            'source_text' => self::MATERIAL,
            'summary' => 'Ringkasan privat.',
            'key_points' => [],
            'concepts' => [],
            'terms' => [],
            'conclusion' => 'Kesimpulan privat.',
        ]);

        $this->actingAs($other)->get(route('summaries.show', $summary))->assertNotFound();
        $this->actingAs($other)->get(route('summaries.download', $summary))->assertNotFound();
        $this->actingAs($other)->delete(route('summaries.destroy', $summary))->assertNotFound();

        $this->assertModelExists($summary);
    }

    public function test_user_can_delete_own_summary(): void
    {
        $user = User::factory()->create();
        $summary = AiSummary::query()->create([
            'user_id' => $user->id,
            'title' => 'Akan dihapus',
            'subject' => 'IPS',
            'summary_length' => 'sedang',
            'source_type' => 'teks',
            'source_text' => self::MATERIAL,
            'summary' => 'Ringkasan.',
            'key_points' => [],
            'concepts' => [],
            'terms' => [],
            'conclusion' => 'Kesimpulan.',
        ]);

        $this->actingAs($user)
            ->delete(route('summaries.destroy', $summary))
            ->assertRedirect(route('summaries.index'))
            ->assertSessionHas('status', 'Rangkuman berhasil dihapus.');

        $this->assertModelMissing($summary);
    }

    public function test_user_can_download_summary_as_pdf(): void
    {
        $user = User::factory()->create();
        $summary = AiSummary::query()->create([
            'user_id' => $user->id,
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'source_type' => 'teks',
            'source_text' => self::MATERIAL,
            'summary' => 'Ringkasan fotosintesis.',
            'key_points' => ['Poin satu'],
            'concepts' => [['title' => 'Klorofil', 'explanation' => 'Zat hijau daun.']],
            'terms' => [['term' => 'Glukosa', 'definition' => 'Sumber energi tumbuhan.']],
            'conclusion' => 'Kesimpulan fotosintesis.',
        ]);

        $response = $this->actingAs($user)->get(route('summaries.download', $summary));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('rangkuman-fotosintesis.pdf', (string) $response->headers->get('content-disposition'));
    }

    public function test_missing_api_key_shows_friendly_error_without_saving(): void
    {
        config(['services.gemini.key' => '']);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'material' => self::MATERIAL,
        ])->assertSessionHasErrors('material');

        $this->assertSame(0, AiSummary::query()->count());
        Http::assertNothingSent();
    }

    public function test_rate_limit_error_is_handled_and_nothing_is_saved(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'quota'], 429),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'material' => self::MATERIAL,
        ])->assertSessionHasErrors('material');

        $this->assertSame(0, AiSummary::query()->count());
    }

    public function test_invalid_ai_json_is_handled(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Maaf, saya tidak bisa merangkum.']]],
                    'finishReason' => 'STOP',
                ]],
            ]),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('summaries.store'), [
            'title' => 'Fotosintesis',
            'subject' => 'IPA',
            'summary_length' => 'sedang',
            'material' => self::MATERIAL,
        ])->assertSessionHasErrors('material');

        $this->assertSame(0, AiSummary::query()->count());
    }
}
