<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class PortfolioTranslator
{
    public function translate(array $texts): array
    {
        $segments = [];
        $requests = [];

        foreach ($texts as $field => $text) {
            $parts = preg_split('/(\R+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            $segments[$field] = [];

            foreach ($parts as $index => $part) {
                if ($index % 2 === 1 || trim($part) === '') {
                    $segments[$field][] = ['literal' => $part];
                    continue;
                }

                while (mb_strlen($part) > 1800) {
                    $slice = mb_substr($part, 0, 1800);
                    $cut = mb_strrpos($slice, ' ');
                    $cut = $cut === false || $cut === 0 ? 1800 : $cut;
                    $requests[] = mb_substr($part, 0, $cut);
                    $segments[$field][] = ['request' => array_key_last($requests)];
                    $part = mb_substr($part, $cut);
                    if (preg_match('/^\s+/u', $part, $space)) {
                        $segments[$field][] = ['literal' => $space[0]];
                        $part = substr($part, strlen($space[0]));
                    }
                }

                if ($part !== '') {
                    $requests[] = $part;
                    $segments[$field][] = ['request' => array_key_last($requests)];
                }
            }
        }

        if ($requests === []) {
            return $texts;
        }

        $translated = [];
        foreach (array_chunk($requests, 20, true) as $batch) {
            $response = Http::connectTimeout(5)->timeout(90)->post(
                rtrim(config('portfolio.translation.url'), '/').'/translate',
                ['q' => array_values($batch), 'source' => 'id', 'target' => 'en', 'format' => 'text'],
            )->throw()->json('translatedText');

            if (! is_array($response) || count($response) !== count($batch)) {
                throw new RuntimeException('Respons terjemahan tidak lengkap.');
            }

            foreach (array_keys($batch) as $position => $key) {
                if (! is_string($response[$position]) || trim($response[$position]) === '') {
                    throw new RuntimeException('Respons terjemahan kosong.');
                }
                $translated[$key] = $response[$position];
            }
        }

        $result = [];
        foreach ($segments as $field => $parts) {
            $result[$field] = implode('', array_map(
                fn (array $part) => $part['literal'] ?? $translated[$part['request']],
                $parts,
            ));
        }

        return $result;
    }
}
