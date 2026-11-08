<?php

namespace App\Services\Audit;

/**
 * Aperçu du résultat Google : Google ne coupe pas les titres au nombre de
 * caractères mais à la largeur affichée (≈ 580 px en Arial 20 px pour le
 * titre, ≈ 920 px en Arial 14 px pour la description, sur ordinateur).
 *
 * Les largeurs viennent des métriques Arial (unités pour 1 000 em). Les
 * lettres accentuées prennent la largeur de leur lettre de base.
 */
final class SerpPreview
{
    public const TITLE_PX = 580;

    public const TITLE_FONT = 20;

    public const DESC_PX = 920;

    public const DESC_FONT = 14;

    private const WIDTHS = [
        ' ' => 278, '!' => 278, '"' => 355, '#' => 556, '$' => 556, '%' => 889, '&' => 667, "'" => 191,
        '(' => 333, ')' => 333, '*' => 389, '+' => 584, ',' => 278, '-' => 333, '.' => 278, '/' => 278,
        '0' => 556, '1' => 556, '2' => 556, '3' => 556, '4' => 556, '5' => 556, '6' => 556, '7' => 556,
        '8' => 556, '9' => 556, ':' => 278, ';' => 278, '<' => 584, '=' => 584, '>' => 584, '?' => 556,
        '@' => 1015, 'A' => 667, 'B' => 667, 'C' => 722, 'D' => 722, 'E' => 667, 'F' => 611, 'G' => 778,
        'H' => 722, 'I' => 278, 'J' => 500, 'K' => 667, 'L' => 556, 'M' => 833, 'N' => 722, 'O' => 778,
        'P' => 667, 'Q' => 778, 'R' => 722, 'S' => 667, 'T' => 611, 'U' => 722, 'V' => 667, 'W' => 944,
        'X' => 667, 'Y' => 667, 'Z' => 611, '[' => 278, '\\' => 278, ']' => 278, '^' => 469, '_' => 556,
        '`' => 333, 'a' => 556, 'b' => 556, 'c' => 500, 'd' => 556, 'e' => 556, 'f' => 278, 'g' => 556,
        'h' => 556, 'i' => 222, 'j' => 222, 'k' => 500, 'l' => 222, 'm' => 833, 'n' => 556, 'o' => 556,
        'p' => 556, 'q' => 556, 'r' => 333, 's' => 500, 't' => 278, 'u' => 556, 'v' => 500, 'w' => 722,
        'x' => 500, 'y' => 500, 'z' => 500, '{' => 334, '|' => 260, '}' => 334, '~' => 584,
        '—' => 1000, '–' => 556, '·' => 278, '•' => 350, '’' => 222, '‘' => 222, '«' => 556, '»' => 556,
        '…' => 1000, '€' => 556, '©' => 737, '®' => 737, '™' => 1000, 'œ' => 944, 'Œ' => 1000, 'æ' => 889,
    ];

    public static function width(string $text, int $fontPx): int
    {
        $units = 0;
        foreach (mb_str_split($text, 1, 'UTF-8') as $ch) {
            $units += self::charWidth($ch);
        }

        return (int) round($units / 1000 * $fontPx);
    }

    /**
     * Texte tel que Google l'afficherait : coupé au dernier mot qui tient,
     * suivi de « … ».
     */
    public static function truncate(string $text, int $fontPx, int $maxPx): string
    {
        if (self::width($text, $fontPx) <= $maxPx) {
            return $text;
        }
        $budget = $maxPx * 1000 / $fontPx - self::charWidth('…');
        $units = 0;
        $out = '';
        foreach (mb_str_split($text, 1, 'UTF-8') as $ch) {
            $units += self::charWidth($ch);
            if ($units > $budget) {
                break;
            }
            $out .= $ch;
        }
        $cut = mb_strrpos($out, ' ', 0, 'UTF-8');
        if ($cut !== false && $cut > mb_strlen($out, 'UTF-8') * 0.6) {
            $out = mb_substr($out, 0, $cut, 'UTF-8');
        }

        return rtrim($out, " ,;:-–—|") . '…';
    }

    /**
     * @return array<string, mixed>
     */
    public static function build(string $title, string $description, string $url): array
    {
        $parts = parse_url($url);
        $crumbs = array_values(array_filter(explode('/', trim($parts['path'] ?? '', '/'))));
        $display = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '')
            . ($crumbs !== [] ? ' › ' . implode(' › ', array_map(fn ($c) => urldecode($c), array_slice($crumbs, 0, 3))) : '');

        $titlePx = self::width($title, self::TITLE_FONT);
        $descPx = self::width($description, self::DESC_FONT);

        return [
            'title' => $title,
            'titleDisplay' => $title === '' ? '' : self::truncate($title, self::TITLE_FONT, self::TITLE_PX),
            'titlePx' => $titlePx,
            'titleMaxPx' => self::TITLE_PX,
            'titleTruncated' => $titlePx > self::TITLE_PX,
            'description' => $description,
            'descriptionDisplay' => $description === '' ? '' : self::truncate($description, self::DESC_FONT, self::DESC_PX),
            'descriptionPx' => $descPx,
            'descriptionMaxPx' => self::DESC_PX,
            'descriptionTruncated' => $descPx > self::DESC_PX,
            'displayUrl' => $display,
            'host' => $parts['host'] ?? '',
        ];
    }

    private static function charWidth(string $ch): int
    {
        if (isset(self::WIDTHS[$ch])) {
            return self::WIDTHS[$ch];
        }
        $base = class_exists(\Normalizer::class)
            ? (string) \Normalizer::normalize($ch, \Normalizer::FORM_D)
            : (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $ch);
        $base = preg_replace('/[^A-Za-z]/', '', $base) ?? '';
        if ($base !== '' && isset(self::WIDTHS[$base[0]])) {
            return self::WIDTHS[$base[0]];
        }

        return 556;
    }
}
