<?php

namespace App\Services;

use Illuminate\Translation\FileLoader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseTranslationLoader extends FileLoader
{
    public function load($locale, $group, $namespace = null)
    {
        $lines = parent::load($locale, $group, $namespace);

        try {
            if (Schema::hasTable('translator_translations')) {
                $query = DB::table('translator_translations')
                    ->where('locale', $locale)
                    ->where('group', $group);

                if ($namespace && $namespace !== '*') {
                    $query->where('namespace', $namespace);
                } else {
                    $query->where(function ($q) {
                        $q->where('namespace', '*')->orWhereNull('namespace');
                    });
                }

                $dbLines = $query->pluck('text', 'item')->toArray();

                foreach ($dbLines as $item => $text) {
                    data_set($lines, $item, $text);
                }
            }
        } catch (\Throwable $e) {
            // Fallback to file translations if DB is unavailable
        }

        return $lines;
    }
}
