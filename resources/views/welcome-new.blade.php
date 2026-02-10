@extends('layouts.guest')

@section('title', 'Welcome to AutomateMLM')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h1 class="text-4xl md:text-6xl font-bold text-[#1b1b18] dark:text-[#EDEDEC] mb-6">
            Automate Your
            <span class="text-[#F53003] dark:text-[#F61500]">MLM Business</span>
        </h1>
        <p class="text-xl text-[#706f6c] dark:text-[#A1A09A] max-w-3xl mx-auto mb-8">
            Streamline your multi-level marketing operations with our powerful automation platform.
            Manage your network, track commissions, and grow your business effortlessly.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
            <a href="{{ route('register') }}"
                class="inline-flex items-center justify-center px-8 py-3 bg-[#F53003] dark:bg-[#F61500] text-white text-lg font-medium rounded-md hover:bg-[#d42a02] dark:hover:bg-[#e01400] transition-colors">
                Get Started Free
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            <a href="{{ route('login') }}"
                class="inline-flex items-center justify-center px-8 py-3 border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] text-lg font-medium rounded-md hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                Sign In
            </a>
            @else
            <a href="{{ url('/dashboard') }}"
                class="inline-flex items-center justify-center px-8 py-3 bg-[#F53003] dark:bg-[#F61500] text-white text-lg font-medium rounded-md hover:bg-[#d42a02] dark:hover:bg-[#e01400] transition-colors">
                Go to Dashboard
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            @endguest
        </div>
    </div>

    <!-- Features Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16" id="features">
        <div
            class="text-center p-6 bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div
                class="w-12 h-12 bg-[#F53003] dark:bg-[#F61500] rounded-lg flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Network Management</h3>
            <p class="text-[#706f6c] dark:text-[#A1A09A]">
                Easily manage your entire MLM network with visual trees, member tracking, and automated notifications.
            </p>
        </div>

        <div
            class="text-center p-6 bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div
                class="w-12 h-12 bg-[#16a34a] dark:bg-[#22c55e] rounded-lg flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Commission Tracking</h3>
            <p class="text-[#706f6c] dark:text-[#A1A09A]">
                Automated commission calculations, real-time tracking, and transparent payment processing.
            </p>
        </div>

        <div
            class="text-center p-6 bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div
                class="w-12 h-12 bg-[#2563eb] dark:bg-[#3b82f6] rounded-lg flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Analytics & Reports</h3>
            <p class="text-[#706f6c] dark:text-[#A1A09A]">
                Comprehensive analytics dashboard with detailed reports and performance insights.
            </p>
        </div>
    </div>

    <!-- Alpine.js Interactive Demo -->
    <div x-data="{ activeDemo: 'network' }"
        class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-8 mb-16">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-4">See AutomateMLM in Action</h2>
            <p class="text-[#706f6c] dark:text-[#A1A09A] max-w-2xl mx-auto">
                Experience our powerful features with this interactive demo powered by Alpine.js
            </p>
        </div>

        <!-- Demo Navigation -->
        <div class="flex justify-center space-x-4 mb-8">
            <button @click="activeDemo = 'network'"
                :class="activeDemo === 'network' ? 'bg-[#F53003] dark:bg-[#F61500] text-white' : 'bg-[#f5f5f4] dark:bg-[#2a2a28] text-[#706f6c] dark:text-[#A1A09A]'"
                class="px-4 py-2 rounded-md font-medium transition-colors">
                Network Growth
            </button>
            <button @click="activeDemo = 'commission'"
                :class="activeDemo === 'commission' ? 'bg-[#F53003] dark:bg-[#F61500] text-white' : 'bg-[#f5f5f4] dark:bg-[#2a2a28] text-[#706f6c] dark:text-[#A1A09A]'"
                class="px-4 py-2 rounded-md font-medium transition-colors">
                Commission Calculator
            </button>
        </div>

        <!-- Network Demo -->
        <div x-show="activeDemo === 'network'" x-transition class="text-center">
            <div x-data="{ members: 12, levels: 3 }" class="max-w-md mx-auto">
                <h3 class="text-xl font-semibold mb-4">Network Growth Simulator</h3>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Network Size</p>
                        <p x-text="members" class="text-2xl font-bold text-[#F53003] dark:text-[#F61500]"></p>
                    </div>
                    <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Network Levels</p>
                        <p x-text="levels" class="text-2xl font-bold text-[#16a34a] dark:text-[#22c55e]"></p>
                    </div>
                </div>
                <div class="space-y-3">
                    <button @click="members += Math.floor(Math.random() * 5) + 1; if(members > 50) levels++"
                        class="w-full px-4 py-2 bg-[#F53003] dark:bg-[#F61500] text-white rounded-md hover:bg-[#d42a02] dark:hover:bg-[#e01400] transition-colors">
                        Add New Members
                    </button>
                    <button @click="members = 12; levels = 3"
                        class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#706f6c] dark:text-[#A1A09A] rounded-md hover:bg-[#f5f5f4] dark:hover:bg-[#2a2a28] transition-colors">
                        Reset Demo
                    </button>
                </div>
            </div>
        </div>

        <!-- Commission Demo -->
        <div x-show="activeDemo === 'commission'" x-transition class="text-center">
            <div x-data="{ sales: 1000, rate: 15, commission: 150 }" class="max-w-md mx-auto">
                <h3 class="text-xl font-semibold mb-4">Commission Calculator</h3>
                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Sales Amount ($)</label>
                        <input x-model.number="sales" @input="commission = (sales * rate / 100).toFixed(2)"
                            type="number"
                            class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#F53003] dark:focus:border-[#F61500]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-2">Commission Rate (%)</label>
                        <input x-model.number="rate" @input="commission = (sales * rate / 100).toFixed(2)" type="number"
                            min="0" max="50"
                            class="w-full px-3 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-md bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-[#EDEDEC] focus:outline-none focus:border-[#F53003] dark:focus:border-[#F61500]">
                    </div>
                </div>
                <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-6 rounded-lg">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-2">Your Commission</p>
                    <p x-text="'$' + commission" class="text-3xl font-bold text-[#16a34a] dark:text-[#22c55e]"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="text-center bg-[#F53003] dark:bg-[#F61500] rounded-lg p-8 text-white" id="pricing">
        <h2 class="text-3xl font-bold mb-4">Ready to Transform Your MLM Business?</h2>
        <p class="text-xl opacity-90 mb-6">Join thousands of successful entrepreneurs using AutomateMLM</p>
        @guest
        <a href="{{ route('register') }}"
            class="inline-flex items-center justify-center px-8 py-3 bg-white text-[#F53003] text-lg font-medium rounded-md hover:bg-gray-100 transition-colors">
            Start Your Free Trial
            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
        @else
        <a href="{{ url('/dashboard') }}"
            class="inline-flex items-center justify-center px-8 py-3 bg-white text-[#F53003] text-lg font-medium rounded-md hover:bg-gray-100 transition-colors">
            Access Your Dashboard
            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
        @endguest
    </div>
</div>
@endsection