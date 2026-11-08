<?php

namespace App\Services\Audit;

/**
 * Mots-clés et lisibilité du contenu visible : expressions les plus
 * fréquentes (1, 2 et 3 mots), densité, présence dans les zones qui
 * comptent pour Google (titre, H1, description, URL), longueur des phrases.
 *
 * Mots vides français, anglais et espagnols exclus : sans cela « de »,
 * « la » et « the » trusteraient le classement.
 */
final class KeywordAnalysis
{
    private const STOPWORDS = [
        // français
        'a', 'à', 'ai', 'aie', 'ainsi', 'alors', 'au', 'aucun', 'aucune', 'aussi', 'autre', 'autres', 'aux', 'avant', 'avec', 'avez', 'avoir', 'bien',
        'c', 'ça', 'car', 'ce', 'ceci', 'cela', 'celle', 'celles', 'celui', 'cependant', 'ces', 'cet', 'cette', 'ceux', 'chaque', 'chez', 'ci', 'comme', 'comment',
        'd', 'dans', 'de', 'des', 'deux', 'doit', 'donc', 'dont', 'du', 'elle', 'elles', 'en', 'encore', 'entre', 'est', 'et', 'été', 'être', 'eu', 'eux',
        'fait', 'faire', 'fois', 'font', 'hors', 'ici', 'il', 'ils', 'j', 'je', 'jusqu', 'l', 'la', 'là', 'le', 'les', 'leur', 'leurs', 'lui', 'm', 'ma', 'mais',
        'me', 'même', 'mes', 'moi', 'mon', 'n', 'ne', 'ni', 'nos', 'notre', 'nous', 'on', 'ont', 'ou', 'où', 'par', 'parce', 'pas', 'peu', 'peut', 'plus',
        'pour', 'pourquoi', 'qu', 'quand', 'que', 'quel', 'quelle', 'quelles', 'quels', 'qui', 's', 'sa', 'sans', 'se', 'sera', 'ses', 'si', 'sien', 'son',
        'sont', 'sous', 'sur', 't', 'ta', 'te', 'tes', 'toi', 'ton', 'tous', 'tout', 'toute', 'toutes', 'très', 'tu', 'un', 'une', 'unes', 'uns', 'vos',
        'votre', 'vous', 'vu', 'y', 'déjà', 'ainsi', 'après', 'contre', 'depuis', 'pendant', 'selon', 'vers', 'voici', 'voilà', 'afin', 'lors', 'cas',
        // anglais
        'about', 'above', 'after', 'again', 'all', 'am', 'an', 'and', 'any', 'are', 'as', 'at', 'be', 'because', 'been', 'before', 'being', 'below',
        'between', 'both', 'but', 'by', 'can', 'could', 'did', 'do', 'does', 'doing', 'down', 'during', 'each', 'few', 'for', 'from', 'further', 'had',
        'has', 'have', 'having', 'he', 'her', 'here', 'hers', 'him', 'his', 'how', 'i', 'if', 'in', 'into', 'is', 'it', 'its', 'just', 'me', 'more', 'most',
        'my', 'no', 'nor', 'not', 'now', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'our', 'ours', 'out', 'over', 'own', 'same', 'she', 'should',
        'so', 'some', 'such', 'than', 'that', 'the', 'their', 'them', 'then', 'there', 'these', 'they', 'this', 'those', 'through', 'to', 'too', 'under',
        'until', 'up', 'very', 'was', 'we', 'were', 'what', 'when', 'where', 'which', 'while', 'who', 'whom', 'why', 'will', 'with', 'would', 'you',
        'your', 'yours', 'us', 'get', 'also', 'may', 'one', 'new',
        // espagnol
        'el', 'los', 'las', 'del', 'por', 'con', 'para', 'una', 'es', 'lo', 'su', 'sus', 'al', 'como', 'más', 'pero', 'sin', 'sobre', 'este', 'esta',
        'muy', 'ya', 'nuestro', 'nuestra', 'nuestros',
    ];

