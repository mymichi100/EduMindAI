<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Http\Requests\StoreAiSummaryRequest;
use App\Models\AiSummary;
use App\Models\QuizSubject;
use App\Services\AiSummaryGenerator;
use App\Services\DocumentTextExtractor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AiSummaryController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const FALLBACK_SUBJECTS = [
        'Matematika',
        'Bahasa Indonesia',
        'Bahasa Inggris',
        'IPA',
        'IPS',
        'Informatika',
        'Pendidikan Pancasila',
        'Mata Pelajaran Lainnya',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();

        $usedSubjects = $user->aiSummaries()->distinct()->orderBy('subject')->pluck('subject');

        return view('ai-summary.index', [
            'subjects' => $this->subjects($usedSubjects->all()),
            'lengths' => AiSummary::LENGTHS,
            'summaries' => $user->aiSummaries()->latest()->paginate(8),
            'totalSummaries' => $user->aiSummaries()->count(),
        ]);
    }

    public function store(
        StoreAiSummaryRequest $request,
        DocumentTextExtractor $extractor,
        AiSummaryGenerator $generator,
    ): RedirectResponse {
        $sourceType = AiSummary::SOURCE_TEXT;
        $fileName = null;
        $fileSize = null;
        $sourceText = trim((string) $request->input('material', ''));

        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $sourceType = AiSummary::SOURCE_FILE;
                $fileName = mb_substr($file->getClientOriginalName(), 0, 180);
                $fileSize = (int) $file->getSize();
                $sourceText = $extractor->extract($file);
            }

            if (mb_strlen($sourceText) < 100) {
                throw new AiServiceException('Materi terlalu pendek untuk dirangkum. Berikan materi yang lebih lengkap.');
            }

            $result = $generator->generate(
                $sourceText,
                $request->string('title')->toString(),
                $request->string('subject')->toString(),
                $request->string('summary_length')->toString(),
                $request->user(),
            );
        } catch (AiServiceException $exception) {
            return back()
                ->withInput()
                ->withErrors(['material' => $exception->getMessage()]);
        }

        $summary = $request->user()->aiSummaries()->create([
            'title' => $request->string('title')->toString(),
            'subject' => $request->string('subject')->toString(),
            'summary_length' => $request->string('summary_length')->toString(),
            'source_type' => $sourceType,
            'source_text' => $sourceText,
            'source_file_name' => $fileName,
            'source_file_size' => $fileSize,
            'summary' => $result['summary'],
            'key_points' => $result['key_points'],
            'concepts' => $result['concepts'],
            'terms' => $result['terms'],
            'conclusion' => $result['conclusion'],
            'model' => config('services.gemini.model'),
        ]);

        return redirect()
            ->route('summaries.show', $summary)
            ->with('status', 'Rangkuman berhasil dibuat dan disimpan.');
    }

    public function show(Request $request, AiSummary $summary): View
    {
        $summary = $request->user()->aiSummaries()->findOrFail($summary->id);

        return view('ai-summary.show', [
            'summary' => $summary,
            'plainText' => $summary->toPlainText(),
        ]);
    }

    public function destroy(Request $request, AiSummary $summary): RedirectResponse
    {
        $summary = $request->user()->aiSummaries()->findOrFail($summary->id);
        $summary->delete();

        return redirect()
            ->route('summaries.index')
            ->with('status', 'Rangkuman berhasil dihapus.');
    }

    public function download(Request $request, AiSummary $summary): Response
    {
        $summary = $request->user()->aiSummaries()->findOrFail($summary->id);

        try {
            $pdf = Pdf::loadView('ai-summary.pdf', ['summary' => $summary])
                ->setPaper('a4')
                ->setOption('isRemoteEnabled', false);
        } catch (\Throwable $exception) {
            Log::error('Gagal membuat PDF rangkuman.', ['summary_id' => $summary->id, 'message' => $exception->getMessage()]);

            abort(500, 'PDF rangkuman gagal dibuat.');
        }

        $slug = str($summary->title)->slug()->limit(60, '')->toString() ?: 'rangkuman';

        return $pdf->download('rangkuman-'.$slug.'.pdf');
    }

    /**
     * @param  array<int, string>  $used
     * @return array<int, string>
     */
    private function subjects(array $used): array
    {
        $subjects = QuizSubject::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name')
            ->all();

        if ($subjects === []) {
            $subjects = self::FALLBACK_SUBJECTS;
        }

        return array_values(array_unique(array_merge($subjects, $used)));
    }
}
