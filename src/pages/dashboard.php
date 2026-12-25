<?php
require_once __DIR__ . "/../services/getData.php";
require_once __DIR__ . "/../services/login.php";

use function App\Login\requireLogin;

requireLogin();

use function getData\connectDatabase;
use function getData\getTemperature;
$con = connectDatabase();
[$averageTemperature, $lowestTemperature, $highestTemperature] = getTemperature();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Dashboard | YouIoT</title>

    <link rel="stylesheet" href="/styles/style.css">
    <link rel="stylesheet" href="/styles/tailwind.css">
    <link rel="icon" href="/assets/youiot_favicon.ico" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="dashboard-layout">

    <!-- Navigation -->
    <header class="dashboard-header">
        <a href="/pages/home.php" class="dashboard-brand" aria-label="YouIoT home">
            <img src="/assets/logo.png" alt="YouIoT" class="brand-logo">
        </a>

        <nav class="dashboard-nav" aria-label="Main navigation">
            <a href="/pages/home.php" class="dashboard-nav-link">
                <span class="dashboard-nav-icon" aria-hidden="true">⌂</span>
                <span>Overview</span>
            </a>
            <a href="/pages/dashboard.php" class="dashboard-nav-link is-active" aria-current="page">
                <span class="dashboard-nav-icon" aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a href="/pages/devices.php" class="dashboard-nav-link ">
                <span class="dashboard-nav-icon" aria-hidden="true">◈</span>
                <span>Manage devices</span>
            </a>
        </nav>

        <div class="dashboard-sidebar-status">
            <span class="status-pulse" aria-hidden="true"></span>
            <span>System operational</span>
        </div>
    </header>

    <main class="dashboard-main live-dashboard-page">
        <header class="live-dashboard-heading">
            <div>
                <p class="live-dashboard-eyebrow">Sensor monitoring</p>
                <h1>Live dashboard</h1>
                <p>Track temperature patterns across your connected sensors.</p>
            </div>
        </header>

        <section class="live-temperature-summary" aria-label="Temperature summary">
            <article class="live-temperature-card live-temperature-card-average">
                <div class="live-temperature-card-top">
                    <span class="live-temperature-icon" aria-hidden="true">°</span>
                    <span class="live-temperature-label">Average reading</span>
                </div>
                <h2>Average Temperature</h2>
                <div id="temperature-display" class="live-temperature-value">
                    <span id="temperature-value"><?= $averageTemperature ?></span>
                    <span class="live-temperature-unit">°C</span>
                </div>
                <p class="live-temperature-note">Average across your monitored sensors</p>
            </article>

            <article class="live-temperature-card">
                <div class="live-temperature-card-top">
                    <span class="live-temperature-icon" aria-hidden="true">↓</span>
                    <span class="live-temperature-label">Minimum reading</span>
                </div>
                <h2>Lowest Temperature</h2>
                <div id="lowest-temperature-display" class="live-temperature-value">
                    <span id="lowest-temperature-value"><?= $lowestTemperature ?></span>
                    <span class="live-temperature-unit">°C</span>
                </div>
                <p class="live-temperature-note">Lowest temperature recorded</p>
            </article>

            <article class="live-temperature-card">
                <div class="live-temperature-card-top">
                    <span class="live-temperature-icon" aria-hidden="true">↑</span>
                    <span class="live-temperature-label">Maximum reading</span>
                </div>
                <h2>Highest Temperature</h2>
                <div id="highest-temperature-display" class="live-temperature-value">
                    <span id="highest-temperature-value"><?= $highestTemperature ?></span>
                    <span class="live-temperature-unit">°C</span>
                </div>
                <p class="live-temperature-note">Highest temperature recorded</p>
            </article>
        </section>

        <section id="liveDashboard" class="live-dashboard-panels" aria-label="Live sensor controls">
            <article class="live-current-reading-card">
                <div class="live-temperature-card-top">
                    <span class="live-temperature-icon" aria-hidden="true">°</span>
                    <span class="live-temperature-label">Current measurement</span>
                </div>
                <h2>Live sensor reading</h2>
                <div id="live-temperature-display" class="live-temperature-value">
                    <span id="live-temperature-value"></span>
                    <span class="live-temperature-unit"></span>
                </div>
                <p class="live-temperature-note">Current sensor reading and location</p>
            </article>

            <article class="live-dashboard-selection-card">
                <header class="live-dashboard-selection-heading">
                    <div>
                        <h2>Choose a data source</h2>
                        <p>Select a device and sensor to monitor.</p>
                    </div>
                </header>
                <div class="live-dashboard-selection-grid">
                    <section id="device-selection" class="live-dashboard-selection-group">
                        <h3>Device selection</h3>
                        <button>Select a device</button>
                    </section>
                    <section class="live-dashboard-selection-group">
                        <h3>Sensor selection</h3>
                        <button class="cursor-not-allowed" disabled>Select a sensor</button>
                    </section>
                </div>
            </article>
        </section>

    </main>



</body>

</html>