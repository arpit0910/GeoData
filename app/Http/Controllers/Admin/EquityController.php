<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equity;
use App\Models\EquityPrice;
use App\Services\EquityIconSyncService;
use App\Services\UpstoxInstrumentSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class EquityController extends Controller
{
    /**
     * Display a listing of equities.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Equity::query();

            // Handle Search
            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function ($q) use ($search) {
                    $q->where('isin', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('nse_symbol', 'like', "%{$search}%")
                        ->orWhere('bse_symbol', 'like', "%{$search}%")
                        ->orWhere('upstox_nse_instrument_key', 'like', "%{$search}%")
                        ->orWhere('upstox_bse_instrument_key', 'like', "%{$search}%")
                        ->orWhere('industry', 'like', "%{$search}%")
                        ->orWhere('market_cap', 'like', "%{$search}%");
                });
            }

            $total = Equity::count();
            $filtered = $query->count();
            $limit = $request->length ?? 100;
            $start = $request->start ?? 0;

            $data = $query->skip($start)->take($limit)->get();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $total,
                'recordsFiltered' => $filtered,
                'data' => $data,
            ]);
        }

        return view('equities.index');
    }

    /**
     * Sync equity SVG logos in batches for the admin progress modal.
     */
    public function syncLogos(Request $request, EquityIconSyncService $iconSync): JsonResponse
    {
        $validated = $request->validate([
            'after_id' => ['nullable', 'integer', 'min:0'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'force' => ['nullable', 'boolean'],
        ]);

        try {
            $urlTemplate = $iconSync->urlTemplate();
        } catch (\RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }

        set_time_limit(120);
        $afterId = (int) ($validated['after_id'] ?? 0);
        $limit = (int) ($validated['limit'] ?? 25);
        $force = (bool) ($validated['force'] ?? false);

        $baseQuery = $iconSync->eligibleQuery();
        $total = (clone $baseQuery)->count();
        $batch = (clone $baseQuery)
            ->where('id', '>', $afterId)
            ->limit($limit)
            ->get(['id', 'isin', 'company_name', 'logo_url']);

        $counts = [
            'downloaded' => 0,
            'existing' => 0,
            'missing' => 0,
            'connection_skipped' => 0,
            'failed' => 0,
        ];
        $items = [];
        $nextAfterId = $afterId;

        foreach ($batch as $equity) {
            $result = $iconSync->syncOne($equity, $urlTemplate, $force);
            $counts[$result['status']] = ($counts[$result['status']] ?? 0) + 1;
            $items[] = $result;
            $nextAfterId = $equity->id;
        }

        $hasMore = $batch->isNotEmpty()
            && (clone $baseQuery)->where('id', '>', $nextAfterId)->exists();

        return response()->json([
            'success' => true,
            'total' => $total,
            'processed_in_batch' => $batch->count(),
            'next_after_id' => $nextAfterId,
            'has_more' => $hasMore,
            'counts' => $counts,
            'items' => $items,
        ]);
    }
    /**
     * Upload and sync an Upstox complete.json instrument master.
     */
    public function importUpstox(Request $request, UpstoxInstrumentSyncService $syncService): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:102400'],
        ]);

        $file = $request->file('file');
        if (strtolower($file->getClientOriginalExtension()) !== 'json') {
            return response()->json([
                'success' => false,
                'message' => 'Please upload the market instrument complete.json file.',
            ], 422);
        }

        set_time_limit(300);

        try {
            $stats = $syncService->sync($file->getRealPath());

            Log::info('Upstox instrument master imported by admin.', [
                'admin_id' => $request->user()?->id,
                'original_name' => $file->getClientOriginalName(),
                'stats' => $stats,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Market instruments synced successfully.',
                'data' => $stats,
            ]);
        } catch (\Throwable $exception) {
            Log::error('Upstox instrument import failed.', [
                'admin_id' => $request->user()?->id,
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The market instrument file could not be processed.',
            ], 422);
        }
    }

    /**
     * Receive a small part of a large Upstox master, then assemble and sync it.
     */
    public function importUpstoxChunk(Request $request, UpstoxInstrumentSyncService $syncService): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[A-Za-z0-9-]{20,64}$/'],
            'chunk_index' => ['required', 'integer', 'min:0', 'max:399'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:400'],
            'original_name' => ['required', 'string', 'max:255', 'regex:/\.json$/i'],
            'chunk' => ['required', 'file', 'max:1024'],
        ]);

        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        if ($chunkIndex >= $totalChunks) {
            return response()->json(['success' => false, 'message' => 'Invalid upload chunk sequence.'], 422);
        }

        $directory = storage_path('app/upstox-imports/'.$request->user()->id.'/'.$validated['upload_id']);
        File::ensureDirectoryExists($directory);
        $request->file('chunk')->move($directory, sprintf('%04d.part', $chunkIndex));

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'success' => true,
                'complete' => false,
                'uploaded_chunks' => $chunkIndex + 1,
                'total_chunks' => $totalChunks,
            ]);
        }

        for ($index = 0; $index < $totalChunks; $index++) {
            if (!is_file($directory.'/'.sprintf('%04d.part', $index))) {
                File::deleteDirectory($directory);
                return response()->json([
                    'success' => false,
                    'message' => 'An upload chunk is missing. Please restart the upload.',
                ], 409);
            }
        }

        $assembledPath = $directory.'/complete.json';

        try {
            $output = fopen($assembledPath, 'wb');
            if ($output === false) {
                throw new \RuntimeException('Unable to create the temporary instrument file.');
            }

            try {
                for ($index = 0; $index < $totalChunks; $index++) {
                    $part = fopen($directory.'/'.sprintf('%04d.part', $index), 'rb');
                    if ($part === false) {
                        throw new \RuntimeException('Unable to read an uploaded chunk.');
                    }
                    try {
                        stream_copy_to_stream($part, $output);
                    } finally {
                        fclose($part);
                    }
                }
            } finally {
                fclose($output);
            }

            set_time_limit(300);
            $stats = $syncService->sync($assembledPath);

            Log::info('Chunked Upstox instrument master imported by admin.', [
                'admin_id' => $request->user()->id,
                'original_name' => $validated['original_name'],
                'stats' => $stats,
            ]);

            return response()->json([
                'success' => true,
                'complete' => true,
                'message' => 'Market instruments synced successfully.',
                'data' => $stats,
            ]);
        } catch (\Throwable $exception) {
            Log::error('Chunked Upstox instrument import failed.', [
                'admin_id' => $request->user()->id,
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The uploaded JSON could not be processed. Check the application log for details.',
            ], 422);
        } finally {
            File::deleteDirectory($directory);
        }
    }

    /**
     * Display price records.
     */
    public function prices()
    {
        return view('equities.prices');
    }

    /**
     * Data provider for prices table.
     */
    public function pricesData(Request $request)
    {
        $query = EquityPrice::with('equity:id,company_name,nse_symbol,bse_symbol,market_cap');

        // Handle Search (Global)
        if ($request->has('search') && !empty($request->search['value'])) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('isin', 'like', "%{$search}%")
                    ->orWhere('traded_date', 'like', "%{$search}%")
                    ->orWhereHas('equity', function ($eq) use ($search) {
                        $eq->where('company_name', 'like', "%{$search}%")
                            ->orWhere('nse_symbol', 'like', "%{$search}%")
                            ->orWhere('bse_symbol', 'like', "%{$search}%");
                    });
            });
        }

        // Date filters — default to today when neither is provided to avoid full-table scans.
        if ($request->filled('date_from')) {
            $query->where('traded_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('traded_date', '<=', $request->date_to);
        }
        if (!$request->filled('date_from') && !$request->filled('date_to')) {
            $query->whereBetween('traded_date', [now()->subDay()->toDateString(), now()->toDateString()]);
        }
        if ($request->filled('isin')) {
            $value = $request->isin;
            $query->where(function ($q) use ($value) {
                $q->where('isin', 'like', "%{$value}%")
                    ->orWhereHas('equity', function ($eq) use ($value) {
                        $eq->where('company_name', 'like', "%{$value}%")
                            ->orWhere('nse_symbol', 'like', "%{$value}%")
                            ->orWhere('bse_symbol', 'like', "%{$value}%");
                    });
            });
        }

        $total = EquityPrice::count();
        $filtered = (clone $query)->count();

        // Handle Dynamic Sorting from DataTables
        $columns = [
            0 => 'traded_date',
            1 => 'name',
            2 => 'isin',
            3 => 'nse_open',
            4 => 'nse_close',
            5 => 'nse_volume',
            6 => 'bse_open',
            7 => 'bse_close',
            8 => 'bse_volume',
            9 => 'spread'
        ];

        if ($request->has('order')) {
            $colIdx = $request->order[0]['column'];
            $colDir = $request->order[0]['dir'];
            $colName = $columns[$colIdx] ?? 'traded_date';

            if ($colName === 'name') {
                $query->join('equities', 'equity_prices.equity_id', '=', 'equities.id')
                    ->orderBy('equities.company_name', $colDir)
                    ->select('equity_prices.*');
            } else {
                $query->orderBy($colName, $colDir);
            }
        } else {
            $query->orderBy('traded_date', 'desc');
        }

        $limit = $request->length ?? 100;
        $start = $request->start ?? 0;
        $data = $query->skip($start)->take($limit)->get();

        return response()->json([
            'draw' => $request->draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data,
        ]);
    }

    /**
     * Display a specific price record (AJAX).
     */
    public function priceDetail(EquityPrice $price)
    {
        $price->load('equity:id,company_name,isin,nse_symbol,bse_symbol,industry,market_cap,market_cap_category,listing_date,face_value,is_active');
        return response()->json($price);
    }

    /**
     * Show the form for editing the specified equity.
     */
    public function edit(Equity $equity)
    {
        return view('equities.edit', compact('equity'));
    }

    /**
     * Update the specified equity in storage.
     */
    public function update(Request $request, Equity $equity)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:255',
            'security_type' => 'nullable|string|max:100',
            'company_profile' => 'nullable|string',
            'nse_symbol' => 'nullable|string|max:50',
            'bse_symbol' => 'nullable|string|max:50',
            'series' => 'nullable|string|max:20',
            'status' => 'nullable|string|max:50',
            'sector' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'basic_industry' => 'nullable|string|max:255',
            'index_membership' => 'nullable|string|max:2000',
            'company_website' => 'nullable|url|max:255',
            'logo_url' => 'nullable|url|max:500',
            'cin' => 'nullable|string|max:50',
            'market_cap' => 'nullable|string|max:100',
            'market_cap_category' => 'nullable|string|max:100',
            'face_value' => 'nullable|numeric',
            'listing_date' => 'nullable|date',
            'market_lot' => 'nullable|integer|min:0',
            'qty_multiplier' => 'nullable|numeric|min:0',
            'nse_tick_size' => 'nullable|numeric|min:0',
            'bse_tick_size' => 'nullable|numeric|min:0',
            'nse_freeze_quantity' => 'nullable|numeric|min:0',
            'bse_freeze_quantity' => 'nullable|numeric|min:0',
            'mtf_enabled' => 'nullable|boolean',
            'mtf_bracket' => 'nullable|numeric|min:0',
            'cas_eligible' => 'nullable|boolean',
            'intraday_margin' => 'nullable|numeric|min:0',
            'intraday_leverage' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        if (array_key_exists('index_membership', $validated)) {
            $indices = array_values(array_filter(array_map(
                'trim',
                explode(',', (string) $validated['index_membership'])
            ), fn (string $value) => $value !== ''));
            $validated['index_membership'] = $indices !== [] ? $indices : null;
        }

        $equity->update($validated);

        return redirect()->route('equities.index')->with('success', 'Equity updated successfully.');
    }

    /**
     * Display the specified equity and its price history.
     */
    public function show(Request $request, Equity $equity)
    {
        if ($request->ajax()) {
            $query = $equity->prices();

            $total = $query->count();
            $limit = $request->length ?? 100;
            $start = $request->start ?? 0;

            $data = $query->orderBy('traded_date', 'desc')->skip($start)->take($limit)->get();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $data,
            ]);
        }

        $prices = $equity->prices()->orderBy('traded_date', 'desc')->paginate(100);
        return view('equities.show', compact('equity', 'prices'));
    }

    /**
     * Sync data for a specific date.
     */
    public function sync(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'exchange' => 'nullable|string|in:NSE,BSE',
        ]);

        $date = $request->date;
        $exchange = $request->exchange;

        set_time_limit(300); // Increase timeout to 5 minutes

        try {
            // Trigger the console command
            $exitCode = Artisan::call('equities:sync', [
                'date' => $date,
                'exchange' => $exchange
            ]);

            if ($exitCode === 0) {
                // Return the actual success message from command output (e.g. Sync completed successfully for 2024-04-10)
                $output = Artisan::output();
                $lines = array_filter(explode("\n", trim($output)));
                $msg = end($lines) ?: "Equity data synced successfully.";

                return response()->json([
                    'success' => true,
                    'message' => $msg
                ]);
            } else {
                $output = Artisan::output();
                return response()->json([
                    'success' => false,
                    'message' => "Sync failed with exit code {$exitCode}.",
                    'debug' => $output
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error("Equity Sync Error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => "An error occurred: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export all equities to CSV.
     */
    public function export()
    {
        $fileName = 'equities_export_' . date('Y-m-d') . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['isin', 'company_name', 'nse_symbol', 'bse_symbol', 'industry', 'market_cap', 'market_cap_category', 'face_value', 'listing_date', 'is_active'];

        $callback = function () use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            Equity::chunk(1000, function ($equities) use ($file) {
                foreach ($equities as $equity) {
                    fputcsv($file, [
                        $equity->isin,
                        $equity->company_name,
                        $equity->nse_symbol,
                        $equity->bse_symbol,
                        $equity->industry,
                        $equity->market_cap,
                        $equity->market_cap_category,
                        $equity->face_value,
                        $equity->listing_date ? $equity->listing_date->format('Y-m-d') : '',
                        $equity->is_active ? '1' : '0',
                    ]);
                }
            });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import equities from CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        try {
            $file = $request->file('file');
            $handle = fopen($file->getRealPath(), 'r');
            $header = fgetcsv($handle);

            if (!$header) {
                return response()->json(['success' => false, 'message' => 'Empty CSV file.'], 400);
            }

            // Normalize header
            $header = array_map('strtolower', array_map('trim', $header));
            $headerCount = count($header);

            $now = now();
            $records = [];
            $count = 0;

            while (($row = fgetcsv($handle)) !== FALSE) {
                if (count($row) < 2) continue; // Skip empty rows

                // Balance row and header count if they mismatch
                $rowCount = count($row);
                if ($rowCount > $headerCount) {
                    $row = array_slice($row, 0, $headerCount);
                } elseif ($rowCount < $headerCount) {
                    $row = array_pad($row, $headerCount, null);
                }

                $data = array_combine($header, $row);
                $isin = trim($data['isin'] ?? '');

                if (empty($isin)) continue;

                $records[] = [
                    'isin' => $isin,
                    'company_name' => trim($data['company_name'] ?? $data['name'] ?? ''),
                    'nse_symbol' => trim($data['nse_symbol'] ?? $data['symbol'] ?? ''),
                    'bse_symbol' => trim($data['bse_symbol'] ?? ''),
                    'industry' => trim($data['industry'] ?? ''),
                    'market_cap' => trim($data['market_cap'] ?? ''),
                    'market_cap_category' => trim($data['market_cap_category'] ?? ''),
                    'face_value' => !empty($data['face_value']) ? (float)$data['face_value'] : null,
                    'listing_date' => (function () use ($data) {
                        if (empty($data['listing_date'])) return null;
                        try {
                            return \Carbon\Carbon::parse($data['listing_date'])->format('Y-m-d');
                        } catch (\Exception $e) {
                            return null;
                        }
                    })(),
                    'is_active' => (isset($data['is_active']) && ($data['is_active'] === '0' || strtolower($data['is_active']) === 'false' || strtolower($data['is_active']) === 'no')) ? false : true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($records) >= 200) {
                    Equity::upsert($records, ['isin'], ['company_name', 'nse_symbol', 'bse_symbol', 'industry', 'market_cap', 'market_cap_category', 'face_value', 'listing_date', 'is_active', 'updated_at']);
                    $count += count($records);
                    $records = [];
                }
            }

            if (count($records) > 0) {
                Equity::upsert($records, ['isin'], ['company_name', 'nse_symbol', 'bse_symbol', 'industry', 'market_cap', 'market_cap_category', 'face_value', 'listing_date', 'is_active', 'updated_at']);
                $count += count($records);
            }

            fclose($handle);

            return response()->json([
                'success' => true,
                'message' => "Successfully imported/updated {$count} equity records."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
