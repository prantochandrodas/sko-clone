<?php

namespace Database\Seeders;

use App\Helpers\Translations;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(resource_path('lang/keywords.json')), true, 512, JSON_THROW_ON_ERROR);
        Translation::query()->chunkById(200, function (Collection $translations): void {
            foreach ($translations as $translation) {
                $keyword = Translations::normalizeKeyword($translation->keyword);
                if ($keyword === '' || Translations::isExcludedKeyword($translation->keyword) || Translations::isExcludedKeyword($keyword)) {
                    $translation->delete();

                    continue;
                }
                if ($keyword !== $translation->keyword && Translation::query()->where('keyword', $keyword)->exists()) {
                    $translation->delete();

                    continue;
                }
                $english = str_starts_with(ltrim($translation->keyword), '।') ? ltrim($translation->en, '. ') : $translation->en;
                $translation->fill([
                    'keyword' => $keyword,
                    'bn' => Translations::normalizeKeyword($translation->bn),
                    'en' => Translations::normalizeKeyword($english),
                ]);
                if ($translation->isDirty()) {
                    $translation->save();
                }
            }
        });

        foreach ($catalog as $keyword => $values) {
            if (Translations::isExcludedKeyword($keyword)) {
                continue;
            }
            $keyword = Translations::normalizeKeyword($keyword);
            if ($keyword === '' || Translations::isExcludedKeyword($keyword)) {
                continue;
            }
            Translation::query()->firstOrCreate(['keyword' => $keyword], [
                'group' => 'interface',
                'bn' => Translations::normalizeKeyword($values['bn']),
                'en' => Translations::normalizeKeyword($values['en']),
            ]);
        }
        app(Translations::class)->forget();
    }
}
