<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tafsir;
use Illuminate\Support\Facades\Storage;

class ExportQuranTafsirToJson extends Command
{
    protected $signature = 'quran:export-tafsir';
    protected $description = 'Export Quran ayat with tafsir to a JSON file';

    public function handle()
    {
        $allTafsirs = Tafsir::all();

        $data = [];

        foreach ($allTafsirs as $tafsir) {
            $ayat = $tafsir->getQuranAyat();

            foreach ($ayat as $ayah) {
                $data[] = [
                    'ayah_key'     => "{$ayah->sura}:{$ayah->aya}",
                    'ayah_text'    => $ayah->text,
                    'tafsir_text'  => $tafsir->text,
                    'sura'         => (int) $ayah->sura,
                    'aya'          => (int) $ayah->aya,
                ];
            }
        }

        // حفظ إلى ملف داخل storage/app/public
        Storage::disk('local')->put('quran_data.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        $this->info("✅ Exported " . count($data) . " ayat with tafsir to storage/app/quran_data.json");
    }
}
