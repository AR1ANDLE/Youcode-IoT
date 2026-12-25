<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f3f0">
    <title>Sign in | YouIoT</title>
    <link rel="stylesheet" href="/styles/style.css">
    <link rel="stylesheet" href="/styles/tailwind.css">
    <link rel="icon" href="/assets/youiot_favicon.ico" type="image/x-icon">
</head>

<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
        <section class="relative hidden min-h-screen overflow-hidden bg-[#f5f3f0] p-10 lg:flex lg:flex-col xl:p-14"
            aria-label="Monitorly introduction">
            <div class="pointer-events-none absolute -left-24 -top-20 h-80 w-80 rounded-full bg-[#ff5b00]/10 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 right-0 h-96 w-96 rounded-full bg-orange-200/40 blur-3xl"
                aria-hidden="true"></div>

            <a href="/index.php" class="relative z-10 inline-flex w-fit items-center gap-3 no-underline">
                <img src="/assets/logo.png" alt="YouIoT"
                    class="brand-logo">
            </a>

            <div class="relative z-10 my-auto max-w-xl py-16">
                <span class="inline-flex items-center gap-2 rounded-full border border-orange-200/80 bg-white/70 px-3.5 py-2 text-xs font-semibold tracking-wide text-[#c94700]">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    IOT MONITORING PLATFORM
                </span>

                <h1 class="mt-7 text-4xl font-semibold leading-[1.12] tracking-tight text-slate-950 sm:text-5xl xl:text-6xl">
                    Keep every connected system
                    <span class="text-[#ff5b00]">in view.</span>
                </h1>
                <p class="mt-6 max-w-lg text-base leading-7 text-slate-600 sm:text-lg">
                    A clearer way to monitor devices, understand sensor readings, and stay ahead of what needs attention.
                </p>

                <div class="mt-12 rounded-3xl border border-white/80 bg-white/75 p-5 shadow-xl shadow-slate-900/5 backdrop-blur sm:p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Your IoT workspace</p>
                            <p class="mt-1 text-xs text-slate-500">A simple view of your connected environment</p>
                        </div>
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-orange-50 text-[#ff5b00]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6" />
                                <circle cx="19" cy="7" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </span>
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-3">
                        <div class="rounded-2xl bg-[#f7f6f3] p-3.5">
                            <span class="mb-3 grid h-8 w-8 place-items-center rounded-xl bg-white text-[#ff5b00] shadow-sm">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <rect x="4" y="5" width="16" height="14" rx="2" />
                                    <path stroke-linecap="round" d="M8 9h8M8 13h5" />
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-slate-800">Devices</p>
                        </div>
                        <div class="rounded-2xl bg-[#f7f6f3] p-3.5">
                            <span class="mb-3 grid h-8 w-8 place-items-center rounded-xl bg-white text-[#ff5b00] shadow-sm">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3v18m0-18a3 3 0 0 0-3 3c0 1.2.7 2.2 1.7 2.7L8 13a4 4 0 1 0 8 0l-2.7-5.3A3 3 0 0 0 12 3Z" />
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-slate-800">Sensors</p>
                        </div>
                        <div class="rounded-2xl bg-[#f7f6f3] p-3.5">
                            <span class="mb-3 grid h-8 w-8 place-items-center rounded-xl bg-white text-[#ff5b00] shadow-sm">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 17V7m0 10h16M7 14l4-4 3 2 4-5" />
                                </svg>
                            </span>
                            <p class="text-xs font-semibold text-slate-800">Insights</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-slate-500">YouIoT · Connected, clear, in control.</p>
        </section>

        <section class="flex min-h-screen flex-col justify-center px-6 py-10 sm:px-12 lg:px-14 xl:px-20"
            aria-labelledby="login-title">
            <div class="mx-auto w-full max-w-md">
                <a href="/index.php" class="mb-10 inline-flex items-center gap-3 no-underline lg:hidden">
                    <img src="/assets/logo.png" alt="YouIoT"
                        class="brand-logo">
                </a>

                <p class="text-sm font-semibold uppercase tracking-[0.14em] text-[#c94700]">Welcome back</p>
                <h2 id="login-title" class="mt-3 text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">
                    Create an account
                </h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                    Enter your details to access the IoT workspace.
                </p>

                <form action="/index.php" method="post" class="mt-9 space-y-5">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                        <input id="name" name="name" type="text" autocomplete="name" required
                            placeholder="John Doe"
                            class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#ff5b00] focus:ring-4 focus:ring-orange-100">
                    </div>
                    
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                        <input id="email" name="email" type="email" autocomplete="username" required
                            placeholder="you@company.com"
                            class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#ff5b00] focus:ring-4 focus:ring-orange-100">
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-4">
                            <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                            <a href="#forgot-password"
                                class="text-sm font-semibold text-[#c94700] underline-offset-4 transition hover:text-[#c13e00] hover:underline">
                                Forgot password?
                            </a>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                            placeholder="Enter your password"
                            class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#ff5b00] focus:ring-4 focus:ring-orange-100">
                    </div>

                    <label class="flex w-fit cursor-pointer items-center gap-3 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-[#ff5b00] focus:ring-orange-200">
                        <span>Remember me</span>
                    </label>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#ff5b00] px-5 py-3.5 text-sm font-semibold text-black shadow-lg shadow-orange-900/15 transition hover:bg-[#db4f00] focus:outline-none focus:ring-4 focus:ring-orange-200">
                        Sign in
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </button>

                    <button type="button"
                        class="inline-flex w-full items-center justify-center text-xs font-semibold text-black transition hover:text-[#db4f00] focus:outline-none focus:ring-4 focus:ring-orange-200">
                        <a href="/pages/register.php" class="text-black hover:text-[#db4f00]">Create an account</a>
                    </button>
                </form>

                <div class="my-8 flex items-center gap-4">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span class="text-xs font-medium uppercase tracking-wider text-slate-400">Secure access</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>

                <p class="text-center text-sm leading-6 text-slate-500">
                    Access is limited to authorized members of your IoT workspace.
                </p>
            </div>
        </section>
    </main>
</body>

</html>