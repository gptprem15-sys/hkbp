<x-layouts.dashboard>
    <x-slot:title>Orders</x-slot:title>

    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm">
        <div class="p-6 border-b border-slate-200/60">
            <h3 class="text-base font-semibold text-slate-800">All Orders</h3>
            <p class="text-sm text-slate-500">Recent order transactions</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="border-b border-slate-100">
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Order ID</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Customer</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Product</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Amount</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Status</th>
                    <th class="text-left text-xs font-semibold text-slate-500 uppercase tracking-wider px-6 py-3">Date</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $order['id'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $order['customer'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $order['product'] }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-700">{{ $order['amount'] }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                {{ $order['status'] === 'completed' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                {{ $order['status'] === 'processing' ? 'bg-amber-50 text-amber-600' : '' }}
                                {{ $order['status'] === 'pending' ? 'bg-blue-50 text-blue-600' : '' }}
                                {{ $order['status'] === 'cancelled' ? 'bg-red-50 text-red-600' : '' }}
                            ">{{ ucfirst($order['status']) }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $order['date'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.dashboard>
