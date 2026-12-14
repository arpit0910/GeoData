@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
    @php
        $dashboardTimezone = 'Asia/Kolkata';
        $dashboardNow = now($dashboardTimezone);
        $recentApiLogs = \App\Models\ApiLog::query()
            ->with('user:id,name')
            ->when(!auth()->user()->is_admin, fn ($query) => $query->where('user_id', auth()->id()))
            ->latest()
            ->limit(10)
            ->get();
    @endphp
    @if (auth()->user()->is_admin)
        @php
            $latestNudges = \App\Models\StockNudge::query()
                ->with(['equity:id,company_name,nse_symbol,bse_symbol', 'index:index_code,index_name'])
                ->latest('observed_at')
                ->limit(6)
                ->get();
            $latestIpos = \App\Models\Ipo::query()->orderByDesc('bidding_start_date')->limit(5)->get();
            $latestInstitutionalActivity = \App\Models\InstitutionalActivity::query()
                ->where('data_type', 'NSE_EQ|CASH')->where('interval', '1D')
                ->orderByDesc('activity_at')->limit(6)->get();
        @endphp
        <div
            class="bg-white dark:bg-[#161e2d] rounded-2xl shadow-sm border border-gray-200 dark:border-white/5 p-6 md:p-8 transition-all duration-500">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Welcome to your <span
                            class="text-amber-600 dark:text-amber-500">Admin Console</span></h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1.5 font-medium">Real-time overview of the SetuGeo
                        ecosystem. All dashboard times are shown in IST.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span
                        class="px-3 py-1.5 bg-green-500/10 text-green-600 dark:text-green-500 text-xs font-bold rounded-lg border border-green-500/20 flex items-center">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                        System Operational
                    </span>
                    <a href="{{ route('user.create') }}"
                        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition-all shadow-lg shadow-amber-600/20 inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add User
                    </a>
                </div>
            </div>

            <!-- Analytics Sections -->
            <div class="space-y-10">
                <!-- 1. GeoData Analytics -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-globe-asia text-amber-600 dark:text-amber-500 text-sm"></i>
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Global
                            Geo-Infrastructure</h4>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        @php
                            $geoStats = [
                                [
                                    'label' => 'Countries',
                                    'count' => \App\Models\Country::count(),
                                    'icon' => 'fa-globe',
                                    'color' => 'blue',
                                ],
                                [
                                    'label' => 'Regions',
                                    'count' => \App\Models\Region::count(),
                                    'icon' => 'fa-map-marked-alt',
                                    'color' => 'indigo',
                                ],
                                [
                                    'label' => 'Sub-Regions',
                                    'count' => \App\Models\SubRegion::count(),
                                    'icon' => 'fa-map-pin',
                                    'color' => 'purple',
                                ],
                                [
                                    'label' => 'States',
                                    'count' => \App\Models\State::count(),
                                    'icon' => 'fa-map',
                                    'color' => 'pink',
                                ],
                                [
                                    'label' => 'Cities',
                                    'count' => \App\Models\City::count(),
                                    'icon' => 'fa-city',
                                    'color' => 'cyan',
                                ],
                                [
                                    'label' => 'Pincodes',
                                    'count' => \App\Models\Pincode::count(),
                                    'icon' => 'fa-mail-bulk',
                                    'color' => 'teal',
                                ],
                                [
                                    'label' => 'Timezones',
                                    'count' => \App\Models\Timezone::count(),
                                    'icon' => 'fa-clock',
                                    'color' => 'emerald',
                                ],
                            ];
                        @endphp
                        @foreach ($geoStats as $stat)
                            <div
                                class="bg-gray-50 dark:bg-white/[0.02] border border-gray-100 dark:border-white/5 rounded-xl p-4 transition-all hover:border-amber-500/30">
                                <div class="flex items-center justify-between mb-2">
                                    <i class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }}-500 opacity-80"></i>
                                </div>
                                <p
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-tighter">
                                    {{ $stat['label'] }}</p>
                                <h5 class="text-lg font-black text-gray-900 dark:text-white mt-0.5">
                                    {{ number_format($stat['count']) }}</h5>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. Business & Monetization -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-chart-pie text-amber-600 dark:text-amber-500 text-sm"></i>
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Ecosystem
                            & Revenue</h4>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        @php
                            $bizStats = [
                                [
                                    'label' => 'Total Users',
                                    'count' => \App\Models\User::count(),
                                    'icon' => 'fa-users',
                                    'color' => 'amber',
                                ],
                                [
                                    'label' => 'Active Subs',
                                    'count' => \App\Models\Subscription::where('status', 'active')->count(),
                                    'icon' => 'fa-file-invoice-dollar',
                                    'color' => 'green',
                                ],
                                [
                                    'label' => 'Total Plans',
                                    'count' => \App\Models\Plan::count(),
                                    'icon' => 'fa-layer-group',
                                    'color' => 'orange',
                                ],
                                [
                                    'label' => 'Transactions',
                                    'count' => \App\Models\TransactionHistory::count(),
                                    'icon' => 'fa-history',
                                    'color' => 'rose',
                                ],
                                [
                                    'label' => 'Active Coupons',
                                    'count' => \App\Models\Coupon::where('status', true)->count(),
                                    'icon' => 'fa-ticket-alt',
                                    'color' => 'pink',
                                ],
                                [
                                    'label' => 'API Logs',
                                    'count' => \App\Models\ApiLog::count(),
                                    'icon' => 'fa-microchip',
                                    'color' => 'blue',
                                ],
                            ];
                        @endphp
                        @foreach ($bizStats as $stat)
                            <div
                                class="bg-{{ $stat['color'] }}-50/50 dark:bg-{{ $stat['color'] }}-500/5 border border-{{ $stat['color'] }}-100 dark:border-{{ $stat['color'] }}-500/10 rounded-xl p-4 transition-all hover:shadow-lg hover:-translate-y-0.5">
                                <div class="flex items-center justify-between mb-2">
                                    <i
                                        class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-500"></i>
                                </div>
                                <p
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-tighter">
                                    {{ $stat['label'] }}</p>
                                <h5 class="text-lg font-black text-gray-900 dark:text-white mt-0.5">
                                    {{ number_format($stat['count']) }}</h5>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Financial & Support -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <i class="fas fa-shield-alt text-amber-600 dark:text-amber-500 text-sm"></i>
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Finance &
                            Operations</h4>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        @php
                            $opStats = [
                                [
                                    'label' => 'Equities',
                                    'count' => \App\Models\Equity::count(),
                                    'icon' => 'fa-chart-line',
                                    'color' => 'blue',
                                ],
                                [
                                    'label' => 'Indices',
                                    'count' => \App\Models\Index::count(),
                                    'icon' => 'fa-arrow-trend-up',
                                    'color' => 'amber',
                                ],
                                [
                                    'label' => 'Market Nudges',
                                    'count' => \App\Models\StockNudge::count(),
                                    'icon' => 'fa-bell',
                                    'color' => 'rose',
                                ],
                                [
                                    'label' => 'IPOs',
                                    'count' => \App\Models\Ipo::count(),
                                    'icon' => 'fa-building-columns',
                                    'color' => 'amber',
                                ],
                                [
                                    'label' => 'FII/DII Records',
                                    'count' => \App\Models\InstitutionalActivity::count(),
                                    'icon' => 'fa-scale-balanced',
                                    'color' => 'emerald',
                                ],
                                [
                                    'label' => 'Banks',
                                    'count' => \App\Models\Bank::count(),
                                    'icon' => 'fa-university',
                                    'color' => 'indigo',
                                ],
                                [
                                    'label' => 'Branches',
                                    'count' => \App\Models\BankBranch::count(),
                                    'icon' => 'fa-code-branch',
                                    'color' => 'violet',
                                ],
                                [
                                    'label' => 'Currencies',
                                    'count' => \App\Models\CurrencyConversion::count(),
                                    'icon' => 'fa-exchange-alt',
                                    'color' => 'emerald',
                                ],
                                [
                                    'label' => 'Tickets',
                                    'count' => \App\Models\Ticket::count(),
                                    'icon' => 'fa-headset',
                                    'color' => 'orange',
                                ],
                                [
                                    'label' => 'Queries',
                                    'count' => \App\Models\WebsiteQuery::count(),
                                    'icon' => 'fa-question-circle',
                                    'color' => 'red',
                                ],
                                [
                                    'label' => 'FAQs',
                                    'count' => \App\Models\Faq::count(),
                                    'icon' => 'fa-info-circle',
                                    'color' => 'gray',
                                ],
                            ];
                        @endphp
                        @foreach ($opStats as $stat)
                            <div
                                class="bg-gray-50 dark:bg-white/[0.02] border border-gray-100 dark:border-white/5 rounded-xl p-4 transition-all hover:border-amber-500/30">
                                <div class="flex items-center justify-between mb-2">
                                    <i class="fas {{ $stat['icon'] }} text-{{ $stat['color'] }}-500 opacity-80"></i>
                                </div>
                                <p
                                    class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-tighter">
                                    {{ $stat['label'] }}</p>
                                <h5 class="text-lg font-black text-gray-900 dark:text-white mt-0.5">
                                    {{ number_format($stat['count']) }}</h5>
                            </div>
                        @endforeach
                        <a href="{{ route('admin.corporate-actions.index') }}"
                            class="bg-amber-50/50 dark:bg-amber-500/5 border border-amber-100 dark:border-amber-500/10 rounded-xl p-4 transition-all hover:shadow-lg hover:-translate-y-0.5">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fas fa-calendar-check text-amber-600 dark:text-amber-500"></i>
                                <i class="fas fa-arrow-right text-[10px] text-amber-500"></i>
                            </div>
                            <p class="text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-tighter">Corporate Actions</p>
                            <h5 class="text-lg font-black text-gray-900 dark:text-white mt-0.5">{{ number_format(\App\Models\CorporateAction::count()) }}</h5>
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-gray-50/70 p-5 dark:border-white/5 dark:bg-white/[0.02]">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div><h4 class="text-sm font-black text-gray-900 dark:text-white">Market data sync</h4><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Run the same guarded jobs used by the scheduler.</p></div>
                        <div class="flex flex-wrap gap-2">
                            <x-admin-sync-button title="equities:sync" label="Equities" class="bg-blue-600 hover:bg-blue-700 text-white" />
                            <x-admin-sync-button title="mf:sync-and-calculate" label="Mutual Funds" class="bg-violet-600 hover:bg-violet-700 text-white" />
                            <x-admin-sync-button title="market:sync-upstox-news" label="News" />
                            <x-admin-sync-button title="market:sync-upstox-events" label="Corporate Actions" class="bg-rose-600 hover:bg-rose-700 text-white" />
                            <x-admin-sync-button title="market:sync-upstox-insights" label="IPO & FII/DII" class="bg-emerald-600 hover:bg-emerald-700 text-white" />
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 xl:grid-cols-2">
                    <div>
                        <div class="mb-4 flex items-center justify-between gap-3"><h4 class="text-xs font-black uppercase tracking-widest text-gray-400 dark:text-gray-500"><i class="fas fa-building-columns mr-2 text-amber-500"></i>Latest IPOs</h4><a href="{{ route('admin.market-datasets.insights') }}" class="text-xs font-black text-amber-600">View all</a></div>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-white/5"><table class="w-full min-w-[540px] text-left text-sm"><thead class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400 dark:bg-white/[0.02]"><tr><th class="p-3">Company</th><th class="p-3">Status</th><th class="p-3">Dates</th><th class="p-3 text-right">Price</th></tr></thead><tbody class="divide-y divide-gray-100 dark:divide-white/5">@forelse($latestIpos as $ipo)<tr><td class="p-3"><div class="font-bold text-gray-900 dark:text-white">{{ $ipo->name }}</div><div class="text-[10px] text-gray-400">{{ $ipo->symbol ?: $ipo->isin ?: '—' }}</div></td><td class="p-3 text-xs font-black uppercase text-amber-600">{{ $ipo->status }}</td><td class="p-3 text-xs text-gray-600 dark:text-gray-300">{{ $ipo->bidding_start_date?->format('d M') ?: 'TBA' }} – {{ $ipo->bidding_end_date?->format('d M Y') ?: 'TBA' }}</td><td class="p-3 text-right text-xs font-bold text-gray-900 dark:text-white">{{ $ipo->minimum_price !== null ? '₹'.number_format($ipo->minimum_price, 0) : '—' }}{{ $ipo->maximum_price !== null ? ' – ₹'.number_format($ipo->maximum_price, 0) : '' }}</td></tr>@empty<tr><td colspan="4" class="p-6 text-center text-gray-400">No IPO data stored yet.</td></tr>@endforelse</tbody></table></div>
                    </div>
                    <div>
                        <div class="mb-4 flex items-center justify-between gap-3"><h4 class="text-xs font-black uppercase tracking-widest text-gray-400 dark:text-gray-500"><i class="fas fa-scale-balanced mr-2 text-emerald-500"></i>FII/DII Cash Activity</h4><a href="{{ route('admin.market-datasets.insights') }}" class="text-xs font-black text-amber-600">View all</a></div>
                        <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-white/5"><table class="w-full min-w-[500px] text-left text-sm"><thead class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400 dark:bg-white/[0.02]"><tr><th class="p-3">Date</th><th class="p-3">Investor</th><th class="p-3 text-right">Buy</th><th class="p-3 text-right">Net</th></tr></thead><tbody class="divide-y divide-gray-100 dark:divide-white/5">
                            @forelse($latestInstitutionalActivity as $row)
                                @php
                                    $net = ($row->buy_amount ?? 0) - ($row->sell_amount ?? 0);
                                @endphp
                                <tr><td class="p-3 text-xs text-gray-600 dark:text-gray-300">{{ $row->activity_at?->timezone($dashboardTimezone)->format('d M Y') }}</td><td class="p-3 text-xs font-black uppercase text-gray-900 dark:text-white">{{ $row->investor_type }}</td><td class="p-3 text-right text-xs text-gray-600 dark:text-gray-300">₹{{ number_format((float) $row->buy_amount, 2) }} Cr</td><td class="p-3 text-right text-xs font-black {{ $net >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $net >= 0 ? '+' : '' }}₹{{ number_format($net, 2) }} Cr</td></tr>
                            @empty
                                <tr><td colspan="4" class="p-6 text-center text-gray-400">No institutional activity stored yet.</td></tr>
                            @endforelse
                        </tbody></table></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-bell text-rose-600 dark:text-rose-500 text-sm"></i>
                            <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Latest Market Nudges</h4>
                        </div>
                        <a href="{{ auth()->user()->is_admin ? route('admin.nudges.index') : route('market.nudges') }}" class="text-xs font-black text-amber-600 hover:text-amber-700">{{ auth()->user()->is_admin ? 'Manage Nudges' : 'View All' }} <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                    <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-white/5">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400 dark:bg-white/[0.02]"><tr><th class="p-3">Instrument</th><th class="p-3">Signal</th><th class="p-3">Type</th><th class="p-3">Observed</th><th class="p-3 text-right">Price</th></tr></thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                @forelse($latestNudges as $nudge)
                                    @php
                                        $nudgeCategory = \App\Models\StockNudge::categoryForRule($nudge->rule) ?? 'market';
                                        $nudgeName = $nudge->equity?->company_name ?: ($nudge->index?->index_name ?: ($nudge->index_code ?: $nudge->isin));
                                        $nudgeSymbol = $nudge->index_code ?: ($nudge->equity?->nse_symbol ?: $nudge->equity?->bse_symbol);
                                        $nudgeObservedAt = $nudge->observed_at?->copy()->timezone($dashboardTimezone);
                                    @endphp
                                    <tr>
                                        <td class="p-3"><div class="font-bold text-gray-900 dark:text-white">{{ $nudgeName }}</div><div class="text-[10px] text-gray-400">{{ $nudgeSymbol }} · {{ $nudge->exchange }}</div></td>
                                        <td class="p-3"><div class="font-bold text-gray-800 dark:text-gray-200">{{ $nudge->title }}</div><div class="text-xs text-gray-500 dark:text-gray-400">{{ str_replace('_', ' ', $nudge->rule) }}</div></td>
                                        <td class="p-3"><span class="text-[10px] font-black uppercase text-rose-600 dark:text-rose-400">{{ $nudgeCategory }}</span></td>
                                        <td class="p-3 text-xs text-gray-600 dark:text-gray-300">{{ $nudgeObservedAt?->format('d M Y, h:i A') ?: '—' }}{{ $nudgeObservedAt ? ' IST' : '' }}</td>
                                        <td class="p-3 text-right font-bold text-gray-900 dark:text-white">{{ $nudge->observed_price !== null ? '₹'.number_format((float) $nudge->observed_price, 2) : '—' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="p-6 text-center text-sm text-gray-400">No market nudges have been generated yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @php
                    $latestCorporateActions = \App\Models\CorporateAction::query()
                        ->orderByDesc('expiry_date')
                        ->orderByDesc('id')
                        ->limit(5)
                        ->get();
                @endphp
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar-check text-amber-600 dark:text-amber-500 text-sm"></i>
                            <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Latest Corporate Actions</h4>
                        </div>
                        <a href="{{ route('admin.corporate-actions.index') }}" class="text-xs font-black text-amber-600 hover:text-amber-700">Sync & View All <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                    <div class="overflow-x-auto rounded-xl border border-gray-100 dark:border-white/5">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="bg-gray-50 text-[10px] uppercase tracking-wider text-gray-400 dark:bg-white/[0.02]"><tr><th class="p-3">Company</th><th class="p-3">Event</th><th class="p-3">Ex date</th><th class="p-3">Value</th><th class="p-3 text-right">View</th></tr></thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                                @forelse($latestCorporateActions as $action)
                                    <tr><td class="p-3"><div class="font-bold text-gray-900 dark:text-white">{{ $action->company_name ?: $action->isin }}</div><div class="text-[10px] text-gray-400">{{ $action->symbol ?: $action->isin }}</div></td><td class="p-3"><span class="text-[10px] font-black text-amber-600">{{ $action->type }}</span><div class="text-xs text-gray-600 dark:text-gray-300">{{ $action->name }}</div></td><td class="p-3 text-xs text-gray-600 dark:text-gray-300">{{ $action->expiry_date?->format('d M Y') ?: '—' }}</td><td class="p-3 text-xs text-gray-600 dark:text-gray-300">{{ $action->amount !== null ? '₹'.number_format((float) $action->amount, 4) : ($action->ratio ?: '—') }}</td><td class="p-3 text-right"><a href="{{ route('admin.corporate-actions.show', $action) }}" class="text-xs font-bold text-amber-600">Details</a></td></tr>
                                @empty
                                    <tr><td colspan="5" class="p-6 text-center text-sm text-gray-400">No corporate actions stored yet. Use Sync & View All to fetch them.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div
            class="bg-white dark:bg-[#161e2d] rounded-[2rem] shadow-2xl border border-gray-100 dark:border-white/5 p-6 md:p-12 text-center max-w-4xl mx-auto mt-6 md:mt-10 transition-all duration-700 relative overflow-hidden group">
            <!-- Animated background element for premium feel -->
            <div
                class="absolute -top-24 -right-24 w-64 h-64 bg-amber-500/10 rounded-full blur-[100px] pointer-events-none group-hover:bg-amber-500/20 transition-all duration-1000">
            </div>

            <div class="relative z-10">
                <div
                    class="inline-flex justify-center items-center w-20 h-20 md:w-24 md:h-24 rounded-3xl bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-500 mb-8 border border-amber-100 dark:border-amber-500/20 transform rotate-3 hover:rotate-0 transition-transform duration-500 shadow-inner">
                    <i class="fas fa-rocket text-3xl md:text-4xl"></i>
                </div>
                <h3 class="text-2xl md:text-4xl font-black text-gray-900 dark:text-white tracking-tight mb-4">Welcome back,
                    {{ auth()->user()->first_name ?? auth()->user()->name }}!</h3>
                <p
                    class="text-base md:text-xl text-gray-500 dark:text-gray-400 max-w-2xl mx-auto font-medium leading-relaxed">
                    Your professional geo-platform is ready. Harness the power of global data at your fingertips.</p>

                @php
                    $dashboardSub = auth()
                        ->user()
                        ->subscriptions()
                        ->with('plan.features')
                        ->where('status', 'active')
                        ->where(function ($query) use ($dashboardNow) {
                            $query->whereNull('expires_at')->orWhere('expires_at', '>', $dashboardNow);
                        })
                        ->latest()
                        ->first();
                    $dashboardPlan = $dashboardSub?->plan ?? auth()->user()->plan;
                    $creditsExhausted =
                        $dashboardSub &&
                        $dashboardSub->available_credits <= 0 &&
                        !is_null($dashboardPlan?->api_hits_limit);
                @endphp

                @if ($creditsExhausted)
                    <!-- Top-up Alert -->
                    <div
                        class="mt-8 p-6 bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-500/20 rounded-[2rem] flex flex-col md:flex-row items-center justify-between text-left gap-6 transition-all hover:border-red-500/40 shadow-xl shadow-red-500/5 group/topup-banner relative overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-red-600/5 to-transparent opacity-0 group-hover/topup-banner:opacity-100 transition-opacity duration-700">
                        </div>
                        <div class="flex items-center gap-5 relative z-10">
                            <div
                                class="w-14 h-14 rounded-2xl bg-red-100 dark:bg-red-500/20 flex items-center justify-center text-red-600 dark:text-red-500 flex-shrink-0 shadow-inner ring-1 ring-red-200/50 dark:ring-red-500/20">
                                <i class="fas fa-bolt text-xl animate-pulse"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tight">
                                    Credits Exhausted</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mt-0.5">Need more hits? Top
                                    up <span class="text-red-600 dark:text-red-500 font-bold">20,000 credits</span>
                                    instantly for just <span class="text-gray-900 dark:text-white font-black">₹100</span>.
                                </p>
                            </div>
                        </div>
                        <button id="topup-btn" onclick="handleTopup()"
                            class="group/btn relative inline-flex items-center px-8 py-4 border border-transparent text-lg font-black rounded-2xl text-white bg-red-600 hover:bg-red-500 shadow-xl shadow-red-600/20 hover:shadow-red-500/40 transition-all active:scale-95 whitespace-nowrap z-10">
                            <span class="relative z-10">Top up Now</span>
                            <i
                                class="fas fa-plus-circle ml-3 transition-transform group-hover/btn:scale-110 group-hover/btn:rotate-90 relative z-10"></i>
                        </button>
                    </div>
                @endif

                <div
                    class="mt-8 md:mt-12 p-6 md:p-10 bg-gray-50 dark:bg-white/[0.03] border border-gray-200 dark:border-white/10 rounded-3xl flex flex-col md:flex-row items-center justify-between text-left gap-8 transition-all hover:border-amber-500/30 shadow-sm relative overflow-hidden group/plan-card">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-amber-500/5 rounded-full blur-3xl -mr-16 -mt-16 group-hover/plan-card:bg-amber-500/10 transition-colors duration-1000">
                    </div>
                    <div class="relative z-10">
                        <h4 class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-[0.3em] mb-3">
                            Your Active Ecosystem</h4>
                        <div class="flex items-center flex-wrap gap-3">
                            <span
                                class="text-2xl md:text-3xl font-black text-gray-900 dark:text-white tracking-tight">{{ $dashboardPlan ? $dashboardPlan->name : 'Explorer' }}</span>
                            @if ($dashboardSub)
                                <span
                                    class="px-3 py-1 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-500 text-[10px] font-black uppercase tracking-widest border border-emerald-500/20 shadow-sm">Active</span>
                            @else
                                <span
                                    class="px-3 py-1 rounded-xl bg-gray-500/10 text-gray-500 dark:text-gray-400 text-[10px] font-black uppercase tracking-widest border border-gray-500/20">Inactive</span>
                            @endif
                            @if ($dashboardPlan && ($dashboardPlan->amount ?? 1) <= 0)
                                <span
                                    class="px-3 py-1 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-500 text-[10px] font-black uppercase tracking-widest border border-blue-500/20 shadow-sm">Free
                                    Tier</span>
                            @endif
                        </div>
                        @if ($dashboardSub)
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-2 font-bold flex items-center">
                                <i class="fas fa-calendar-alt mr-2 opacity-60"></i>
                                @if (\Carbon\Carbon::parse($dashboardSub->expires_at)->year > 2100)
                                    LIFETIME ACCESS GRANTED
                                @else
                                    VALID UNTIL {{ $dashboardSub->expires_at->copy()->timezone($dashboardTimezone)->format('M d, Y, h:i A') }} IST
                                @endif
                            </p>
                        @else
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-2 font-bold flex items-center">
                                <i class="fas fa-info-circle mr-2 opacity-60"></i>
                                UPGRADE TO UNLOCK PREMIUM GEO-ANALYTICS
                            </p>
                        @endif
                    </div>
                    @if (!$dashboardSub || ($dashboardPlan && ($dashboardPlan->amount ?? 1) <= 0))
                        <a href="{{ route('contact', ['subject' => 'Business Plan Enquiry']) }}"
                            class="group/btn relative inline-flex items-center px-10 py-5 border border-transparent text-lg font-black rounded-[1.5rem] text-white bg-gradient-to-br from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 shadow-[0_10px_30px_-10px_rgba(217,119,6,0.5)] hover:shadow-[0_15px_40px_-10px_rgba(217,119,6,0.6)] transition-all active:scale-95 whitespace-nowrap z-10">
                            Contact Our Team
                            <i
                                class="fas fa-crown ml-3 transition-transform group-hover/btn:scale-110 group-hover/btn:rotate-6"></i>
                        </a>
                    @else
                        <a href="{{ route('contact', ['subject' => 'Business Plan Enquiry']) }}"
                            class="group/btn relative inline-flex items-center px-10 py-5 border border-amber-600/20 text-lg font-black rounded-[1.5rem] text-amber-700 dark:text-amber-300 bg-amber-600/5 hover:bg-amber-600 hover:text-white dark:hover:text-white transition-all active:scale-95 whitespace-nowrap z-10 overflow-hidden">
                            <span class="relative z-10">Discuss Business Plan</span>
                            <i
                                class="fas fa-exchange-alt ml-3 transition-transform group-hover/btn:translate-x-1 relative z-10"></i>
                        </a>
                    @endif
                </div>

                @php
                    $dashboardPlan?->loadMissing('features');
                    $canUse = fn (string $feature) => $dashboardPlan && $dashboardPlan->hasFeature($feature);
                    $availableApiDocs = [];

                    if ($canUse(\App\Models\SubscriptionFeature::MODULE_INDIA_PINCODE_API)) {
                        $availableApiDocs[] = [
                            'category' => 'India Pincode',
                            'icon' => 'fa-map-pin',
                            'color' => 'emerald',
                            'items' => [
                                ['method' => 'GET', 'path' => '/api/v1/india/pincode/{pincode}', 'description' => 'Fetch one Indian pincode as a single object.', 'anchor' => 'india-pincode'],
                            ],
                        ];
                    }

                    if ($canUse(\App\Models\SubscriptionFeature::MODULE_IFSC_API)) {
                        $availableApiDocs[] = [
                            'category' => 'IFSC Lookup',
                            'icon' => 'fa-university',
                            'color' => 'blue',
                            'items' => [
                                ['method' => 'GET', 'path' => '/api/v1/bank/ifsc/{ifsc}', 'description' => 'Fetch bank branch details using an IFSC code.', 'anchor' => 'branch-info'],
                            ],
                        ];
                    }

                    if ($canUse(\App\Models\SubscriptionFeature::MODULE_ADDRESS_API)) {
                        $availableApiDocs[] = [
                            'category' => 'Address & Geography',
                            'icon' => 'fa-globe-asia',
                            'color' => 'amber',
                            'items' => [
                                ['method' => 'GET', 'path' => '/api/v1/countries', 'description' => 'List and filter countries.', 'anchor' => 'countries'],
                                ['method' => 'GET', 'path' => '/api/v1/states', 'description' => 'List and filter states.', 'anchor' => 'states'],
                                ['method' => 'GET', 'path' => '/api/v1/cities', 'description' => 'List and filter cities.', 'anchor' => 'cities'],
                                ['method' => 'GET', 'path' => '/api/v1/pincodes', 'description' => 'Batch retrieve pincode records.', 'anchor' => 'pincodes'],
                                ['method' => 'GET', 'path' => '/api/v1/address/validate', 'description' => 'Validate an address and pincode.', 'anchor' => 'address-validate'],
                            ],
                        ];
                    }

                    if ($canUse(\App\Models\SubscriptionFeature::MODULE_BANKING_CURRENCY_API)) {
                        $availableApiDocs[] = [
                            'category' => 'Banking & Currency',
                            'icon' => 'fa-money-check-alt',
                            'color' => 'violet',
                            'items' => [
                                ['method' => 'GET', 'path' => '/api/v1/banks', 'description' => 'List supported banks.', 'anchor' => 'banks'],
                                ['method' => 'GET', 'path' => '/api/v1/banks/{bank}/branches', 'description' => 'List branches for a bank.', 'anchor' => 'bank-branches'],
                                ['method' => 'GET', 'path' => '/api/v1/currency/exchange', 'description' => 'Get currency exchange rates.', 'anchor' => 'currency-exchange'],
                            ],
                        ];
                    }

                    if ($canUse(\App\Models\SubscriptionFeature::MODULE_STOCKS_MUTUAL_FUNDS_API)) {
                        $availableApiDocs[] = [
                            'category' => 'Stocks & Mutual Funds',
                            'icon' => 'fa-chart-line',
                            'color' => 'rose',
                            'items' => [
                                ['method' => 'GET', 'path' => '/api/v1/equities', 'description' => 'Browse equity market data.', 'anchor' => 'list-equities'],
                                ['method' => 'GET', 'path' => '/api/v1/nudges/isin/{isin}', 'description' => 'Look up stock nudges by ISIN.', 'anchor' => 'stock-nudges-api'],
                                ['method' => 'GET', 'path' => '/api/v1/mf/list', 'description' => 'Browse mutual fund data.', 'anchor' => 'mf-list'],
                            ],
                        ];
                    }
                @endphp

                <div class="mt-8 md:mt-12 text-left bg-gray-50 dark:bg-white/[0.03] border border-gray-200 dark:border-white/10 rounded-3xl p-6 md:p-8 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div>
                            <h4 class="text-xl font-black text-gray-900 dark:text-white flex items-center gap-3">
                                <i class="fas fa-code text-amber-600 dark:text-amber-500"></i>
                                Your Available APIs
                            </h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Quick reference for the endpoints included in your active plan.</p>
                        </div>
                        <a href="{{ route('docs') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-amber-500/30 text-amber-700 dark:text-amber-400 text-sm font-bold hover:bg-amber-500/10 transition-colors">
                            Full API Docs <i class="fas fa-arrow-up-right-from-square ml-2 text-xs"></i>
                        </a>
                    </div>

                    @if(count($availableApiDocs))
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                            @foreach($availableApiDocs as $apiGroup)
                                <div class="rounded-2xl bg-white dark:bg-[#111827] border border-gray-200 dark:border-white/10 overflow-hidden">
                                    <div class="px-5 py-4 border-b border-gray-100 dark:border-white/10 flex items-center gap-3">
                                        <span class="w-9 h-9 rounded-xl bg-{{ $apiGroup['color'] }}-500/10 text-{{ $apiGroup['color'] }}-600 dark:text-{{ $apiGroup['color'] }}-400 flex items-center justify-center"><i class="fas {{ $apiGroup['icon'] }}"></i></span>
                                        <h5 class="font-black text-gray-900 dark:text-white">{{ $apiGroup['category'] }}</h5>
                                    </div>
                                    <div class="divide-y divide-gray-100 dark:divide-white/5">
                                        @foreach($apiGroup['items'] as $api)
                                            <a href="{{ route('docs') }}#{{ $api['anchor'] }}" class="block px-5 py-4 hover:bg-gray-50 dark:hover:bg-white/[0.03] transition-colors">
                                                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                                                    <span class="text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase">{{ $api['method'] }}</span>
                                                    <code class="text-xs md:text-sm text-gray-800 dark:text-gray-200 break-all">{{ $api['path'] }}</code>
                                                </div>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $api['description'] }}</p>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-gray-300 dark:border-white/10 p-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            No API modules are assigned to your active plan yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="mt-8 bg-white dark:bg-[#161e2d] rounded-2xl shadow-sm border border-gray-200 dark:border-white/5 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 dark:border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-black text-gray-900 dark:text-white flex items-center gap-3">
                    <i class="fas fa-history text-amber-600 dark:text-amber-500"></i>
                    Recent API Requests
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ auth()->user()->is_admin ? 'Latest requests across all users.' : 'Your latest API requests and their status.' }}
                </p>
            </div>
            <a href="{{ route('api-logs.index') }}" class="text-sm font-bold text-amber-600 hover:text-amber-700 dark:text-amber-500">
                View all logs <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-white/5">
                <thead class="bg-gray-50 dark:bg-white/[0.02]">
                    <tr>
                        @if(auth()->user()->is_admin)
                            <th class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">User</th>
                        @endif
                        <th class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Endpoint</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Method</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                    @forelse($recentApiLogs as $apiLog)
                        @php
                            $statusColor = $apiLog->status_code >= 500 ? 'red' : ($apiLog->status_code >= 400 ? 'amber' : 'emerald');
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                            @if(auth()->user()->is_admin)
                                <td class="px-6 py-4 text-sm font-bold text-gray-700 dark:text-gray-300 whitespace-nowrap">{{ $apiLog->user?->name ?? 'Deleted user' }}</td>
                            @endif
                            <td class="px-6 py-4"><code class="text-xs text-gray-700 dark:text-gray-300 break-all">/{{ $apiLog->endpoint }}</code></td>
                            <td class="px-6 py-4 text-xs font-black text-gray-600 dark:text-gray-400">{{ $apiLog->method }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full bg-{{ $statusColor }}-500/10 text-{{ $statusColor }}-700 dark:text-{{ $statusColor }}-400 text-xs font-black">{{ $apiLog->status_code }}</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ auth()->user()->formatDate($apiLog->created_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->is_admin ? 5 : 4 }}" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">No API requests have been recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function handleTopup() {
            const btn = document.getElementById('topup-btn');
            const originalHtml = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-3"></i> Processing...';

            $.ajax({
                url: "{{ route('pricing.topup.order') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.order_id) {
                        const options = {
                            "key": response.key,
                            "amount": response.amount,
                            "currency": "INR",
                            "name": "SetuGeo",
                            "description": "API Credit Top-up (20,000 Credits)",
                            "order_id": response.order_id,
                            "handler": function(res) {
                                verifyTopup(res);
                            },
                            "prefill": {
                                "name": "{{ auth()->user()->name }}",
                                "email": "{{ auth()->user()->email }}"
                            },
                            "theme": {
                                "color": "#d97706"
                            },
                            "modal": {
                                "onindex": function() {
                                    btn.disabled = false;
                                    btn.innerHTML = originalHtml;
                                }
                            }
                        };
                        const rzp = new Razorpay(options);
                        rzp.open();
                    }
                },
                error: function(xhr) {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    toastr.error(xhr.responseJSON?.message || 'Failed to create top-up order.');
                }
            });
        }

        function verifyTopup(paymentResponse) {
            $.ajax({
                url: "{{ route('pricing.topup.verify') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    razorpay_order_id: paymentResponse.razorpay_order_id,
                    razorpay_payment_id: paymentResponse.razorpay_payment_id,
                    razorpay_signature: paymentResponse.razorpay_signature
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'Payment verification failed.');
                }
            });
        }
    </script>
@endpush
