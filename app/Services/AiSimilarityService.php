<?php

namespace App\Services;

use App\Models\MataKuliah;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiSimilarityService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY', ''));
    }

    /**
     * Compare student's MBKM competencies with all course CPLs and return an array of scores.
     *
     * @param string $kompetensiMahasiswa Extracted text from PDF logbook/syllabus
     * @param \Illuminate\Database\Eloquent\Collection $mataKuliahList List of courses
     * @return array
     */
    public function getRecommendations(string $kompetensiMahasiswa, $mataKuliahList): array
    {
        $recommendations = [];

        foreach ($mataKuliahList as $mk) {
            $scoreData = $this->calculateSimilarity($kompetensiMahasiswa, $mk->deskripsi_cpl);
            
            $recommendations[] = [
                'mata_kuliah_id' => $mk->id,
                'ai_similarity_score' => $scoreData['score'],
                'catatan_kaprodi' => $scoreData['alasan'] ?? null,
            ];
        }

        // Sort recommendations by score descending
        usort($recommendations, function ($a, $b) {
            return $b['ai_similarity_score'] <=> $a['ai_similarity_score'];
        });

        return $recommendations;
    }

    /**
     * Call Gemini API to get similarity score between two texts.
     *
     * @param string $textA
     * @param string $textB
     * @return array ['score' => int, 'alasan' => string]
     */
    protected function calculateSimilarity(string $textA, string $textB): array
    {
        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is not set. Returning mock score.');
            return ['score' => rand(40, 95), 'alasan' => '[MOCK] API key not configured.'];
        }

        $prompt = "Kamu adalah sistem pakar akademik pencocokan kompetensi. "
                . "Bandingkan Kompetensi Kegiatan MBKM Mahasiswa (Teks A) dengan Capaian Pembelajaran Lulusan (CPL) Mata Kuliah (Teks B).\n\n"
                . "Teks A (Kompetensi Magang/MBKM):\n\"\"\"\n{$textA}\n\"\"\"\n\n"
                . "Teks B (CPL Mata Kuliah):\n\"\"\"\n{$textB}\n\"\"\"\n\n"
                . "Tugasmu:\n"
                . "1. Analisis kemiripan kompetensi, keterampilan, dan pengetahuan yang didapat dari Teks A dengan tuntutan Teks B.\n"
                . "2. Berikan skor kecocokan dari 0 sampai 100 (integer).\n"
                . "3. Berikan alasan singkat (maksimal 2 kalimat) mengapa kamu memberikan skor tersebut.\n\n"
                . "PENTING: Jawab HANYA menggunakan format JSON yang valid persis seperti ini tanpa markdown tambahan:\n"
                . '{"score": 85, "alasan": "Terdapat keselarasan kuat antara kompetensi X dan tuntutan Y."}';

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.2, // Low temperature for more deterministic/consistent output
                    'responseMimeType' => 'application/json',
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract text from Gemini response
                $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
                
                // Parse JSON
                $result = json_decode($responseText, true);
                
                if (json_last_error() === JSON_ERROR_NONE && isset($result['score'])) {
                    return [
                        'score' => (int) $result['score'],
                        'alasan' => $result['alasan'] ?? 'Dinilai oleh AI',
                    ];
                }
                
                Log::error('Failed to parse JSON from Gemini response: ' . $responseText);
            } else {
                Log::error('Gemini API Error: ' . $response->body());
            }

        } catch (\Exception $e) {
            Log::error('Exception in Gemini API Call: ' . $e->getMessage());
        }

        // Fallback in case of error
        return ['score' => 0, 'alasan' => 'Gagal terhubung ke layanan AI.'];
    }
}
