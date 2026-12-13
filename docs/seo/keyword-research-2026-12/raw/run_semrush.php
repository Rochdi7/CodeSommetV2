<?php
/**
 * Keyword research runner (docs/seo/keyword-research-2026-12). Wraps App\Services\Seo\SemrushService so the
 * project's budget guard, usage log and retry rules still apply.
 *
 *   php docs/seo/keyword-research-2026-12/raw/run_semrush.php <jobs.json> <unit-budget>
 *
 * Every response is saved as docs/seo/en/raw/<job-id>.json. A job whose file exists is skipped,
 * so a keyword set is never paid for twice. The API key is never written.
 */
$root = dirname(__DIR__, 4);
chdir($root);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$jobs = json_decode(file_get_contents($argv[1]), true);
$budget = (int) $argv[2];
$raw = __DIR__;
const COLS = ['keyword', 'volume', 'cpc', 'competitive_density', 'results', 'trend', 'intent', 'keyword_difficulty'];

$s = App\Services\Seo\SemrushService::make()->budget($budget, 40)->allowUnmeasured();
foreach ($jobs as $j) {
    $file = "$raw/{$j['id']}.json";
    if (is_file($file)) {
        echo "SKIP (already paid) {$j['id']}\n";
        continue;
    }
    $params = ['database' => $j['db']];
    if ($j['report'] === 'phrase_these') {
        $p = array_values(array_unique(array_map('trim', $j['phrases'])));
        sort($p);
        $params['phrase'] = implode(';', $p);
        $params['export_columns'] = COLS;
    } elseif ($j['report'] === 'resource_organic') {
        $params['target'] = $j['target'];
        $params['display_limit'] = $j['limit'];
        $params['display_sort'] = 'position_asc';
        $params['export_columns'] = ['keyword', 'position', 'previous_position', 'volume', 'cpc', 'url', 'traffic', 'keyword_difficulty', 'intent', 'triggered_serp_features', 'trend'];
        if (! empty($j['filter'])) {
            $params['display_filter'] = $j['filter'];
        }
    } elseif ($j['report'] === 'phrase_organic') {
        $params['phrase'] = $j['phrase'];
        $params['display_limit'] = $j['limit'];
    } else {
        $params['phrase'] = $j['phrase'];
        $params['display_limit'] = $j['limit'];
        $params['export_columns'] = COLS;
    }
    try {
        $r = $s->report($j['report'], $params);
    } catch (App\Services\Seo\Exceptions\SemrushBudgetExceeded $e) {
        echo 'BUDGET STOP: '.$e->getMessage()."\n";
        break;
    } catch (App\Services\Seo\Exceptions\SemrushException $e) {
        echo "ERROR {$j['id']}: ".$e->getMessage()."\n";
        continue;
    }
    unset($r['url']);
    file_put_contents($file, json_encode(['job' => $j] + $r, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    printf("%s rows=%d units=%s no_data=%s\n", $j['id'], count($r['rows']), $r['units'] ?? 'unknown', $r['no_data'] ? 'yes' : 'no');
}
$u = $s->usage();
printf("RUN: live_calls=%d units=%s budget=%d\n", $u['live_calls'], $u['units_used'] ?? ('>='.$u['units_used_known_part']), $u['budget_units']);
