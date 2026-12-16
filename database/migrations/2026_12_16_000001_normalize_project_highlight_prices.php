<?php

use App\Models\PageSection;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $normalizePrice = function ($raw): string {
            $raw = trim((string) $raw);
            if ($raw === '') {
                return '0';
            }
            if (preg_match('/^(?:PKR|AED|RS\.?|USD|\$)?\s*([\d,]+(?:\.\d+)?)\s*(?!%)(lakh|lakhs|lac|lacs|crore|crores|cr|million|m|thousand|hazar|k)?\b/i', $raw, $pm)) {
                $numVal = (float) str_replace(',', '', $pm[1]);
                $unit = strtolower($pm[2] ?? '');
                $multiplier = match ($unit) {
                    'lakh', 'lakhs', 'lac', 'lacs' => 100000,
                    'crore', 'crores', 'cr'        => 10000000,
                    'million', 'm'                 => 1000000,
                    'thousand', 'hazar', 'k'       => 1000,
                    default                        => 1,
                };
                $computed = (int) round($numVal * $multiplier);
                return $computed > 0 ? (string) $computed : '0';
            }
            return '0';
        };

        PageSection::where('section_key', 'highlights')->chunkById(100, function ($sections) use ($normalizePrice) {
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
                        if (str_contains($lbl, 'price')) {
                            $newVal = $normalizePrice($item['value'] ?? '');
                            if (($item['value'] ?? '') !== $newVal) {
                                $content['items'][$idx]['value'] = $newVal;
                                $changed = true;
                            }
                        }
                    }
                }

                foreach (['highlight_1', 'price'] as $key) {
                    if (array_key_exists($key, $content) && trim((string) $content[$key]) !== '') {
                        $newVal = $normalizePrice($content[$key]);
                        if ((string) $content[$key] !== $newVal) {
                            $content[$key] = $newVal;
                            $changed = true;
                        }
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
        // Non-destructive
    }
};

