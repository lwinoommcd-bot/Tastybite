<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] } } } }</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('title', 'Admin Panel')</title>
</head>

<body class="bg-zinc-50 font-sans text-zinc-900 antialiased">
    <!-- Desktop sidebar -->
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-zinc-200 bg-white lg:flex">
        <div class="flex h-16 items-center border-b border-zinc-200 px-6">
            <a href="" class="flex items-center gap-2.5 font-semibold tracking-tight">
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-900 text-sm font-bold text-white">A</span>
                <span>TastyBite Admin</span>
            </a>
        </div>
        <nav class="flex-1 space-y-1 p-4">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-zinc-900 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Orders -->
            <a href="{{ route('admin.orders.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.orders*') ? 'bg-zinc-900 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <span>Orders</span>
            </a>

            <!-- Food Menu -->
            <a href="{{ route('admin.food.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.food*') ? 'bg-zinc-900 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2" />
                    <path d="M7 2v20" />
                    <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7" />
                </svg>
                <span>Food Menu</span>
            </a>

            <!-- Categories -->
            <a href="{{ route('admin.categories.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.categories*') ? 'bg-zinc-900 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                    <line x1="7" y1="7" x2="7.01" y2="7" />
                </svg>
                <span>Categories</span>
            </a>

            <!-- Users -->
            <a href="{{ route('admin.users.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.users*') ? 'bg-zinc-900 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950' }}">
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>Users</span>
            </a>
        </nav>
        <div class="border-t border-zinc-200 p-4">
            <div class="flex items-center gap-3 rounded-xl p-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-100 text-xs font-semibold">AD
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">Admin User</p>
                    <p class="truncate text-xs text-zinc-500">admin@example.com</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Mobile sidebar -->
    <div id="sidebarBackdrop" class="fixed inset-0 z-40 hidden bg-zinc-950/30 lg:hidden" aria-hidden="true"></div>
    <aside id="mobileSidebar"
        class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-zinc-200 bg-white transition-transform duration-200 lg:hidden">
        <div class="flex h-16 items-center justify-between border-b border-zinc-200 px-5">
            <a href="index.html" class="flex items-center gap-2.5 font-semibold tracking-tight"><span
                    class="flex h-8 w-8 items-center justify-center rounded-lg bg-zinc-900 text-sm font-bold text-white">A</span><span>AdminKit</span></a>
            <button id="closeSidebar" type="button"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900"
                aria-label="Close menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg></button>
        </div>
        <nav class="flex-1 space-y-1 p-4"><a href="index.html"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition bg-zinc-900 text-white shadow-sm"><svg
                    class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg><span>Dashboard</span></a>
            <a href="{{ route('admin.orders.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950"><svg
                    class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M3 10h18M9 4v16" />
                </svg><span>Orders</span></a>
            <a href="{{ route('admin.food.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950"><svg
                    class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20h4l10.5-10.5a2.8 2.8 0 0 0-4-4L4 16v4Z" />
                    <path d="m13.5 6.5 4 4" />
                </svg><span>Food Menu</span></a>
            <a href="{{ route('admin.categories.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950"><svg
                    class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 3h8l4 4v14H6z" />
                    <path d="M14 3v5h5" />
                </svg><span>Categories</span></a>
            <a href="{{ route('admin.users.index') }}"
                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition text-zinc-600 hover:bg-zinc-100 hover:text-zinc-950"><svg
                    class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 3h8l4 4v14H6z" />
                    <path d="M14 3v5h5" />
                </svg><span>Users</span></a>
        </nav>
        <div class="border-t border-zinc-200 p-4">
            <div class="flex items-center gap-3 rounded-xl p-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-100 text-xs font-semibold">AD
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium">Admin User</p>
                    <p class="truncate text-xs text-zinc-500">admin@example.com</p>
                </div>
            </div>
        </div>
    </aside>
    <div class="min-h-screen lg:pl-64">
        <header
            class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-zinc-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button id="openSidebar" type="button"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 lg:hidden"
                    aria-label="Open menu"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg></button>
                <div class="min-w-0">
                    <h1 class="truncate text-sm font-semibold sm:text-base">@yield('header_title', 'Dashboard')</h1>
                    <p class="hidden truncate text-xs text-zinc-500 sm:block">Simple reusable admin layout</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950"
                    aria-label="Notifications"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                        <path d="M10 21h4" />
                    </svg></button>
                <a href=""
                    class="inline-flex items-center gap-1.5 rounded-xl bg-zinc-900 px-3.5 py-2.5 text-sm font-medium text-white hover:bg-zinc-800"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg><span class="hidden sm:inline">New</span></a>
            </div>
        </header>

        <main class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>

    <script>
            (function () {
                const panel = document.getElementById('mobileSidebar');
                const backdrop = document.getElementById('sidebarBackdrop');
                const openBtn = document.getElementById('openSidebar');
                const closeBtn = document.getElementById('closeSidebar');
                function openMenu() { panel.classList.remove('-translate-x-full'); backdrop.classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
                function closeMenu() { panel.classList.add('-translate-x-full'); backdrop.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
                openBtn?.addEventListener('click', openMenu);
                closeBtn?.addEventListener('click', closeMenu);
                backdrop?.addEventListener('click', closeMenu);
                document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
            })();
    </script>
</body>

</html>