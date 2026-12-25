<?php
require_once __DIR__ . "/../services/login.php";

use function App\Login\requireLogin;

requireLogin();

require_once __DIR__ . '/../services/getData.php';
require_once __DIR__ . '/../services/search.php';
use function getData\getDevices;
use function search\searchDevices;

$devices = getDevices();
$active_devices = 0;
$offline_devices = 0;

foreach ($devices as $device_status) {
    if ($device_status['status'] === 'En ligne')
        $active_devices++;
    if ($device_status['status'] === 'Hors ligne')
        $offline_devices++;
}

// Search and filter
if (isset($_GET['name'])) {
    $devices = searchDevices();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overview | YouIoT</title>
    <link rel="stylesheet" href="/styles/tailwind.css">
    <link rel="icon" href="/assets/youiot_favicon.ico" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="dashboard-layout">
    <header class="dashboard-header">
        <a href="/pages/home.php" class="dashboard-brand" aria-label="YouIoT home">
            <img src="/assets/logo.png" alt="YouIoT" class="brand-logo">
        </a>

        <nav class="dashboard-nav" aria-label="Main navigation">
            <a href="/pages/home.php" class="dashboard-nav-link is-active" aria-current="page">
                <span class="dashboard-nav-icon" aria-hidden="true">⌂</span>
                <span>Overview</span>
            </a>
            <a href="/pages/dashboard.php" class="dashboard-nav-link">
                <span class="dashboard-nav-icon" aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a href="/pages/devices.php" class="dashboard-nav-link">
                <span class="dashboard-nav-icon" aria-hidden="true">◈</span>
                <span>Manage devices</span>
            </a>
        </nav>

        <div class="dashboard-sidebar-status">
            <span class="status-pulse" aria-hidden="true"></span>
            <span>System operational</span>
        </div>
    </header>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <div>
                <p class="dashboard-eyebrow">IoT workspace</p>
                <h1 class="dashboard-heading">Overview</h1>
            </div>
            <form id="searchForm" action="/pages/home.php" class="dashboard-search">
                <label class="sr-only" for="device-search">Search devices by name</label>
                <span class="search-icon" aria-hidden="true">⌕</span>
                <input id="device-search" type="search" name="name" placeholder="Search devices..." required>
                <label class="sr-only" for="device-filter">Filter by status</label>
                <select id="device-filter" name="filter">
                    <option value="">All devices</option>
                    <option value="En ligne">En ligne</option>
                    <option value="Hors ligne">Hors ligne</option>
                    <option value="En maintenance">En maintenance</option>
                </select>
                <button type="submit">Search</button>
            </form>
        </header>

        <section class="dashboard-welcome">
            <div>
                <h2>Good morning, welcome back</h2>
                <p>Here’s the latest status of your connected devices.</p>
            </div>
            <a class="dashboard-manage-link" href="/pages/devices.php">
                <span aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-settings preview-icon">
                        <path
                            d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                        <circle cx="12" cy="12" r="3" />
                    </svg></span> Manage devices
            </a>
        </section>

        <section class="dashboard-stats" aria-label="Device summary">
            <article class="dashboard-stat-card">
                <div class="dashboard-stat-top">
                    <span class="dashboard-stat-icon total-icon" aria-hidden="true">◈</span>
                    <span class="dashboard-stat-label">Total devices</span>
                </div>
                <p class="dashboard-stat-value"><?= count($devices) ?></p>
                <p class="dashboard-stat-note">Registered in your workspace</p>
            </article>
            <article class="dashboard-stat-card">
                <div class="dashboard-stat-top">
                    <span class="dashboard-stat-icon online-icon" aria-hidden="true">↗</span>
                    <span class="dashboard-stat-label">Active devices</span>
                </div>
                <p class="dashboard-stat-value"><?= $active_devices ?></p>
                <p class="dashboard-stat-note"><span class="stat-indicator online-indicator"></span>Currently online</p>
            </article>
            <article class="dashboard-stat-card">
                <div class="dashboard-stat-top">
                    <span class="dashboard-stat-icon offline-icon" aria-hidden="true">⌁</span>
                    <span class="dashboard-stat-label">Offline devices</span>
                </div>
                <p class="dashboard-stat-value"><?= $offline_devices ?></p>
                <p class="dashboard-stat-note"><span class="stat-indicator offline-indicator"></span>Need attention</p>
            </article>
        </section>

        <section class="dashboard-devices-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h2>Devices</h2>
                    <p>Your connected device inventory</p>
                </div>
                <a href="/pages/devices.php" class="dashboard-view-link">View all <span aria-hidden="true">→</span></a>
            </div>

            <?php if (count($devices) > 0) { ?>
                <div class="dashboard-device-grid">
                    <?php foreach ($devices as $device) {
                        $online = $device['status'] === 'En ligne';
                        ?>
                        <article class="dashboard-device-card">
                            <div class="dashboard-device-card-top">
                                <span class="dashboard-device-icon" aria-hidden="true">◉</span>
                                <span class="dashboard-device-status <?= $online ? 'is-online' : 'is-offline' ?>">
                                    <span class="status-dot"></span>
                                    <?= $device['status'] ?>
                                </span>
                            </div>
                            <div class="dashboard-device-name">
                                <h3>
                                    <?= $device['name'] ?>
                                </h3>
                                <span>IoT device</span>
                            </div>
                            <div class="dashboard-device-details">
                                <p><span>Serial number</span><strong><?= $device['serial'] ?></strong></p>
                                <p><span>Location</span><strong><?= $device['location_name'] ?></strong></p>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <? } else { ?>
                <p class="dashboard-empty-state">There are no devices in the database.</p>
            <? } ?>
        </section>
    </main>

    <script type="module" src="/script/search.js"></script>
</body>

</html>