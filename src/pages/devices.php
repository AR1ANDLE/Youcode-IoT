<?php
    echo 'hello';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Platform</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
    </style>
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

                <button
                    id="open-modal"
                    type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m7-7H5"/>
                    </svg>

                    Add new device
                </button>

            </div>
        </section>

        <!-- Content card -->
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Device inventory</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your registered devices.
                    </p>
                </div>

                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-width="2"/>
                        <path stroke-linecap="round" stroke-width="2" d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="search"
                        placeholder="Search devices..."
                        class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50 sm:w-64">
                </div>
            </div>

            <!-- Empty state -->
            <div class="flex flex-col items-center justify-center px-6 py-20 text-center">

                <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="4" y="4" width="16" height="16" rx="3" stroke-width="1.7"/>
                        <path stroke-linecap="round" stroke-width="1.7" d="M9 9h6v6H9zM9 2v2m6-2v2M9 20v2m6-2v2M2 9h2m-2 6h2m16-6h2m-2 6h2"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-slate-900">
                    No devices to display
                </h3>

                <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">
                    Start monitoring your environment by adding your first IoT device.
                </p>

                <button
                    type="button"
                    onclick="openModal()"
                    class="mt-6 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    Add your first device →
                </button>

            </div>
        </section>

    </main>

    <!-- Modal overlay -->
    <div
        id="crud-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm"
        aria-hidden="true">

        <!-- Modal -->
        <div
            class="modal-animation w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

            <!-- Modal header -->
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">

                <div>
                    <h2 class="text-lg font-bold tracking-tight text-slate-900">
                        Create new product
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Fill in the information below.
                    </p>
                </div>

                <button
                    id="close-modal"
                    type="button"
                    aria-label="Close modal"
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m6 18 12-12M6 6l12 12"/>
                    </svg>

                </button>
            </div>

            <!-- Modal body -->
            <form action="#" method="POST">

                <div class="grid grid-cols-2 gap-5 px-6 py-6">

                    <!-- Name -->
                    <div class="col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Product name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            placeholder="Enter product name"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                    </div>

                    <!-- Price -->
                    <div class="col-span-2 sm:col-span-1">
                        <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">
                            Price
                        </label>

                        <input
                            type="number"
                            name="price"
                            id="price"
                            placeholder="2999"
                            min="0"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                    </div>

                    <!-- Category -->
                    <div class="col-span-2 sm:col-span-1">
                        <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">
                            Category
                        </label>

                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                            <option value="" selected disabled>Select category</option>
                            <option value="TV">TV / Monitors</option>
                            <option value="PC">PC</option>
                            <option value="GA">Gaming / Console</option>
                            <option value="PH">Phones</option>

                        </select>
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Write a short product description..."
                            class="w-full resize-none rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-50"></textarea>
                    </div>

                </div>

                <!-- Modal footer -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:justify-end">

                    <button
                        id="cancel-modal"
                        type="button"
                        class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 5v14m7-7H5"/>
                        </svg>

                        Create product
                    </button>

                </div>

            </form>

        </div>
    </div>

    <!-- Modal JavaScript -->
    <script>
        const modal = document.getElementById('crud-modal');

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        }

        document.getElementById('open-modal').addEventListener('click', openModal);
        document.getElementById('close-modal').addEventListener('click', closeModal);
        document.getElementById('cancel-modal').addEventListener('click', closeModal);

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    </script>

</body>
</html>
