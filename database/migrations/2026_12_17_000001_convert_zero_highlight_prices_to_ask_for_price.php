<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        PageSection::where('section_key', 'highlights')->chunkById(100, function ($sections) {
            foreach ($sections as $sec) {
                $content = $sec->content ?? [];
                if (!is_array($content)) {
                    continue;
                }
                $changed = false;

                if (!empty($content['items']) && is_array($content['items'])) {
                    foreach ($content['items'] as $idx => $item) {
                        if (!is_array($item)) {
                            continue;
                        }
                        $lbl = strtolower(trim((string) ($item['label'] ?? '')));
                        $val = trim((string) ($item['value'] ?? ''));
                        if (str_contains($lbl, 'price') && $val === '0') {
                            $content['items'][$idx]['value'] = 'Ask for Price';
                            $changed = true;
                        }
                    }
                }

                foreach (['highlight_1', 'price'] as $key) {
                    if (array_key_exists($key, $content) && trim((string) $content[$key]) === '0') {
                        $content[$key] = 'Ask for Price';
                        $changed = true;
                    }
                }

                if ($changed) {
                    $sec->content = $content;
                    $sec->save();
                }
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty; manual Ask for Price values should remain intact.
    }
};