    /**
     * @return array<string, mixed>
     */
    public static function analyze(string $text, string $title, string $h1, string $description, string $url): array
    {
        // Les retours à la ligne (fins de blocs) sont conservés : ils
        // délimitent les phrases.
        $text = trim(preg_replace('/[ \t]+/u', ' ', $text) ?? '');
        $stop = array_flip(self::STOPWORDS);
        $tokens = [];
        $uni = [];
        $bi = [];
        $tri = [];

        // Une ligne = un bloc (titre, paragraphe, lien de menu…) : les
        // expressions ne doivent pas enjamber deux blocs voisins.
        foreach (preg_split('/\R/u', $text) ?: [] as $line) {
            $lineTokens = self::tokens($line);
            array_push($tokens, ...$lineTokens);
            self::count($lineTokens, $stop, $uni, $bi, $tri);
        }
        $total = count($tokens);

        $zones = [
            'title' => self::fold($title),
            'h1' => self::fold($h1),
            'description' => self::fold($description),
            'url' => self::fold(str_replace(['-', '_', '/', '.'], ' ', rawurldecode((string) parse_url($url, PHP_URL_PATH)))),
        ];

        $format = function (array $counts, int $min, int $limit, int $n) use ($total, $zones): array {
            arsort($counts);
            $out = [];
            foreach ($counts as $term => $count) {
                if ($count < $min || count($out) >= $limit) {
                    break;
                }
                $folded = self::fold((string) $term);
                $out[] = [
                    'term' => (string) $term,
                    'count' => $count,
                    'density' => $total > 0 ? round($count * $n / $total * 100, 2) : 0,
                    'inTitle' => self::contains($zones['title'], $folded),
                    'inH1' => self::contains($zones['h1'], $folded),
                    'inDescription' => self::contains($zones['description'], $folded),
                    'inUrl' => self::contains($zones['url'], $folded),
                ];
            }

            return $out;
        };

        $words = $format($uni, 2, 15, 1);
        $bigrams = $format($bi, 2, 10, 2);
        $trigrams = $format($tri, 2, 8, 3);

        // Expression principale : la plus fréquente des expressions de 2 mots
        // si elle revient assez, sinon le mot le plus fréquent.
        $primary = null;
        if ($bigrams !== [] && $bigrams[0]['count'] >= 3) {
            $primary = $bigrams[0];
        } elseif ($words !== []) {
            $primary = $words[0];
        }

        // Lisibilité : phrases et longueur moyenne.
        $sentences = array_values(array_filter(
            preg_split('/(?<=[.!?…])\s+|\s*[\r\n]+\s*/u', $text) ?: [],
            fn ($s) => count(self::tokens($s)) >= 3
        ));
        $sentenceWords = array_map(fn ($s) => count(self::tokens($s)), $sentences);
        $avg = $sentenceWords !== [] ? round(array_sum($sentenceWords) / count($sentenceWords), 1) : 0.0;
        $long = count(array_filter($sentenceWords, fn ($n) => $n > 25));

        $maxDensity = $words !== [] ? $words[0]['density'] : 0;

        return [
            'totalWords' => $total,
            'uniqueWords' => count(array_unique($tokens)),
            'words' => $words,
            'bigrams' => $bigrams,
            'trigrams' => $trigrams,
            'primary' => $primary,
            'maxDensity' => $maxDensity,
            'sentences' => count($sentences),
            'avgSentenceWords' => $avg,
            'longSentences' => $long,
            'readingMinutes' => max(1, (int) round($total / 230)),
            'loremIpsum' => (bool) preg_match('/lorem\s+ipsum|dolor\s+sit\s+amet/i', $text),
            'copyrightYear' => self::copyrightYear($text),
        ];
    }

    /**
     * @param  list<string>  $tokens
     * @param  array<string, int>  $stop
     * @param  array<string, int>  $uni
     * @param  array<string, int>  $bi
     * @param  array<string, int>  $tri
     */
    private static function count(array $tokens, array $stop, array &$uni, array &$bi, array &$tri): void
    {
        $n = count($tokens);
        for ($i = 0; $i < $n; $i++) {
            $w = $tokens[$i];
            $isStop = isset($stop[$w]);
            if (! $isStop && mb_strlen($w, 'UTF-8') >= 3 && ! is_numeric($w)) {
                $uni[$w] = ($uni[$w] ?? 0) + 1;
            }
            if ($isStop || is_numeric($w)) {
                continue;
            }
            if ($i + 1 < $n && ! isset($stop[$tokens[$i + 1]]) && ! is_numeric($tokens[$i + 1])) {
                $k = $w . ' ' . $tokens[$i + 1];
                $bi[$k] = ($bi[$k] ?? 0) + 1;
            }
            if ($i + 2 < $n && ! isset($stop[$tokens[$i + 2]]) && ! is_numeric($tokens[$i + 2])) {
                $k = $w . ' ' . $tokens[$i + 1] . ' ' . $tokens[$i + 2];
                $tri[$k] = ($tri[$k] ?? 0) + 1;
            }
        }
    }

    /**
     * @return list<string>
     */
    public static function tokens(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = str_replace(['’', '‘'], "'", $text);
        $parts = preg_split("/[^\\p{L}\\p{N}'-]+/u", $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $out = [];
        foreach ($parts as $p) {
            // l'agence → agence ; d'un → un
            if (preg_match("/^(?:[ldjmnstc]|qu|jusqu|lorsqu|puisqu)'(.+)$/u", $p, $m)) {
                $p = $m[1];
            }
            $p = trim($p, "'-");
            if ($p !== '') {
                $out[] = $p;
            }
        }

        return $out;
    }

    private static function fold(string $s): string
    {
        $s = mb_strtolower($s, 'UTF-8');
        if (class_exists(\Normalizer::class)) {
            $s = preg_replace('/\p{Mn}+/u', '', (string) \Normalizer::normalize($s, \Normalizer::FORM_D)) ?? $s;
        }

        return ' ' . trim(preg_replace("/[^\\p{L}\\p{N}]+/u", ' ', $s) ?? $s) . ' ';
    }

    private static function contains(string $zone, string $foldedTerm): bool
    {
        $t = trim($foldedTerm);

        return $t !== '' && str_contains($zone, ' ' . $t . ' ');
    }

    private static function copyrightYear(string $text): ?int
    {
        if (! preg_match_all('/(?:©|\(c\)|copyright)\s*(?:[^\d]{0,30})?((?:19|20)\d{2})(?:\s*[-–]\s*((?:19|20)\d{2}))?/iu', $text, $m, PREG_SET_ORDER)) {
            return null;
        }
        $year = 0;
        foreach ($m as $match) {
            $year = max($year, (int) $match[1], (int) ($match[2] ?? 0));
        }

        return $year ?: null;
    }
}
