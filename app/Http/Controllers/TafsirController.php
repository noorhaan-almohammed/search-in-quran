<?php

namespace App\Http\Controllers;

use App\Models\Quran;
use App\Models\Tafsir;
use Illuminate\Http\Request;

class TafsirController extends Controller
{
    public function show($sura, $aya)
    {
        $ayahKey = "$sura:$aya";

        // البحث في جدول tafsir (SQLite)
        $tafsir = Tafsir::whereRaw("',' || ayah_keys || ',' LIKE ?", ["%,$ayahKey,%"])->first();

        // البحث في جدول quran (MySQL)
        $ayah = Quran::where('sura', $sura)->where('aya', $aya)->first();

        if (!$tafsir || !$ayah) {
            return response()->json([
                'message' => 'الآية أو التفسير غير موجود.'
            ], 404);
        }

        return response()->json([
            'ayah_key' => $ayahKey,
            'tafsir_text' => $tafsir->text,
            'ayah_text' => $ayah->text,
            'sura' => (int) $sura,
            'aya' => (int) $aya,
            'data' => $tafsir
        ]);
    }
    public function search(Request $request)
    {
        $question = $request->input('question');

        if (!$question) {
            return response()->json(['error' => 'السؤال مطلوب.'], 400);
        }

        $escapedQuestion = escapeshellarg($question);

        $command = "python ../rag-quran/search_faiss.py $escapedQuestion";

        $descriptorspec = [
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($command, $descriptorspec, $pipes);

        if (!is_resource($process)) {
            return response()->json(['error' => 'تعذر تشغيل السكريبت.'], 500);
        }

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $errors = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $return_value = proc_close($process);

        if ($return_value !== 0) {
            // حاول تفسير رسالة الخطأ أو إخراج السكريبت
            return response()->json([
                'error' => 'حدث خطأ أثناء معالجة السؤال.',
                'details' => $output ?: $errors,
            ], 500);
        }

        $results = json_decode($output, true);

        if ($results === null) {
            return response()->json(['error' => 'فشل في تحليل نتائج البحث JSON.'], 500);
        }

        // تحقق إذا كانت النتائج تحتوي على خطأ من السكريبت Python
        if (isset($results['error'])) {
            return response()->json(['error' => $results['error'], 'trace' => $results['trace'] ?? null], 500);
        }

        return response()->json([
            'question' => $question,
            'results' => $results,
        ]);
    }
}
