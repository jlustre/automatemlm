@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- System Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card title="Total Users" value="2,847" trend="up" trend-value="127 new" :icon="'<svg class=\" w-8 h-8
            text-[#2563eb] dark:text-[#3b82f6]\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\">
            <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 4.354a4 4 0 110 5.292M15
                21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m3 5.197H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z\" />
            </svg>'"
            />

            <x-stat-card title="Total Revenue" value="$145,280.00" trend="up" trend-value="18%" :icon="'<svg class=\"
                w-8 h-8 text-[#16a34a] dark:text-[#22c55e]\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24
                24\">
                <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M12 8c-1.657 0-3 .895-3
                    2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11
                    0-2.08-.402-2.599-1\" /></svg>'"
                />

                <x-stat-card title="Active Networks" value="89" trend="up" trend-value="5 new" :icon="'<svg class=\" w-8
                    h-8 text-[#F53003] dark:text-[#F61500]\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24
                    24\">
                    <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M17 20h5v-2a3 3 0
                        00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7
                        20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6
                        3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z\" /></svg>'"
                    />

                    <x-stat-card title="System Uptime" value="99.9%" trend="neutral" trend-value="Stable"
                        :icon="'<svg class=\" w-8 h-8 text-[#7c3aed] dark:text-[#8b5cf6]\" fill=\"none\"
                        stroke=\"currentColor\" viewBox=\"0 0 24 24\">
                        <path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M9 12l2 2
                            4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003
                            9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622
                            0-1.042-.133-2.052-.382-3.016z\" /></svg>'"
                        />
    </div>

    <!-- Recent Activities & Quick Management -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent User Activities -->
        <div
            class="lg:col-span-2 bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">Recent User Activities</h3>
                <x-button variant="outline" size="sm" href="#">
                    View All
                </x-button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <th class="text-left py-2 font-medium text-[#706f6c] dark:text-[#A1A09A]">User</th>
                            <th class="text-left py-2 font-medium text-[#706f6c] dark:text-[#A1A09A]">Action</th>
                            <th class="text-left py-2 font-medium text-[#706f6c] dark:text-[#A1A09A]">Time</th>
                            <th class="text-left py-2 font-medium text-[#706f6c] dark:text-[#A1A09A]">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-[#F53003] dark:bg-[#F61500] rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">SJ</span>
                                    </div>
                                    <span class="font-medium">Sarah Johnson</span>
                                </div>
                            </td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">User registration</td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">2 min ago</td>
                            <td class="py-3">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-medium bg-[#dcfce7] dark:bg-[#16a34a]/10 text-[#16a34a] dark:text-[#22c55e] rounded-full">
                                    Completed
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-[#2563eb] dark:bg-[#3b82f6] rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">MR</span>
                                    </div>
                                    <span class="font-medium">Mike Rodriguez</span>
                                </div>
                            </td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">Product purchase</td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">15 min ago</td>
                            <td class="py-3">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-medium bg-[#fef3c7] dark:bg-[#f59e0b]/10 text-[#f59e0b] dark:text-[#fbbf24] rounded-full">
                                    Processing
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-[#7c3aed] dark:bg-[#8b5cf6] rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium text-sm">AL</span>
                                    </div>
                                    <span class="font-medium">Anna Lopez</span>
                                </div>
                            </td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">Commission payout</td>
                            <td class="py-3 text-[#706f6c] dark:text-[#A1A09A]">1 hour ago</td>
                            <td class="py-3">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-medium bg-[#dcfce7] dark:bg-[#16a34a]/10 text-[#16a34a] dark:text-[#22c55e] rounded-full">
                                    Completed
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Quick Actions -->
        <div class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <x-button variant="primary" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add New User
                </x-button>

                <x-button variant="outline" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Manage Products
                </x-button>

                <x-button variant="outline" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    System Reports
                </x-button>

                <x-button variant="danger" class="w-full justify-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    System Settings
                </x-button>
            </div>

            <!-- System Status -->
            <div class="mt-6 pt-6 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                <h4 class="text-sm font-semibold mb-3">System Status</h4>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Database</span>
                        <span class="flex items-center text-[#16a34a] dark:text-[#22c55e]">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Online
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Payment Gateway</span>
                        <span class="flex items-center text-[#16a34a] dark:text-[#22c55e]">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Online
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Email Service</span>
                        <span class="flex items-center text-[#f59e0b] dark:text-[#fbbf24]">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            Degraded
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Interactive Controls -->
    <div x-data="{ activeTab: 'users', userCount: 2847, systemAlerts: 3 }"
        class="bg-white dark:bg-[#161615] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Admin Controls</h3>
            <div class="flex space-x-2">
                <button @click="activeTab = 'users'"
                    :class="activeTab === 'users' ? 'bg-[#dc2626] dark:bg-[#ef4444] text-white' : 'bg-[#f5f5f4] dark:bg-[#2a2a28] text-[#706f6c] dark:text-[#A1A09A]'"
                    class="px-3 py-1 text-sm rounded-md transition-colors">
                    Users
                </button>
                <button @click="activeTab = 'system'"
                    :class="activeTab === 'system' ? 'bg-[#dc2626] dark:bg-[#ef4444] text-white' : 'bg-[#f5f5f4] dark:bg-[#2a2a28] text-[#706f6c] dark:text-[#A1A09A]'"
                    class="px-3 py-1 text-sm rounded-md transition-colors">
                    System
                </button>
            </div>
        </div>

        <div x-show="activeTab === 'users'" x-transition class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Total Users</p>
                    <p x-text="userCount.toLocaleString()"
                        class="text-2xl font-bold text-[#dc2626] dark:text-[#ef4444]"></p>
                    <div class="mt-2 flex space-x-2">
                        <button @click="userCount += 1"
                            class="px-2 py-1 bg-[#16a34a] dark:bg-[#22c55e] text-white text-xs rounded">+1</button>
                        <button @click="userCount = Math.max(0, userCount - 1)"
                            class="px-2 py-1 bg-[#dc2626] dark:bg-[#ef4444] text-white text-xs rounded">-1</button>
                    </div>
                </div>
                <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Active Sessions</p>
                    <p class="text-2xl font-bold text-[#F53003] dark:text-[#F61500]">1,247</p>
                </div>
                <div class="bg-[#f5f5f4] dark:bg-[#2a2a28] p-4 rounded-lg">
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">System Alerts</p>
                    <p x-text="systemAlerts" class="text-2xl font-bold text-[#f59e0b] dark:text-[#fbbf24]"></p>
                    <button @click="systemAlerts = Math.max(0, systemAlerts - 1)"
                        class="mt-2 px-2 py-1 bg-[#f59e0b] dark:bg-[#fbbf24] text-white text-xs rounded">
                        Clear Alert
                    </button>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'system'" x-transition class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-3">
                    <h4 class="font-medium">Maintenance Mode</h4>
                    <div x-data="{ maintenance: false }" class="flex items-center space-x-3">
                        <button @click="maintenance = !maintenance"
                            :class="maintenance ? 'bg-[#dc2626] dark:bg-[#ef4444]' : 'bg-[#6b7280] dark:bg-[#9ca3af]'"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                            <span :class="maintenance ? 'translate-x-6' : 'translate-x-1'"
                                class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                        </button>
                        <span x-text="maintenance ? 'Enabled' : 'Disabled'" class="text-sm"></span>
                    </div>
                </div>
                <div class="space-y-3">
                    <h4 class="font-medium">Debug Mode</h4>
                    <div x-data="{ debug: true }" class="flex items-center space-x-3">
                        <button @click="debug = !debug"
                            :class="debug ? 'bg-[#f59e0b] dark:bg-[#fbbf24]' : 'bg-[#6b7280] dark:bg-[#9ca3af]'"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                            <span :class="debug ? 'translate-x-6' : 'translate-x-1'"
                                class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                        </button>
                        <span x-text="debug ? 'Enabled' : 'Disabled'" class="text-sm"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection