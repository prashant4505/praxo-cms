<?php

declare(strict_types=1);

use Praxo\Core\Application;

require dirname(__DIR__) . '/vendor/autoload.php';

/** @var Application $app */
$app = require dirname(__DIR__) . '/bootstrap/app.php';

$app->boot();

$appName = $app->make(\Praxo\Core\Config::class)->get('app.name', 'Praxo CMS');
$version = Application::version();

?><!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars((string) $appName, ENT_QUOTES) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #0f172a;
            color: #e2e8f0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .card {
            text-align: center;
            padding: 3rem;
        }
        h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        p {
            color: #94a3b8;
        }
        .badge {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            background: #1e293b;
            font-size: 0.85rem;
            color: #38bdf8;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= htmlspecialchars((string) $appName, ENT_QUOTES) ?></h1>
        <p>Your CMS foundation is up and running.</p>
        <span class="badge">v<?= htmlspecialchars($version, ENT_QUOTES) ?></span>
    </div>
</body>
</html>
