<?php
require_once __DIR__ . "/../services/login.php";

use function App\Login\requireLogin;

requireLogin();

require_once __DIR__ . '/../services/getData.php';
require_once __DIR__ .'/../services/search.php';

use function getData\getDevices;
use function getData\getLocations;
use function search\searchDevices;

session_start();


// Retrieve data
$locations = getLocations();
$devices = getDevices();

// Session alerts
$nameError = $_SESSION['name'] ?? null;
$serialError = $_SESSION['serial'] ?? null;
$databaseError = $_SESSION['database_error'] ?? null;
$success = $_SESSION['success'] ?? false;

unset(
    $_SESSION['name'],
    $_SESSION['serial'],
    $_SESSION['database_error'],
    $_SESSION['success']
);

$errors = array_filter([$nameError, $serialError, $databaseError]);

if (!empty($errors)) {
    $alert = [
        'title' => 'Unable to create device',
        'text' => implode("\n", $errors),
        'icon' => 'error'
    ];
} elseif ($success === true) {
    $alert = [
        'title' => 'Success!',
        'text' => 'Device added successfully.',
        'icon' => 'success'
    ];
} else {
    $alert = null;
}

// Ensure arrays
$devices = is_array($devices) ? $devices : [];
$locations = is_array($locations) ? $locations : [];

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
    <title>Manage Devices | YouIoT</title>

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
            <a href="/pages/dashboard.php" class="dashboard-nav-link">
                <span class="dashboard-nav-icon" aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>
            <a href="/pages/devices.php" class="dashboard-nav-link is-active" aria-current="page">
                <span class="dashboard-nav-icon" aria-hidden="true">◈</span>
                <span>Manage devices</span>
            </a>
        </nav>

        <div class="dashboard-sidebar-status">
            <span class="status-pulse" aria-hidden="true"></span>
            <span>System operational</span>
        </div>
    </header>

    <!-- Main content -->
    <main class="dashboard-main devices-main">

        <!-- Page heading -->
        <section class="page-intro mb-10">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-600">
                        Device management
                    </p>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                        Manage your devices
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                        Manage, organize and monitor all your connected IoT devices from one place.
                    </p>
                </div>

                <button id="open-modal" type="button"
                    class="w-xl flex gap-1 items-center h-16 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5" />
                    </svg>

                    Add new device
                </button>

            </div>
        </section>

        <!-- Device inventory -->
        <section id="deviceSection" class="dashboard-devices-panel inventory-panel">

            <div class="dashboard-panel-heading inventory-toolbar">

                <div>
                    <h2 class="font-semibold text-slate-900">Device inventory</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your registered devices.
                    </p>
                </div>

                <!-- Search form -->
                <form id="searchForm" action="/pages/devices.php" method="GET"
                    class="inventory-search-form flex flex-col gap-2 sm:flex-row">

                    <input
                        type="search"
                        name="name"
                        placeholder="Search devices..."
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white py-2.5 px-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 sm:w-52">

                    <select name="filter"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                        <option value="En ligne">En ligne</option>
                        <option value="Hors ligne">Hors ligne</option>
                        <option value="En maintenance">En maintenance</option>
                    </select>

                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                        Search
                    </button>

                </form>

            </div>

            <!-- Device cards -->
            <?php if (count($devices) > 0) { ?>

                <div class="dashboard-device-grid device-inventory-grid">

                    <?php foreach ($devices as $device) {
                        $online = ($device['status'] ?? '') === 'En ligne';
                    ?>

                        <article id="<?= htmlspecialchars((string) $device['id'], ENT_QUOTES, 'UTF-8') ?>"
                            class="dashboard-device-card rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                            <div class="dashboard-device-card-top">
                                <span class="dashboard-device-icon" aria-hidden="true">◉</span>
                                <span class="dashboard-device-status <?= $online ? 'is-online' : 'is-offline' ?>">
                                    <span class="status-dot"></span>
                                    <?= htmlspecialchars($device['status'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <div class="dashboard-device-name">
                                <h3><?= htmlspecialchars($device['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                                <span>IoT device</span>
                            </div>

                            <div class="dashboard-device-details">
                                <p>
                                    <span>Serial number</span>
                                    <strong><?= htmlspecialchars($device['serial'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                                </p>
                                <p>
                                    <span>Location</span>
                                    <strong><?= htmlspecialchars($device['location_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                                </p>
                            </div>

                            <div class="device-card-actions flex w-full items-center gap-2">
                                <button type="button" data-id="modify"
                                    class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                                    Modify Device
                                </button>
                                <button type="button" data-id="delete"
                                    class="w-full rounded-lg border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                    Delete Device
                                </button>
                            </div>
                        </article>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <p class="px-6 py-8 text-sm text-slate-500">
                    No devices found.
                </p>

            <?php } ?>

        </section>

    </main>

    <!-- Modal overlay -->
    <div id="crud-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm">

        <div class="modal-animation w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

            <!-- Modal header -->
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900">
                        Create new device
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Fill in the information below.
                    </p>
                </div>

                <button id="close-modal" type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m6 18 12-12M6 6l12 12" />
                    </svg>

                </button>

            </div>

            <!-- Modal body -->
            <form action="../services/create.php" method="POST" id="creationmodal">

                <div class="grid grid-cols-2 gap-5 px-6 py-6">

                    <!-- Device name -->
                    <div class="col-span-2">

                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Device name
                        </label>

                        <input type="text" name="name" id="name" placeholder="Enter device name" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    </div>

                    <!-- Serial number -->
                    <div class="col-span-2 sm:col-span-1">

                        <label for="serial" class="mb-2 block text-sm font-semibold text-slate-700">
                            Serial number
                        </label>

                        <input type="text" name="serial" id="serial" placeholder="XX-0000" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    </div>

                    <!-- Status -->
                    <div class="col-span-2 sm:col-span-1">

                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                            Status
                        </label>

                        <select id="status" name="status" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                            <option value="" selected disabled>Select status</option>
                            <option value="En ligne">En ligne</option>
                            <option value="Hors ligne">Hors ligne</option>
                            <option value="En maintenance">En maintenance</option>

                        </select>

                    </div>

                    <!-- Location -->
                    <div class="col-span-2">

                        <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">
                            Location
                        </label>

                        <select name="location" id="location" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                            <option value="" selected disabled>Select location</option>

                            <?php foreach ($locations as $location) { ?>

                                <option value="<?= htmlspecialchars((string) ($location['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($location['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php } ?>

                        </select>

                    </div>

                </div>

                <!-- Modal footer -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:justify-end">

                    <button id="cancel-modal" type="button"
                        class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Cancel
                    </button>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5" />
                        </svg>

                        Create device

                    </button>

                </div>

            </form>

        </div>
    </div>

    <!-- Session alerts -->
    <?php if ($alert !== null) { ?>

        <script>
            Swal.fire({
                title: <?= json_encode($alert['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                text: <?= json_encode($alert['text'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                icon: <?= json_encode($alert['icon'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                confirmButtonText: 'Confirm'
            });
        </script>

    <?php } ?>

    <!-- JavaScript -->
    <script type="module" src="/script/modal.js"></script>
    <script type="module" src="/script/modify.js"></script>
    <script type="module" src="/script/delete.js"></script>
    <script type="module" src="/script/search.js"></script>

</body>

</html>
