<x-layouts.dashboard>
    <x-slot:title>Dashboard</x-slot:title>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach($stats as $stat)
        <div class="bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center
                    {{ $stat['icon'] === 'users' ? 'bg-indigo-50 text-indigo-600' : '' }}
                    {{ $stat['icon'] === 'dollar' ? 'bg-emerald-50 text-emerald-600' : '' }}
                    {{ $stat['icon'] === 'cart' ? 'bg-amber-50 text-amber-600' : '' }}
                    {{ $stat['icon'] === 'chart' ? 'bg-rose-50 text-rose-600' : '' }}">
                    @if($stat['icon'] === 'users')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    @elseif($stat['icon'] === 'dollar')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($stat['icon'] === 'cart')
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    @endif
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $stat['trend'] === 'up' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">{{ $stat['change'] }}</span>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stat['value'] }}</p>
            <p class="text-sm text-slate-500 mt-1">{{ $stat['title'] }}</p>
        </div>
        @endforeach
    </div>

    <!-- Charts & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Revenue Overview</h3>
                    <p class="text-sm text-slate-500">Monthly revenue and orders</p>
                </div>
            </div>
            <canvas id="revenueChart" height="280"></canvas>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm">
            <h3 class="text-base font-semibold text-slate-800 mb-6">Recent Activity</h3>
            <div class="space-y-5">
                @foreach($recentActivities as $activity)
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ $activity['avatar'] }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-700">{{ $activity['user'] }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $activity['action'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const revenueData = @json($revenueData);
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: revenueData.labels,
                datasets: [{
                    label: 'Revenue ($)',
                    data: revenueData.revenue,
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                }, {
                    label: 'Orders',
                    data: revenueData.orders,
                    borderColor: 'rgb(168, 85, 247)',
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 12 } } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8', font: { size: 12 } } }
                },
                interaction: { intersect: false, mode: 'index' }
            }
        });
    });
    </script>
    @endpush
</x-layouts.dashboard>
