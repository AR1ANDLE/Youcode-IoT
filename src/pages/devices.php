<?php
use function getData\getDevices;
use function getData\getLocations;

session_start();

require_once __DIR__ . '/../services/getData.php';

$locations = getLocations();
$devices = getDevices();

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

$devices = is_array($devices) ? $devices : [];
$locations = is_array($locations) ? $locations : [];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Platform</title>
    <link rel="stylesheet" href="/styles/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

    <!-- Navigation -->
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
                            class="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">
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
                            class="rounded-lg bg-blue-600/15 px-4 py-2 text-sm font-medium text-blue-400">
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

    <!-- Main content -->
    <main class="max-w-7xl mx-auto px-6 py-12">

        <!-- Page heading -->
        <section class="mb-10">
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
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5" />
                    </svg>

                    Add new device
                </button>

            </div>
        </section>

        <!-- Device inventory -->
        <section id="deviceSection" class="rounded-xl border border-slate-200 bg-white shadow-sm">

            <div
                class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Device inventory</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your registered devices.
                    </p>
                </div>

                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="2" />
                        <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4" />
                    </svg>

                    <input type="search" placeholder="Search devices..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 sm:w-64">
                </div>
            </div>

            <?php if (count($devices) > 0) { ?>
                <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($devices as $device) {
                        $online = ($device['status'] ?? '') === 'En ligne';
                    ?>
                        <article id="<?= $device['id'] ?>" class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg font-semibold text-slate-900">
                                    <?= htmlspecialchars($device['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </h3>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium
                                    <?= $online ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                                    <span class="h-1.5 w-1.5 rounded-full <?= $online ? 'bg-emerald-500' : 'bg-rose-500' ?>"></span>
                                    <?= htmlspecialchars($device['status'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <p class="mt-3 text-sm text-slate-500">
                                Serial:
                                <span class="font-mono text-slate-700">
                                    <?= htmlspecialchars($device['serial'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </p>

                            <p class="mt-3 text-sm text-slate-500">
                                Location:
                                <span class="font-mono text-slate-700">
                                    <?= htmlspecialchars($device['location_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </p>
                            <div class="flex w-full my-2 items-center gap-2">
                                <button type="button" data-id="modify" class="w-full px-1 py-1 my-1 bg-blue-600 rounded-lg text-white">Modify Device</button>
                                <button type="button" data-id="delete"class=" w-full px-1 py-1 my-1 bg-red-600 rounded-lg text-white">Delete Device</button>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p class="px-6 py-8 text-sm text-slate-500">There is no device in the database.</p>
            <?php } ?>
        </section>

    </main>

    <!-- Modal overlay -->
    <div id="crud-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm">

        <!-- Modal -->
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
                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:justify-end">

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

    <!-- Modal JavaScript -->
    <script type="module" src="/script/modal.js"></script>
    <script type="module" src="/script/modify.js"></script>
    <script type="module" src="/script/delete.js"></script>

</body>

</html>