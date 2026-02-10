<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AutomateMLM') }} - Admin - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f5f4] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC]">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div x-data="{ open: false }" class="relative">
            <!-- Mobile sidebar overlay -->
            <div x-show="open" @click="open = false"
                class="fixed inset-0 z-40 bg-black bg-opacity-50 transition-opacity lg:hidden"></div>

            <!-- Sidebar -->
            <div :class="open ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-[#161615] border-r border-[#e3e3e0] dark:border-[#3E3E3A] transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
                <!-- Logo -->
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-[#dc2626] dark:bg-[#ef4444] rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">A</span>
                        </div>
                        <div>
                            <div class="font-semibold text-lg">AutomateMLM</div>
                            <div class="text-xs text-[#dc2626] dark:text-[#ef4444] font-medium">Admin Panel</div>
                        </div>
                    </div>
                    <!-- Close button for mobile -->
                    <button @click="open = false"
                        class="lg:hidden p-1 rounded-md hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="mt-6 px-3">
                    <div class="space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ url('/admin') }}"
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->is('admin') || request()->is('admin/dashboard') ? 'bg-[#dc2626] dark:bg-[#ef4444] text-white' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28]' }} transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6h-8V5z" />
                            </svg>
                            Overview
                        </a>

                        <!-- Users Management -->
                        <div x-data="{ expanded: {{ request()->is('admin/users*') ? 'true' : 'false' }} }">
                            <button @click="expanded = !expanded"
                                class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Users
                                </div>
                                <svg :class="expanded ? 'rotate-90' : ''" class="w-4 h-4 transform transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="expanded" class="mt-1 ml-6 space-y-1">
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">All
                                    Users</a>
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">Add
                                    User</a>
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">User
                                    Roles</a>
                            </div>
                        </div>

                        <!-- MLM Management -->
                        <div x-data="{ expanded: {{ request()->is('admin/mlm*') ? 'true' : 'false' }} }">
                            <button @click="expanded = !expanded"
                                class="w-full flex items-center justify-between px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                                <div class="flex items-center">
                                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    MLM System
                                </div>
                                <svg :class="expanded ? 'rotate-90' : ''" class="w-4 h-4 transform transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="expanded" class="mt-1 ml-6 space-y-1">
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">Commission
                                    Plans</a>
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">Network
                                    Tree</a>
                                <a href="#"
                                    class="block px-3 py-2 text-sm rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">Bonuses</a>
                            </div>
                        </div>

                        <!-- Products -->
                        <a href="#"
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Products
                        </a>

                        <!-- Orders -->
                        <a href="#"
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Orders
                        </a>

                        <!-- Financial Reports -->
                        <a href="#"
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Financial Reports
                        </a>

                        <!-- Communications -->
                        <a href="#"
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Communications
                        </a>
                    </div>

                    <!-- System Section -->
                    <div class="mt-6 pt-6 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <h3
                            class="px-3 text-xs font-semibold text-[#706f6c] dark:text-[#A1A09A] uppercase tracking-wider">
                            System</h3>
                        <div class="mt-2 space-y-1">
                            <!-- Settings -->
                            <a href="#"
                                class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                System Settings
                            </a>

                            <!-- Logs -->
                            <a href="#"
                                class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Activity Logs
                            </a>

                            <!-- Backup -->
                            <a href="#"
                                class="flex items-center px-3 py-2 text-sm font-medium rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                </svg>
                                Backup & Restore
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white dark:bg-[#161615] border-b border-[#e3e3e0] dark:border-[#3E3E3A] px-6 py-4">
                <div class="flex items-center justify-between">
                    <!-- Mobile menu button -->
                    <button @click="open = true"
                        class="lg:hidden p-2 rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Page Title -->
                    <div class="flex-1 lg:flex-none">
                        <div class="flex items-center space-x-2">
                            <span
                                class="px-2 py-1 text-xs font-medium bg-[#dc2626] dark:bg-[#ef4444] text-white rounded">ADMIN</span>
                            <h1 class="text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">
                                @yield('page-title', 'Admin Dashboard')
                            </h1>
                        </div>
                    </div>

                    <!-- Admin Actions & User Menu -->
                    <div class="flex items-center space-x-4">
                        <!-- Quick Actions -->
                        <div class="hidden md:flex items-center space-x-2">
                            <button
                                class="p-2 rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors"
                                title="Notifications">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 17h5l-5-5 5-5H15v10z" />
                                </svg>
                            </button>
                        </div>

                        <!-- User Menu -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center space-x-3 text-sm focus:outline-none">
                                <div
                                    class="w-8 h-8 bg-[#dc2626] dark:bg-[#ef4444] rounded-full flex items-center justify-center">
                                    <span class="text-white font-medium">
                                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                    </span>
                                </div>
                                <div class="hidden md:block text-left">
                                    <div class="font-medium">{{ Auth::user()->name ?? 'Admin' }}</div>
                                    <div class="text-xs text-[#dc2626] dark:text-[#ef4444]">Administrator</div>
                                </div>
                                <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white dark:bg-[#161615] rounded-md shadow-lg border border-[#e3e3e0] dark:border-[#3E3E3A] py-1 z-50">
                                <a href="{{ url('/dashboard') }}"
                                    class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                                    <div class="flex items-center">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        View as User
                                    </div>
                                </a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                                    Admin Profile
                                </a>
                                <a href="#"
                                    class="block px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                                    System Settings
                                </a>
                                <div class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Admin Notice -->
                <div
                    class="mb-6 bg-[#fee2e2] dark:bg-[#fecaca]/10 border border-[#fecaca] dark:border-[#dc2626]/20 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="flex-shrink-0 w-5 h-5 text-[#dc2626] dark:text-[#ef4444] mt-0.5" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-[#dc2626] dark:text-[#ef4444]">
                                Administrator Access
                            </h3>
                            <p class="mt-1 text-sm text-[#7f1d1d] dark:text-[#dc2626]">
                                You are currently viewing the admin panel. Actions performed here affect the entire
                                system.
                            </p>
                        </div>
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>