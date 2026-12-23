<?php

require_once 'services/getData.php';
use function getData\getDevices;

$devices = getDevices();
$active_devices = 0;
$offline_devices = 0;

foreach($devices as $device_status) {
    if($device_status['status'] === 'En ligne') $active_devices++;
    if($device_status['status'] === 'Hors ligne') $offline_devices++;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
        <header class="bg-slate-950 border-b border-slate-800">
        <nav class="max-w-7xl mx-auto px-6">
            <div class="flex h-16 items-center justify-between">

                <a href="/index.php" class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white font-bold">
                        IoT
                    </div>

                    <span class="text-lg font-semibold tracking-tight text-white">
                        Monitoring Platform
                    </span>
                </a>

                <ul class="flex items-center gap-2">
                    <li>
                        <a href="/index.php"
                           class="rounded-lg bg-blue-600/15 px-4 py-2 text-sm font-medium text-blue-400">
                            Overview
                        </a>
                    </li>

                    <li>
                        <a href=""
                           class="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                           Dashboard
                        </a>
                    </li>
                    
                    <li>
                        <a href="/pages/devices.php"
                        class="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
                            Manage Devices
                        </a>
                    </li>
                </ul>

                <div class="hidden sm:flex items-center gap-3">
                    <div class="h-2 w-2 rounded-full bg-emerald-400"></div>
                    <span class="text-sm text-slate-400">System operational</span>
                </div>

            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6">

        <!-- Stats -->
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <article class="rounded-xl border-l-4 border-indigo-500 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-medium uppercase tracking-wide text-slate-500">Total Devices</h2>
                <p class="mt-2 text-4xl font-bold text-slate-900"><?= count($devices) ?></p>
            </article>
            <article class="rounded-xl border-l-4 border-emerald-500 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-medium uppercase tracking-wide text-slate-500">Active Devices</h2>
                <p class="mt-2 text-4xl font-bold text-emerald-600"><?= $active_devices ?></p>
            </article>
            <article class="rounded-xl border-l-4 border-rose-500 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-medium uppercase tracking-wide text-slate-500">Offline Devices</h2>
                <p class="mt-2 text-4xl font-bold text-rose-600"><?= $offline_devices ?></p>
            </article>
        </section>

        <!-- Device list -->
        <section>
            <?php if(count($devices) > 0) { ?>
            <h2 class="mb-4 text-2xl font-semibold text-slate-900">Device Lists</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($devices as $device) {
                    $online = $device['status'] === 'En ligne';
                ?>
                <article class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <h3 class="text-lg font-semibold text-slate-900">
                            <?= $device['name'] ?>
                        </h3>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium
                            <?= $online ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                            <span class="h-1.5 w-1.5 rounded-full <?= $online ? 'bg-emerald-500' : 'bg-rose-500' ?>"></span>
                            <?= $device['status'] ?>
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-500">
                        Serial: <span class="font-mono text-slate-700"><?= $device['serial'] ?></span>
                    </p>
                    <p class="mt-3 text-sm text-slate-500" >Location: <span class="font-mono text-slate-700"><?= $device['location_name']?></span></p>
                </article>
                <?php } ?>
            </div>
            <?} else {?>
                <h2>There is no device in the database.</h2>
            <?}?>
        </section>

    </main>
</body>
</html>