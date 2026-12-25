<?php
require_once __DIR__ . "/../services/login.php";

use function App\Login\requireLogin;

requireLogin();

use function getData\getDevice;
use function getData\getLocations;
require_once __DIR__ . '/../services/getData.php';
$deviceInfo = getDevice(htmlspecialchars($_GET['id']));
$locations = getLocations();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify Device | YouIoT</title>
    <link rel="stylesheet" href="/styles/tailwind.css">
    <link rel="icon" href="/assets/youiot_favicon.ico" type="image/x-icon">
</head>

<body class="dashboard-layout">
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

    <main class="dashboard-main edit-main">
        <!-- Modal -->
        <div
            class="edit-card modal-animation w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

            <!-- Modal header -->
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900">
                        Modify Device
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Edit the information below.
                    </p>
                </div>
            </div>

            <!-- Modal body -->
            <form action="../services/modify.php" method="POST" id="creationmodal">
                <input type="hidden" name="id" value="<?= $_GET['id']?>">

                <div class="grid grid-cols-2 gap-5 px-6 py-6">

                    <!-- Device name -->
                    <div class="col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Device name
                        </label>

                        <input type="text" name="name" id="name" placeholder="Enter device name" required
                            value="<?= $deviceInfo['name'] ?>"
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                    </div>

                    <!-- Serial number -->
                    <div class="col-span-2 sm:col-span-1">
                        <label for="serial" class="mb-2 block text-sm font-semibold text-slate-700">
                            Serial number
                        </label>

                        <input type="text" name="serial" id="serial" placeholder="XX-0000" required
                            value="<?= $deviceInfo['serial'] ?>"
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                    </div>

                    <!-- Status -->
                    <div class="col-span-2 sm:col-span-1">
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                            Status
                        </label>

                        <select id="status" name="status" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                            <option value="En ligne" <?= $deviceInfo['status'] === "En ligne" ? 'selected' : "" ?>>En ligne
                            </option>
                            <option value="Hors ligne" <?= $deviceInfo['status'] === "Hors ligne" ? 'selected' : "" ?>>Hors
                                ligne</option>
                            <option value="En maintenance" <?= $deviceInfo['status'] === "En maintenance" ? 'selected' : "" ?>>En maintenance</option>
                        </select>
                    </div>

                    <!-- Location -->
                    <div class="col-span-2">
                        <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">
                            Location
                        </label>

                        <select name="location" id="location" required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                            <?php foreach ($locations as $location) { ?>
                                <option value="<?= $location['id'] ?>" <?= $location['name'] === $deviceInfo['location_name'] ? 'selected' : '' ?>>
                                    <?= $location['name'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                </div>

                <!-- Modal footer -->
                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:justify-end">

                    <button id="cancel-modal" type="button"
                        class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Cancel
                    </button>

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-pencil preview-icon">
                            <path
                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                            <path d="m15 5 4 4" />
                        </svg>
                        Modify
                    </button>

                </div>

            </form>

        </div>
    </main>
</body>

</html>