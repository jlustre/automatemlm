<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AutomateMLM') }} - @yield('title', 'MLM Automation Platform')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-[#F53003] dark:bg-[#F61500] rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">A</span>
                        </div>
                        <span class="font-semibold text-lg">AutomateMLM</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('welcome') }}"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] px-3 py-2 text-sm font-medium transition-colors">
                        Home
                    </a>
                    <a href="#features"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] px-3 py-2 text-sm font-medium transition-colors">
                        Features
                    </a>
                    <a href="#pricing"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] px-3 py-2 text-sm font-medium transition-colors">
                        Pricing
                    </a>
                    <a href="#contact"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] px-3 py-2 text-sm font-medium transition-colors">
                        Contact
                    </a>
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-flex items-center px-4 py-2 bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] text-sm font-medium rounded-md hover:bg-black dark:hover:bg-white transition-colors">
                        Dashboard
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] px-3 py-2 text-sm font-medium transition-colors">
                        Sign In
                    </a>
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center px-4 py-2 bg-[#F53003] dark:bg-[#F61500] text-white text-sm font-medium rounded-md hover:bg-[#d42a02] dark:hover:bg-[#e01400] transition-colors">
                        Get Started
                    </a>
                    @endif
                    @endauth

                    <!-- Mobile menu button -->
                    <button x-data="{ open: false }" @click="open = !open"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-data="{ open: false }" x-show="open" @click.away="open = false"
            class="md:hidden border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white dark:bg-[#161615]">
                <a href="{{ route('welcome') }}"
                    class="block px-3 py-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] rounded-md transition-colors">
                    Home
                </a>
                <a href="#features"
                    class="block px-3 py-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] rounded-md transition-colors">
                    Features
                </a>
                <a href="#pricing"
                    class="block px-3 py-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] rounded-md transition-colors">
                    Pricing
                </a>
                <a href="#contact"
                    class="block px-3 py-2 text-sm font-medium text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] rounded-md transition-colors">
                    Contact
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-[#161615] border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-[#F53003] dark:bg-[#F61500] rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">A</span>
                        </div>
                        <span class="font-semibold text-lg">AutomateMLM</span>
                    </div>
                    <p class="text-[#706f6c] dark:text-[#A1A09A] text-sm max-w-md">
                        Streamline your multi-level marketing business with our powerful automation platform.
                        Manage your network, track commissions, and grow your business effortlessly.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Features</a>
                        </li>
                        <li><a href="#pricing"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Pricing</a>
                        </li>
                        <li><a href="#about"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">About</a>
                        </li>
                        <li><a href="#contact"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#help"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Help
                                Center</a></li>
                        <li><a href="#docs"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Documentation</a>
                        </li>
                        <li><a href="#privacy"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Privacy
                                Policy</a></li>
                        <li><a href="#terms"
                                class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">Terms
                                of Service</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-8 pt-8 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col md:flex-row justify-between items-center">
                <p class="text-[#706f6c] dark:text-[#A1A09A] text-sm">
                    © {{ date('Y') }} AutomateMLM. All rights reserved.
                </p>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <a href="#"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">
                        <span class="sr-only">Twitter</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84" />
                        </svg>
                    </a>
                    <a href="#"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#F53003] dark:hover:text-[#F61500] transition-colors">
                        <span class="sr-only">LinkedIn</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>