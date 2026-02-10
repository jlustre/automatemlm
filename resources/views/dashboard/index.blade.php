@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div
        class="bg-gradient-to-r from-[#F53003] to-[#d42a02] dark:from-[#F61500] dark:to-[#e01400] rounded-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name ?? 'User' }}!</h2>
                <p class="mt-2 opacity-90">Here's what's happening with your MLM network today.</p>
            </div>
            <div class="hidden md:block">
                <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Total Earnings" value="$12,450.00" trend="up" trend-value="12%" :icon="'<svg class=\" w-8
            h-8 text-[#16a34a] dark:text-[#22c55e]\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3
                2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11
                0-2.08-.402-2.599-1\" /></svg>'"
            />

            <x-stat-card title="Network Size" value="156" trend="up" trend-value="8 new" :icon="'<svg class=\" w-8 h-8
                text-[#F53003] dark:text-[#F61500]\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0
                    00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7
                    20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2
                    0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\" /></svg>'"
                />

                <x-stat-card title="This Month Sales" value="$3,280.00" trend="up" trend-value="23%"
                    :icon="'<svg class=\" w-8 h-8 text-[#2563eb] dark:text-[#3b82f6]\" fill=\"none\"
                    stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M16 11V7a4 4 0 00-8
                        0v4M5 9h14l1 12H4L5 9z\" /></svg>'"
                    />

                    <x-stat-card title="Commission Rate" value="15%" trend="neutral" trend-value="Standard"
                        :icon="'<svg class=\" w-8 h-8 text-[#7c3aed] dark:text-[#8b5cf6]\" fill=\"none\"
                        stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 19v-6a2 2 0
                            00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2
                            2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0
                            01-2-2z\" /></svg>'"
                        />
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div
            class="lg:col-span-2 bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-4">
                    <div
                        class="w-8 h-8 bg-[#16a34a] dark:bg-[#22c55e] rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">New team member joined</p>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Sarah Johnson joined your network</p>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">2 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div
                        class="w-8 h-8 bg-[#F53003] dark:bg-[#F61500] rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">Commission earned</p>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">$125.50 from Mike's sale</p>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">5 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div
                        class="w-8 h-8 bg-[#2563eb] dark:bg-[#3b82f6] rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">Product sold</p>
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Premium Package - $299</p>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">1 day ago</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <x-button variant="primary" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Invite New Member
                </x-button>

                <x-button variant="outline" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    View Reports
                </x-button>

                <x-button variant="outline" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    My Network
                </x-button>

                <x-button variant="outline" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Training Center
                </x-button>
            </div>
        </div>
    </div>

    <!-- Alpine.js Interactive Demo -->
    <div x-data="{ showDemo: false }"
        class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Interactive Dashboard Demo</h3>
            <x-button variant="outline" size="sm" @click="showDemo = !showDemo">
                <span x-text="showDemo ? 'Hide Demo' : 'Show Demo'"></span>
            </x-button>
        </div>

        <div x-show="showDemo" x-transition class="space-y-4">
            <div x-data="{ count: 0, earnings: 1250.50 }">
                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-3">
                    Simulate network growth and earnings with Alpine.js:
                </p>
                <div class="flex items-center space-x-4 mb-4">
                    <x-button variant="primary" size="sm" @click="count++; earnings += 125.50">
                        Add Team Member
                    </x-button>
                    <x-button variant="outline" size="sm"
                        @click="count = Math.max(0, count - 1); earnings = Math.max(0, earnings - 125.50)">
                        Remove Member
                    </x-button>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Network Size</p>
                        <p x-text="count" class="text-2xl font-bold text-[#F53003] dark:text-[#F61500]"></p>
                    </div>
                    <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Projected Earnings</p>
                        <p x-text="'$' + earnings.toFixed(2)"
                            class="text-2xl font-bold text-[#16a34a] dark:text-[#22c55e]"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection