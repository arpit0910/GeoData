@extends('layouts.app')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Equities</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium">Manage and view all listed companies in the
                database.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <x-admin-sync-button title="equities:sync" label="Sync Equities" />
            <button type="button" onclick="openLogoSyncModal()"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-2.5 text-sm font-black text-white transition-colors">
                <i class="fas fa-image mr-2"></i><span>Sync Logos</span>
            </button>
            <a href="{{ route('equities.export') }}"
                class="inline-flex items-center px-5 py-2.5 text-sm font-bold rounded-xl border border-gray-200 dark:border-white/10 text-gray-700 dark:text-gray-300 bg-white dark:bg-white/5 hover:bg-gray-50 transition-all">
                <i class="fas fa-download mr-2 text-amber-500"></i> Export CSV
            </a>
            <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')"
                class="inline-flex items-center px-5 py-2.5 text-sm font-bold rounded-xl border border-gray-200 dark:border-white/10 text-gray-700 dark:text-gray-300 bg-white dark:bg-white/5 hover:bg-gray-50 transition-all">
                <i class="fas fa-upload mr-2 text-amber-500"></i> Import CSV
            </button>
            <button type="button" onclick="document.getElementById('marketDataImportModal').classList.remove('hidden')"
                class="inline-flex items-center px-5 py-2.5 text-sm font-bold rounded-xl border border-violet-200 dark:border-violet-500/20 text-violet-700 dark:text-violet-300 bg-violet-50 dark:bg-violet-500/10 hover:bg-violet-100 transition-all">
                <i class="fas fa-cloud-upload-alt mr-2"></i> Sync Instrument JSON
            </button>
            <a href="{{ route('equities.prices') }}"
                class="inline-flex items-center px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-amber-600 hover:bg-amber-700 transition-all shadow-lg hover:scale-[1.02] active:scale-[0.98]">
                <i class="fas fa-chart-line mr-2"></i> Price Records
            </a>
        </div>
    </div>

    {{-- Sync Logos Progress Modal --}}
    <div id="logoSyncModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="logoSyncTitle">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" onclick="closeLogoSyncModal()"></div>
            <div class="relative bg-white dark:bg-[#0f172a] border border-gray-200 dark:border-white/10 rounded-2xl shadow-2xl w-full max-w-2xl p-6 z-10">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <h2 id="logoSyncTitle" class="text-xl font-black text-gray-900 dark:text-white">Sync Equity Logos</h2>
                        <p id="logoSyncSubtitle" class="text-xs text-gray-500 dark:text-gray-400 mt-1">Downloads SVG company logos by ISIN for active NSE &amp; BSE stocks.</p>
                    </div>
                    <button type="button" onclick="closeLogoSyncModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-white text-lg leading-none" aria-label="Close modal">&times;</button>
                </div>

                <label class="mb-4 flex items-center gap-2 text-xs font-bold text-gray-600 dark:text-gray-300 cursor-pointer">
                    <input id="logoSyncForce" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Re-download logos that already exist locally</span>
                </label>

                <div class="mb-4">
                    <div class="flex items-center justify-between text-xs font-bold text-gray-600 dark:text-gray-300 mb-1.5">
                        <span id="logoSyncProgressText">Ready to start</span>
                        <span id="logoSyncPercent">0%</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-gray-100 dark:bg-white/10 overflow-hidden">
                        <div id="logoSyncProgressBar" class="h-full bg-emerald-600 transition-all duration-300" style="width: 0%"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    <div class="rounded-xl border border-emerald-200 dark:border-emerald-500/20 bg-emerald-50 dark:bg-emerald-500/10 p-3">
                        <div class="text-[11px] font-bold uppercase text-emerald-700 dark:text-emerald-300">Added</div>
                        <div id="logoCountDownloaded" class="mt-1 text-xl font-black text-emerald-800 dark:text-emerald-200">0</div>
                    </div>
                    <div class="rounded-xl border border-blue-200 dark:border-blue-500/20 bg-blue-50 dark:bg-blue-500/10 p-3">
                        <div class="text-[11px] font-bold uppercase text-blue-700 dark:text-blue-300">Already Present</div>
                        <div id="logoCountExisting" class="mt-1 text-xl font-black text-blue-800 dark:text-blue-200">0</div>
                    </div>
                    <div class="rounded-xl border border-amber-200 dark:border-amber-500/20 bg-amber-50 dark:bg-amber-500/10 p-3">
                        <div class="text-[11px] font-bold uppercase text-amber-700 dark:text-amber-300">Unavailable</div>
                        <div id="logoCountMissing" class="mt-1 text-xl font-black text-amber-800 dark:text-amber-200">0</div>
                    </div>
                    <div class="rounded-xl border border-rose-200 dark:border-rose-500/20 bg-rose-50 dark:bg-rose-500/10 p-3">
                        <div class="text-[11px] font-bold uppercase text-rose-700 dark:text-rose-300">Failed</div>
                        <div id="logoCountFailed" class="mt-1 text-xl font-black text-rose-800 dark:text-rose-200">0</div>
                    </div>
                </div>

                <div id="logoSyncLog" class="h-56 overflow-y-auto rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-black/20 p-3 text-xs font-mono space-y-1 mb-5">
                    <p class="text-gray-400">Click "Start Sync" to begin syncing stock logos...</p>
                </div>

                <div class="flex justify-end gap-3">
                    <button id="logoSyncStopBtn" type="button" onclick="stopLogoSync()" class="hidden px-4 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-xl transition-all">Stop</button>
                    <button id="logoSyncCloseBtn" type="button" onclick="closeLogoSyncModal()" class="px-4 py-2.5 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-white/5 rounded-xl transition-all">Close</button>
                    <button id="logoSyncStartBtn" type="button" onclick="startLogoSync()" class="px-5 py-2.5 text-sm font-black text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-lg transition-all">
                        <i class="fas fa-play mr-1.5"></i>Start Sync
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Instrument JSON Import Modal --}}
    <div id="marketDataImportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                onclick="document.getElementById('marketDataImportModal').classList.add('hidden')"></div>
            <div class="relative bg-white dark:bg-[#0f172a] border border-gray-200 dark:border-white/10 rounded-2xl shadow-2xl w-full max-w-lg p-6 z-10">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-violet-50 dark:bg-violet-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-link text-2xl text-violet-600 dark:text-violet-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Sync Instruments Master</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Upload exchange <code>complete.json</code>. Records are matched by ISIN and NSE/BSE attributes are updated.</p>
                </div>

                <form id="marketDataImportForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-400 mb-2">Instrument Master JSON File</label>
                        <input type="file" name="file" id="market_data_file" required accept=".json,application/json"
                            class="w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-violet-500 transition-all">
                        <p class="mt-2 text-xs text-gray-400">Maximum size: 100 MB. Only NSE_EQ and BSE_EQ instruments with valid ISINs are imported.</p>
                    </div>

                    <div id="marketDataImportStatus" class="hidden mb-6 p-4 rounded-xl bg-violet-50 dark:bg-violet-500/10 border border-violet-100 dark:border-violet-500/20">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-circle-notch fa-spin text-violet-600 dark:text-violet-400"></i>
                            <span id="marketDataImportStatusText" class="text-xs font-bold text-violet-700 dark:text-violet-300">Uploading and mapping instruments...</span>
                        </div>
                    </div>

                    <div id="marketDataImportResult" class="hidden mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-xs text-emerald-800 dark:text-emerald-200"></div>

                    <div class="flex justify-end gap-3" id="marketDataImportActions">
                        <button type="button" onclick="document.getElementById('marketDataImportModal').classList.add('hidden')"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-white/5 rounded-xl transition-all">Close</button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-violet-600 hover:bg-violet-700 rounded-xl shadow-lg shadow-violet-500/30 transition-all">Upload & Sync</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Import Modal --}}
    <div id="importModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                onclick="document.getElementById('importModal').classList.add('hidden')"></div>
            <div
                class="relative bg-white dark:bg-[#0f172a] border border-gray-200 dark:border-white/10 rounded-2xl shadow-2xl w-full max-w-sm p-6 z-10">
                <div class="text-center mb-6">
                    <div
                        class="w-16 h-16 bg-amber-50 dark:bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-import text-2xl text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-4">Import Equities</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Upload a CSV to bulk add or update company
                        records.</p>
                </div>

                <form id="importForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-400 mb-2">Select CSV File</label>
                        <input type="file" name="file" id="import_file" required accept=".csv"
                            class="w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500 transition-all">
                        <p class="mt-2 text-xs text-gray-400">Headers: isin, company_name, nse_symbol, bse_symbol, industry,
                            market_cap, market_cap_category, face_value, listing_date, is_active</p>
                    </div>

                    <div id="importStatus"
                        class="hidden mb-6 p-4 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-100 dark:border-amber-500/20">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-circle-notch fa-spin text-amber-600 dark:text-amber-400"></i>
                            <span class="text-xs font-bold text-amber-700 dark:text-amber-300">Processing file...</span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3" id="importActions">
                        <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                            class="flex-1 px-4 py-3 text-sm font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-white/5 rounded-xl transition-all">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-lg shadow-amber-500/30 transition-all">
                            Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div
        class="bg-white dark:bg-[#0f172a]/80 backdrop-blur-xl border border-gray-200 dark:border-white/5 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 overflow-x-auto">
            <table id="equitiesTable" class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            Icon</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            ISIN</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            Company Name</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            NSE Symbol</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            BSE Symbol</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            Industry</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            Trading Metadata</th>
                        <th class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4">
                            Category</th>
                        <th
                            class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4 text-center">
                            Active</th>
                        <th
                            class="text-xs font-bold text-gray-400 border-b border-gray-100 dark:border-white/5 pb-4 px-4 text-right">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-white/5"></tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const table = $('#equitiesTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 100,
                ajax: "{{ route('equities.index') }}",
                columns: [{
                        data: 'logo_url',
                        name: 'logo_url',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            const initials = (row.company_name || row.nse_symbol || '?')
                                .split(/\s+/).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase();
                            const safeInitials = $('<div>').text(initials).html();
                            if (!data) {
                                return `<span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-[10px] font-black text-gray-500 dark:bg-white/10">${safeInitials}</span>`;
                            }
                            return `<span class="inline-flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-white p-1 ring-1 ring-gray-200 dark:ring-white/10"><img src="${data}" alt="" class="h-full w-full object-contain" loading="lazy" onerror="this.parentElement.outerHTML='<span class=&quot;inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-[10px] font-black text-gray-500 dark:bg-white/10&quot;>${safeInitials}</span>'"></span>`;
                        }
                    }, {
                        data: 'isin',
                        name: 'isin',
                        className: 'text-xs'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name',
                        className: 'font-bold text-gray-900 dark:text-white'
                    },
                    {
                        data: 'nse_symbol',
                        name: 'nse_symbol',
                        render: function(data) {
                            return data ? data : '<span class="text-gray-400">N/A</span>';
                        }
                    },
                    {
                        data: 'bse_symbol',
                        name: 'bse_symbol',
                        render: function(data) {
                            return data ? data : '<span class="text-gray-400">N/A</span>';
                        }
                    },
                    {
                        data: 'industry',
                        name: 'industry',
                        render: function(data) {
                            return data ? data : '<span class="text-gray-400">N/A</span>';
                        }
                    },
                    {
                        data: null,
                        name: 'trading_metadata',
                        orderable: false,
                        searchable: false,
                        className: 'text-xs whitespace-nowrap',
                        render: function(data, type, row) {
                            const lot = row.market_lot ?? 'N/A';
                            const mtf = row.mtf_enabled === null ? 'N/A' : (row.mtf_enabled ? 'Yes' : 'No');
                            const cas = row.cas_eligible === null ? 'N/A' : (row.cas_eligible ? 'Yes' : 'No');
                            return `<div>Lot: <strong>${lot}</strong></div><div class="text-gray-400">MTF: ${mtf} · CAS: ${cas}</div>`;
                        }
                    },
                    {
                        data: 'market_cap_category',
                        name: 'market_cap_category',
                        render: function(data) {
                            return data ? data : '<span class="text-gray-400">N/A</span>';
                        }
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        className: 'text-center font-sans font-bold',
                        render: function(data) {
                            return data ?
                                '<span class="text-emerald-500">Active</span>' :
                                '<span class="text-gray-400">No</span>';
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-right whitespace-nowrap',
                        render: function(data, type, row) {
                            let viewUrl = "{{ route('equities.show', ':id') }}".replace(':id',
                                data);
                            let editUrl = "{{ route('equities.edit', ':id') }}".replace(':id',
                                data);
                            let pricesUrl = "{{ route('equities.prices') }}?isin=" + row.isin;
                            return `
                            <div class="flex justify-end gap-1">
                                <a href="${viewUrl}" class="p-2 text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 rounded-lg transition-colors" title="View Details">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="${editUrl}" class="p-2 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 rounded-lg transition-colors" title="Edit Metadata">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <a href="${pricesUrl}" class="p-2 text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 rounded-lg transition-colors" title="Price Records">
                                    <i class="fas fa-list-ol text-sm"></i>
                                </a>
                            </div>`;
                        }
                    }
                ],
                order: [
                    [1, 'asc']
                ],
                dom: '<"flex flex-col sm:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col sm:flex-row justify-between items-center mt-4"ip>',
            });

            $('#importForm').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const status = $('#importStatus');
                const actions = $('#importActions');

                status.removeClass('hidden');
                actions.addClass('opacity-50 pointer-events-none');

                $.ajax({
                    url: "{{ route('equities.import') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            alert(res.message);
                            document.getElementById('importModal').classList.add('hidden');
                            table.ajax.reload();
                        } else {
                            alert('Error: ' + res.message);
                        }
                    },
                    error: function(err) {
                        let msg = 'Error importing data. Check CSV format.';
                        if (err.responseJSON && err.responseJSON.message) {
                            msg = err.responseJSON.message;
                        }
                        alert(msg);
                    },
                    complete: function() {
                        status.addClass('hidden');
                        actions.removeClass('opacity-50 pointer-events-none');
                    }
                });
            });

            $('#marketDataImportForm').on('submit', async function(e) {
                e.preventDefault();
                const form = this;
                const file = document.getElementById('market_data_file').files[0];
                const status = $('#marketDataImportStatus');
                const statusText = $('#marketDataImportStatusText');
                const result = $('#marketDataImportResult');
                const actions = $('#marketDataImportActions');
                const chunkSize = 512 * 1024;

                if (!file || !file.name.toLowerCase().endsWith('.json')) {
                    result.text('Please select a market instrument JSON file.').removeClass('hidden');
                    return;
                }
                if (file.size > 100 * 1024 * 1024) {
                    result.text('The selected file exceeds the 100 MB limit.').removeClass('hidden');
                    return;
                }

                status.removeClass('hidden');
                result.addClass('hidden').empty();
                actions.addClass('opacity-50 pointer-events-none');
                const uploadId = window.crypto && window.crypto.randomUUID
                    ? window.crypto.randomUUID()
                    : `${Date.now()}-${Math.random().toString(36).slice(2)}-${Math.random().toString(36).slice(2)}`;
                const totalChunks = Math.max(1, Math.ceil(file.size / chunkSize));

                try {
                    let responseBody = null;
                    for (let index = 0; index < totalChunks; index++) {
                        statusText.text(`Uploading part ${index + 1} of ${totalChunks}...`);
                        const payload = new FormData();
                        payload.append('_token', form.querySelector('[name="_token"]').value);
                        payload.append('upload_id', uploadId);
                        payload.append('chunk_index', index);
                        payload.append('total_chunks', totalChunks);
                        payload.append('original_name', file.name);
                        payload.append('chunk', file.slice(index * chunkSize, Math.min(file.size, (index + 1) * chunkSize)), `${index}.part`);

                        const response = await fetch("{{ route('equities.market-data.import.chunk') }}", {
                            method: 'POST',
                            headers: { 'Accept': 'application/json' },
                            body: payload
                        });
                        responseBody = await response.json().catch(() => null);
                        if (!response.ok || !responseBody || responseBody.success !== true) {
                            throw new Error(responseBody && responseBody.message
                                ? responseBody.message
                                : `Upload failed with HTTP ${response.status}.`);
                        }
                    }

                    statusText.text('Mapping ISIN records...');
                    const stats = responseBody.data;
                    result.removeClass('bg-rose-50 dark:bg-rose-500/10 border-rose-100 dark:border-rose-500/20 text-rose-800 dark:text-rose-200')
                        .addClass('bg-emerald-50 dark:bg-emerald-500/10 border-emerald-100 dark:border-emerald-500/20 text-emerald-800 dark:text-emerald-200')
                        .html(`
                            <p class="font-black mb-2">${responseBody.message}</p>
                            <div class="grid grid-cols-2 gap-2">
                                <span>Unique ISINs: <strong>${stats.unique_isins}</strong></span>
                                <span>Matched: <strong>${stats.existing}</strong></span>
                                <span>Added: <strong>${stats.added}</strong></span>
                                <span>Updated: <strong>${stats.updated}</strong></span>
                                <span>Invalid rows: <strong>${stats.invalid_rows}</strong></span>
                                <span>Unmapped existing: <strong>${stats.unmatched_existing}</strong></span>
                            </div>
                        `).removeClass('hidden');
                    form.reset();
                    table.ajax.reload(null, false);
                } catch (error) {
                    result.text(error.message || 'Unable to upload and process the JSON file.')
                        .removeClass('hidden bg-emerald-50 dark:bg-emerald-500/10 border-emerald-100 dark:border-emerald-500/20 text-emerald-800 dark:text-emerald-200')
                        .addClass('bg-rose-50 dark:bg-rose-500/10 border-rose-100 dark:border-rose-500/20 text-rose-800 dark:text-rose-200');
                } finally {
                    status.addClass('hidden');
                    statusText.text('Uploading and mapping instruments...');
                    actions.removeClass('opacity-50 pointer-events-none');
                }
            });
        });

        let logoSyncRunning = false;
        let logoSyncAbort = false;

        function openLogoSyncModal() {
            document.getElementById('logoSyncModal').classList.remove('hidden');
        }

        function closeLogoSyncModal() {
            if (logoSyncRunning) {
                logoSyncAbort = true;
            }
            document.getElementById('logoSyncModal').classList.add('hidden');
        }

        function stopLogoSync() {
            logoSyncAbort = true;
            document.getElementById('logoSyncProgressText').textContent = 'Stopping after current batch...';
        }

        async function startLogoSync() {
            if (logoSyncRunning) return;
            logoSyncRunning = true;
            logoSyncAbort = false;

            const startBtn = document.getElementById('logoSyncStartBtn');
            const stopBtn = document.getElementById('logoSyncStopBtn');
            const forceCheckbox = document.getElementById('logoSyncForce');
            const logEl = document.getElementById('logoSyncLog');
            const progressBar = document.getElementById('logoSyncProgressBar');
            const progressText = document.getElementById('logoSyncProgressText');
            const percentEl = document.getElementById('logoSyncPercent');

            startBtn.disabled = true;
            startBtn.classList.add('opacity-50', 'cursor-not-allowed');
            forceCheckbox.disabled = true;
            stopBtn.classList.remove('hidden');
            logEl.innerHTML = '';

            const totals = { downloaded: 0, existing: 0, missing: 0, failed: 0 };
            let processed = 0;
            let afterId = 0;
            let hasMore = true;
            let totalStocks = 0;

            const statusBadge = {
                downloaded: '<span class="text-emerald-600 dark:text-emerald-400 font-bold">[ADDED]</span>',
                existing: '<span class="text-blue-600 dark:text-blue-400 font-bold">[EXISTS]</span>',
                missing: '<span class="text-amber-600 dark:text-amber-400">[UNAVAILABLE]</span>',
                connection_skipped: '<span class="text-rose-600 dark:text-rose-400">[SKIPPED]</span>',
                failed: '<span class="text-rose-600 dark:text-rose-400 font-bold">[FAILED]</span>',
            };

            try {
                while (hasMore && !logoSyncAbort) {
                    let response = null;
                    let data = null;
                    let attempt = 0;

                    while (attempt < 3 && !logoSyncAbort) {
                        attempt++;
                        try {
                            response = await fetch("{{ route('equities.sync-logos') }}", {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({
                                    after_id: afterId,
                                    limit: 10,
                                    force: forceCheckbox.checked,
                                }),
                            });
                            data = await response.json().catch(() => null);
                            break;
                        } catch (networkError) {
                            if (attempt >= 3) {
                                throw networkError;
                            }
                            progressText.textContent = `Network hiccup, retrying batch (attempt ${attempt + 1}/3)...`;
                            await new Promise((resolve) => setTimeout(resolve, 1500));
                        }
                    }

                    if (logoSyncAbort) break;
                    if (!response || !response.ok || !data || data.success !== true) {
                        throw new Error((data && data.message) ? data.message : `Sync failed with HTTP ${response ? response.status : 'error'}.`);
                    }

                    totalStocks = data.total || totalStocks;
                    processed += data.processed_in_batch || 0;
                    afterId = data.next_after_id || afterId;
                    hasMore = Boolean(data.has_more);

                    totals.downloaded += data.counts.downloaded || 0;
                    totals.existing += data.counts.existing || 0;
                    totals.missing += data.counts.missing || 0;
                    totals.failed += (data.counts.failed || 0) + (data.counts.connection_skipped || 0);

                    document.getElementById('logoCountDownloaded').textContent = totals.downloaded;
                    document.getElementById('logoCountExisting').textContent = totals.existing;
                    document.getElementById('logoCountMissing').textContent = totals.missing;
                    document.getElementById('logoCountFailed').textContent = totals.failed;

                    const pct = totalStocks > 0 ? Math.min(100, Math.round((processed / totalStocks) * 100)) : 100;
                    progressBar.style.width = `${pct}%`;
                    percentEl.textContent = `${pct}%`;
                    progressText.textContent = `Processed ${processed.toLocaleString()} of ${totalStocks.toLocaleString()} active stocks`;

                    (data.items || []).forEach((item) => {
                        const row = document.createElement('div');
                        const safeName = $('<div>').text(item.company_name || '').html();
                        const safeMsg = item.message ? ' — ' + $('<div>').text(item.message).html() : '';
                        row.innerHTML = `${statusBadge[item.status] || '[INFO]'} <span class="text-gray-700 dark:text-gray-200">${item.isin}</span> ${safeName}${safeMsg}`;
                        logEl.appendChild(row);
                    });

                    while (logEl.children.length > 150) {
                        logEl.removeChild(logEl.firstChild);
                    }
                    logEl.scrollTop = logEl.scrollHeight;
                }

                progressText.textContent = logoSyncAbort
                    ? `Stopped at ${processed.toLocaleString()} of ${totalStocks.toLocaleString()} stocks.`
                    : `Completed! ${totals.downloaded.toLocaleString()} logos added, ${totals.existing.toLocaleString()} already present.`;

                if ($.fn.DataTable.isDataTable('#equitiesTable')) {
                    $('#equitiesTable').DataTable().ajax.reload(null, false);
                }
            } catch (error) {
                const errRow = document.createElement('div');
                errRow.className = 'text-rose-600 dark:text-rose-400 font-bold';
                errRow.textContent = error.message || 'Logo sync failed.';
                logEl.appendChild(errRow);
                progressText.textContent = 'Sync interrupted due to an error.';
            } finally {
                logoSyncRunning = false;
                startBtn.disabled = false;
                startBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                forceCheckbox.disabled = false;
                stopBtn.classList.add('hidden');
            }
        }
    </script>
@endpush
