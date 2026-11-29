@extends('layouts.app')

@section('header', 'Transaction History')

@section('content')
<div class="mb-6 flex justify-between items-start">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white group flex items-center">
            <i class="fas fa-file-invoice-dollar text-amber-500 mr-3"></i> Transactions
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Comprehensive financial audit of all platform purchases.
        </p>
    </div>
    
    <div class="flex items-center space-x-4">
        <div class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest hidden sm:block">
            Last Updated: <span class="text-gray-700 dark:text-gray-300">{{ now()->format('h:i:s A') }}</span>
        </div>
        <button onclick="window.location.reload()" class="px-3 py-1.5 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-lg text-xs font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-50 hover:text-amber-600 dark:hover:bg-white/10 dark:hover:text-amber-500 transition-all shadow-sm flex items-center cursor-pointer">
            <i class="fas fa-sync-alt mr-1.5"></i> Refresh
        </button>
    </div>
</div>

<div class="space-y-6">
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-[#161e2d] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5 transition-all hover:shadow-md group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Volume</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₹{{ number_format(\App\Models\TransactionHistory::where('status', 'success')->sum('amount'), 2) }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-green-100 dark:bg-green-500/10 flex items-center justify-center text-green-600 dark:text-green-500 transition-transform">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-[#161e2d] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5 transition-all hover:shadow-md group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Discount</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₹{{ number_format(\App\Models\TransactionHistory::sum('discount_amount'), 2) }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-amber-100 dark:bg-amber-500/10 flex items-center justify-center text-amber-600 dark:text-amber-500 transition-transform">
                    <i class="fas fa-tags text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-[#161e2d] p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-white/5 transition-all hover:shadow-md group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Successful Pymts</p>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ \App\Models\TransactionHistory::where('status', 'success')->count() }}</h3>
                </div>
                <div class="h-12 w-12 rounded-xl bg-indigo-100 dark:bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:indigo-500 transition-transform">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Table -->
    <div class="bg-white dark:bg-[#0f172a]/80 dark:backdrop-blur-xl border border-gray-200 dark:border-white/5 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">All Transactions</h2>
            <div class="flex space-x-2">
                <button class="px-4 py-2 bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-bold transition-all flex items-center">
                    <i class="fas fa-download mr-2 opacity-60"></i> Export CSV
                </button>
            </div>
        </div>

        <div class="overflow-x-auto p-6">
            <table id="adminTransactionsTable" class="w-full text-left bg-transparent">
                <thead>
                    <tr class="bg-gray-50/50 dark:bg-white/5 text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        <th class="px-6 py-4">Date & Time</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Plan Details</th>
                        <th class="px-6 py-4">Financials</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Credits</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#adminTransactionsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.transactions.index') }}",
            columns: [
                { 
                    data: 'created_at', 
                    name: 'created_at',
                    render: function(data) {
                        let date = new Date(data);
                        return `<div class="text-sm font-medium text-gray-900 dark:text-white">${date.toLocaleDateString('en-US', { timeZone: 'Asia/Kolkata', month: 'short', day: 'numeric', year: 'numeric' })}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">${date.toLocaleTimeString('en-US', { timeZone: 'Asia/Kolkata', hour: '2-digit', minute: '2-digit' })}</div>`;
                    }
                },
                { 
                    data: 'user', 
                    name: 'user.name',
                    render: function(data, type, row) {
                        if (!data) return 'N/A';
                        let name = data.name || data.email || '';
                        let initials = name.split(/\s+/).filter(Boolean).slice(0, 2).map(part => part[0]).join('').toUpperCase();
                        return `<div class="flex items-center">
                                    <div class="h-9 w-9 rounded-full bg-amber-500 flex items-center justify-center text-white font-bold text-xs ring-2 ring-white dark:ring-white/10 shadow-sm mr-3">
                                        ${initials}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900 dark:text-white">${name}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">${data.email}</div>
                                    </div>
                                </div>`;
                    }
                },
                { 
                    data: 'plan_name', 
                    name: 'plan_name',
                    render: function(data, type, row) {
                        return `<div class="text-sm font-bold text-gray-900 dark:text-white">${data}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 uppercase">${row.billing_cycle}</div>`;
                    }
                },
                { 
                    data: 'amount', 
                    name: 'amount',
                    render: function(data, type, row) {
                        let amount = parseFloat(data);
                        let discount = parseFloat(row.discount_amount || 0);
                        let finalAmount = amount - discount;
                        let discountHTML = discount > 0 ? 
                            `<div class="flex items-center text-[10px] space-x-1.5 mt-0.5">
                                <span class="text-red-500 line-through">₹${amount.toFixed(2)}</span>
                                <span class="px-1.5 py-0.5 bg-red-100 dark:bg-red-500/10 text-red-600 dark:text-red-400 rounded-md font-bold">-₹${discount.toFixed(2)}</span>
                            </div>` : '';
                        return `<div class="text-sm font-black text-gray-900 dark:text-white">₹${finalAmount.toFixed(2)}</div>${discountHTML}`;
                    }
                },
                { 
                    data: 'type', 
                    name: 'type',
                    render: function(data) {
                        let colorClass = data === 'credit' ? 'amber' : 'blue';
                        let icon = data === 'credit' ? 'coins' : 'credit-card';
                        return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-widest bg-${colorClass}-100 text-${colorClass}-700 dark:bg-${colorClass}-500/10 dark:text-${colorClass}-400 border border-${colorClass}-200/50 dark:border-${colorClass}-500/20">
                                    <i class="fas fa-${icon} mr-1.5 opacity-70"></i> ${data}
                                </span>`;
                    }
                },
                {
                    data: 'credits',
                    name: 'credits',
                    render: function(data) {
                        return data > 0 ? `<div class="text-sm font-bold text-amber-600 dark:text-amber-500">+${data}</div>` : `<div class="text-xs text-gray-400">-</div>`;
                    }
                },
                { 
                    data: 'status', 
                    name: 'status',
                    className: 'text-center',
                    render: function(data) {
                        if (data === 'success' || data === 'completed') {
                            return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-500 border border-green-200/50 dark:border-green-500/20">
                                        <i class="fas fa-check-circle mr-1.5"></i> ${data === 'success' ? 'Success' : 'Completed'}
                                    </span>`;
                        } else {
                            return `<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-500 border border-red-200/50 dark:border-red-500/20">
                                        <i class="fas fa-times-circle mr-1.5"></i> ${data.charAt(0).toUpperCase() + data.slice(1)}
                                    </span>`;
                        }
                    }
                }
            ],
            dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4"ip>',
            language: {
                searchPlaceholder: "Search payments...",
                search: ""
            }
        });
    });

    // Auto-refresh the page periodically (every 60 seconds)
    setTimeout(function() {
        window.location.reload();
    }, 60000);
</script>
@endpush
