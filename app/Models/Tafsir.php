<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tafsir extends Model
{
    protected $connection = 'quran_sqlite';
    protected $table = 'tafsir';
    public $timestamps = false;

    protected $guarded = [
        'ayah_key',
        'group_ayah_key',
        'from_ayah',
        'to_ayah',
        'ayah_keys',
        'text',
    ];
public function getQuranAyat()
{
    $keys = explode(',', $this->ayah_keys);
    $ayat = collect();

    foreach ($keys as $key) {
        // التأكد أن التنسيق صحيح "سورة:آية"
        if (!str_contains($key, ':')) {
            continue;
        }

        [$sura, $aya] = explode(':', $key);

        if (!is_numeric($sura) || !is_numeric($aya)) {
            continue;
        }

        $match = Quran::where('sura', $sura)
            ->where('aya', $aya)
            ->first();

        if ($match) {
            $ayat->push($match);
        }
    }

    return $ayat;
}

    public static function getTafsirWithAyah($ayahKey)
    {
        [$sura, $aya] = explode(':', $ayahKey);

        // نبحث عن التفسير الذي يحتوي على ayah_key ضمن ayah_keys (كجزء مستقل)
        $tafsir = self::whereRaw("',' || ayah_keys || ',' LIKE ?", ["%,$ayahKey,%"])->first();

        // استرجاع الآية من جدول quran
        $ayah = \App\Models\Quran::where('sura', $sura)
            ->where('aya', $aya)
            ->first();

        if (!$tafsir || !$ayah) {
            return null;
        }

        return [
            'ayah_key' => $ayahKey,
            'tafsir_text' => $tafsir->text,
            'ayah_text' => $ayah->text,
            'sura' => (int) $sura,
            'aya' => (int) $aya,
        ];
    }

}
