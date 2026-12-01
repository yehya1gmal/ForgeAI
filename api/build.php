<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$payload = request_json();
$brief = clean_brief($payload['brief'] ?? null);
$projectType = $payload['projectType'] ?? 'web';
$validTypes = ['web', 'game', 'tool'];

if (!is_string($projectType) || !in_array($projectType, $validTypes, true)) {
    respond(['error' => 'Project type must be web, game, or tool.'], 422);
}

$definitions = [
    'web' => [
        'label' => 'Web product',
        'summary' => 'A responsive JavaScript application with PHP routes, request validation, and a connected user-facing output.',
        'modules' => ['Public interface', 'Account/dashboard views', 'PHP JSON API', 'Input validation', 'Responsive output states'],
        'files' => ['index.html', 'assets/app.js', 'assets/styles.css', 'api/build.php', 'api/health.php'],
    ],
    'game' => [
        'label' => 'Game',
        'summary' => 'A browser game plan with JavaScript runtime logic, input handling, PHP persistence hooks, and playable delivery output.',
        'modules' => ['Game loop', 'Keyboard and touch input', 'Level state', 'PHP leaderboard endpoint', 'Playable output'],
        'files' => ['index.html', 'assets/game.js', 'assets/styles.css', 'api/score.php', 'api/health.php'],
    ],
    'tool' => [
        'label' => 'Connected tool',
        'summary' => 'A JavaScript operations interface with PHP service routes, structured inputs, data contracts, and verified integration outputs.',
        'modules' => ['Workspace dashboard', 'Structured input intake', 'PHP service routes', 'Data contract validation', 'Output report'],
        'files' => ['index.html', 'assets/app.js', 'assets/styles.css', 'api/build.php', 'api/health.php'],
    ],
];

$definition = $definitions[$projectType];
$id = 'forge-' . strtolower($projectType) . '-' . substr(hash('sha256', $brief . microtime(true)), 0, 8);

respond([
    'id' => $id,
    'status' => 'ready',
    'title' => project_title($brief),
    'projectType' => $definition['label'],
    'brief' => $brief,
    'summary' => $definition['summary'],
    'stack' => [
        'frontend' => ['HTML5', 'CSS3', 'Vanilla JavaScript'],
        'backend' => ['PHP 8.1+', 'JSON API', 'Request validation'],
        'handoff' => ['Structured blueprint', 'File map', 'Implementation milestones'],
    ],
    'buildPlan' => [
        ['stage' => '01', 'name' => 'Intent', 'output' => 'Validated product brief'],
        ['stage' => '02', 'name' => 'System map', 'output' => $definition['modules']],
        ['stage' => '03', 'name' => 'Repository', 'output' => $definition['files']],
        ['stage' => '04', 'name' => 'Handoff', 'output' => 'Runnable JavaScript and PHP project package'],
    ],
]);
