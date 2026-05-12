<x-layouts.dashboard>
    <x-slot:title>Analytics</x-slot:title>

    <!-- Traffic Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm">
            <h3 class="text-base font-semibold text-slate-800 mb-1">Traffic Overview</h3>
            <p class="text-sm text-slate-500 mb-6">Weekly visitors and page views</p>
            <canvas id="trafficChart" height="280"></canvas>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200/60 shadow-sm">
            <h3 class="text-base font-semibold text-slate-800 mb-1">Device Breakdown</h3>
            <p class="text-sm text-slate-500 mb-6">By device type</p>
            <canvas id="deviceChart" height="280"></canvas>
        </div>
    </div>

    <!-- Top Pages -->
    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm">
        <div class="p-6 border-b border-slate-200/60">
            <h3 class="text-base font-semibold text-slate-800">Top Pages</h3>
            <p class="text-sm text-slate-500">Most visited pages this week</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="border-b border-slate-100">
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Page</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Views</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Bounce Rate</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Avg. Duration</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($topPages as $page)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-indigo-600">{{ $page['page'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ number_format($page['views']) }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $page['bounce'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $page['duration'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const trafficData = @json($trafficData);
        const deviceData = @json($deviceData);

        new Chart(document.getElementById('trafficChart'), {
            type: 'bar',
            data: {
                labels: trafficData.labels,
                datasets: [
                    { label: 'Visitors', data: trafficData.visitors, backgroundColor: 'rgba(99,102,241,0.8)', borderRadius: 8 },
                    { label: 'Page Views', data: trafficData.pageViews, backgroundColor: 'rgba(168,85,247,0.8)', borderRadius: 8 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } },
                scales: { x: { grid: { display: false } }, y: { grid: { color: '#f1f5f9' } } }
            }
        });

        new Chart(document.getElementById('deviceChart'), {
            type: 'doughnut',
            data: {
                labels: deviceData.labels,
                datasets: [{ data: deviceData.values, backgroundColor: ['rgb(99,102,241)', 'rgb(168,85,247)', 'rgb(236,72,153)'], borderWidth: 0, cutout: '70%' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } } }
        });
    });
    </script>
    @endpush
</x-layouts.dashboard>
