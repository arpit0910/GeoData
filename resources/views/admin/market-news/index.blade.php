@extends('layouts.app')

@section('header', 'Market News')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-black text-gray-900 dark:text-white">Market News</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Compare source and regenerated copy, regenerate drafts, and control publication.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-admin-sync-button title="market:sync-upstox-news" label="Fetch News" />
            <x-admin-sync-button title="market:rewrite-news" label="Process Pending" class="bg-blue-600 hover:bg-blue-700 text-white" icon="fa-wand-magic-sparkles" />
            <a href="{{ route('market.news') }}" target="_blank" rel="noopener" class="rounded-xl bg-gray-900 px-5 py-3 text-center text-sm font-black text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900">
                <i class="fas fa-arrow-up-right-from-square mr-2"></i>View Public News
            </a>
        </div>
    </div>

    @if(session('success') || session('error'))
        <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ session('error') ? 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300' : 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/20 dark:bg-green-500/10 dark:text-green-300' }}">
            {{ session('error') ?: session('success') }}
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        @foreach(['Total' => $summary['total'], 'Published' => $summary['published'], 'Ready' => $summary['ready'], 'Pending' => $summary['pending'], 'Processing' => $summary['processing'], 'Failed' => $summary['failed']] as $label => $value)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/5 dark:bg-richdark-surface">
                <div class="text-xs font-black uppercase tracking-widest text-gray-400">{{ $label }}</div>
                <div class="mt-2 text-2xl font-black text-gray-900 dark:text-white">{{ number_format($value) }}</div>
            </div>
        @endforeach
    </div>

    <form method="GET" class="grid gap-3 rounded-2xl border border-gray-200 bg-white p-4 md:grid-cols-3 dark:border-white/5 dark:bg-richdark-surface">
        <input name="search" value="{{ request('search') }}" placeholder="Headline, symbol or ISIN" class="rounded-xl border-gray-200 bg-transparent text-sm dark:border-white/10 dark:text-white">
        <select name="status" class="rounded-xl border-gray-200 bg-transparent text-sm dark:border-white/10 dark:text-white">
            <option value="">All statuses</option>
            @foreach(['published' => 'Published', 'ready' => 'Ready for approval', 'pending' => 'Pending', 'processing' => 'Processing', 'failed' => 'Failed'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white dark:bg-white dark:text-gray-900">Filter</button>
    </form>

    <form id="bulk-news-form" method="POST">
        @csrf
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-purple-200 bg-purple-50 p-4 dark:border-purple-500/20 dark:bg-purple-500/10">
            <div>
                <p class="text-sm font-semibold text-purple-800 dark:text-purple-200">Select up to 25 stories on this page, then generate them with NVIDIA AI or approve verified drafts.</p>
                <p id="selected-news-count" class="mt-1 text-xs font-bold text-purple-600 dark:text-purple-300">0 stories selected</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button id="bulk-generate-button" type="button" disabled class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-black text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"><i class="fas fa-wand-magic-sparkles mr-2"></i>Generate Selected</button>
                <button id="bulk-approve-button" disabled formaction="{{ route('admin.market-news.bulk-approve') }}" onclick="return confirm('Approve and publish all selected ready drafts? Ineligible stories will be skipped.');" class="rounded-xl bg-purple-700 px-4 py-2 text-sm font-black text-white hover:bg-purple-800 disabled:cursor-not-allowed disabled:opacity-50"><i class="fas fa-check-double mr-2"></i>Approve Selected</button>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white dark:border-white/5 dark:bg-richdark-surface">
        <table class="w-full min-w-[1200px] text-left text-sm">
            <thead class="border-b border-gray-100 text-xs uppercase tracking-wider text-gray-400 dark:border-white/5">
                <tr><th class="p-4"><input id="select-all-news" type="checkbox" aria-label="Select all news on this page"></th><th class="p-4">Source title</th><th class="p-4">Regenerated title</th><th class="p-4">Instrument</th><th class="p-4">Status</th><th class="p-4">Story date</th><th class="p-4 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-white/5">
                @forelse($news as $story)
                    @php
                        $statusClasses = match($story->thumbnailHoldReason() ? 'failed' : $story->editorial_status) {
                            'published' => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300',
                            'ready' => 'bg-purple-100 text-purple-700 dark:bg-purple-500/10 dark:text-purple-300',
                            'failed' => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300',
                            'processing' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300',
                            default => 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                        };
                    @endphp
                    <tr class="align-top">
                        <td class="p-4"><input class="news-checkbox h-4 w-4 rounded border-gray-300 text-purple-600 focus:ring-purple-500" type="checkbox" name="news_ids[]" value="{{ $story->id }}" data-regenerate-url="{{ route('admin.market-news.regenerate', $story) }}" form="bulk-news-form" aria-label="Select news {{ $story->id }}" @disabled($story->editorial_status === 'processing')></td>
                        <td class="p-4"><div class="max-w-sm font-bold text-gray-900 dark:text-white">{{ $story->original_title ?: '—' }}</div>@if($story->original_summary)<details class="mt-2 max-w-sm text-xs text-gray-500"><summary class="cursor-pointer font-semibold">Source summary</summary><p class="mt-2 whitespace-pre-line leading-5">{{ $story->original_summary }}</p></details>@endif</td>
                        <td class="p-4"><div class="max-w-sm font-bold text-gray-900 dark:text-white">{{ $story->rewritten_at ? $story->title : 'Not regenerated yet' }}</div>@if($story->rewritten_at && $story->summary)<details class="mt-2 max-w-sm text-xs text-gray-500"><summary class="cursor-pointer font-semibold">Regenerated article</summary><p class="mt-2 whitespace-pre-line leading-5">{{ $story->summary }}</p></details>@endif @if($story->rewrite_model)<div class="mt-2 text-[11px] text-gray-400">{{ $story->rewrite_model }} · v{{ $story->rewrite_version }}</div>@endif @if($story->rewrite_error)<div class="mt-2 max-w-sm rounded-lg bg-red-50 p-2 text-xs text-red-700 dark:bg-red-500/10 dark:text-red-300">{{ $story->rewrite_error }}</div>@endif</td>
                        <td class="p-4"><div class="font-bold text-gray-700 dark:text-gray-200">{{ $story->symbol ?: '—' }}</div><div class="text-xs text-gray-400">{{ $story->isin ?: '—' }}</div></td>
                        <td class="p-4"><span class="whitespace-nowrap rounded-full px-2 py-1 text-xs font-bold {{ $statusClasses }}">{{ $story->thumbnailHoldReason() ?? ($story->editorial_status === 'ready' ? 'Ready for approval' : ucfirst($story->editorial_status)) }}</span>@if($story->thumbnail_generation_status === 'pending')<div class="mt-2 text-[11px] font-semibold text-amber-600 dark:text-amber-300">AI thumbnail queued</div>@elseif($story->thumbnail_generation_status === 'processing')<div class="mt-2 text-[11px] font-semibold text-blue-600 dark:text-blue-300">Generating AI thumbnail</div>@elseif($story->thumbnail_generation_status === 'failed')<div class="mt-2 text-[11px] font-semibold text-red-600 dark:text-red-300">AI thumbnail failed</div>@elseif($story->thumbnail_is_ai_generated)<div class="mt-2 text-[11px] font-semibold text-green-600 dark:text-green-300">AI thumbnail ready</div>@endif @if($story->rewrite_retry_at?->isFuture())<div class="mt-2 text-[11px] font-semibold text-amber-600">Automatic retry after {{ $story->rewrite_retry_at->timezone('Asia/Kolkata')->format('d M, h:i:s A') }}</div>@endif @if($story->reviewed_at)<div class="mt-2 text-[11px] text-gray-400">Approved {{ $story->reviewed_at->timezone('Asia/Kolkata')->format('d M, h:i A') }}</div>@endif</td>
                        <td class="p-4 text-gray-600 dark:text-gray-300">{{ $story->published_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?: '—' }}</td>
                        <td class="p-4"><div class="flex min-w-[150px] flex-col items-stretch gap-2">
                            <a href="{{ route('admin.market-news.show', $story) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-center text-xs font-bold text-gray-700 hover:bg-gray-50 dark:border-white/10 dark:text-gray-200 dark:hover:bg-white/5"><i class="fas fa-eye mr-1"></i>View Details</a>
                            <form method="POST" action="{{ route('admin.market-news.generate-thumbnail', $story) }}" onsubmit="return confirm('{{ $story->thumbnail_is_custom ? 'Replace the uploaded thumbnail with a newly generated AI thumbnail?' : 'Generate an AI thumbnail for this story?' }}');">@csrf<button @disabled($story->thumbnail_generation_status === 'processing') class="w-full rounded-lg bg-amber-500 px-3 py-2 text-xs font-bold text-gray-950 hover:bg-amber-400 disabled:cursor-wait disabled:opacity-60"><i class="fas fa-wand-magic-sparkles mr-1"></i>{{ $story->thumbnail_generation_status === 'processing' ? 'Generating…' : ($story->thumbnail_is_ai_generated ? 'Regenerate thumbnail' : 'Generate thumbnail') }}</button></form>
                            <form method="POST" action="{{ route('admin.market-news.regenerate', $story) }}" onsubmit="return confirm('Regenerate this story with NVIDIA AI?');">@csrf<button class="w-full rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold text-white hover:bg-blue-700"><i class="fas fa-rotate mr-1"></i>{{ $story->rewritten_at ? 'Regenerate' : 'Generate' }}</button></form>
                            @if(! $story->thumbnailHoldReason() && $story->editorial_status === 'ready')<form method="POST" action="{{ route('admin.market-news.approve', $story) }}">@csrf<button class="w-full rounded-lg bg-green-600 px-3 py-2 text-xs font-bold text-white hover:bg-green-700"><i class="fas fa-check mr-1"></i>Approve & Publish</button></form>@endif
                            @if(Route::has('admin.market-news.publish-source') && !$story->thumbnailHoldReason() && !$story->is_published && $story->original_title && $story->original_summary)<form method="POST" action="{{ route('admin.market-news.publish-source', $story) }}" onsubmit="return confirm('Publish the original title and summary without AI generation?');">@csrf<button class="w-full rounded-lg border border-amber-500 px-3 py-2 text-xs font-bold text-amber-700 hover:bg-amber-50 dark:text-amber-300 dark:hover:bg-amber-500/10"><i class="fas fa-upload mr-1"></i>Publish Source Directly</button></form>@endif
                            @if($story->is_published)<form method="POST" action="{{ route('admin.market-news.unpublish', $story) }}" onsubmit="return confirm('Remove this story from the public website?');">@csrf<button class="w-full rounded-lg bg-gray-700 px-3 py-2 text-xs font-bold text-white hover:bg-gray-800"><i class="fas fa-eye-slash mr-1"></i>Unpublish</button></form>@endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-gray-400">No market news records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $news->links() }}
</div>

<div id="news-generation-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-950/70 p-4" role="dialog" aria-modal="true" aria-labelledby="news-generation-title">
    <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl dark:bg-richdark-surface">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 animate-pulse place-items-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-500/10 dark:text-blue-300"><i class="fas fa-wand-magic-sparkles"></i></span>
            <div>
                <h2 id="news-generation-title" class="text-xl font-black text-gray-900 dark:text-white">Generating news content</h2>
                <p id="news-generation-status" class="mt-1 text-sm text-gray-500 dark:text-gray-400">Preparing selected stories...</p>
            </div>
        </div>
        <div class="mt-6 h-3 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
            <div id="news-generation-bar" class="h-full rounded-full bg-blue-600 transition-all duration-300" style="width: 0%" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
        </div>
        <div class="mt-2 flex justify-between text-xs font-bold text-gray-500 dark:text-gray-400">
            <span id="news-generation-count">0 of 0 processed</span>
            <span id="news-generation-percent">0%</span>
        </div>
        <div id="news-generation-result" class="mt-5 hidden rounded-xl p-3 text-sm font-semibold"></div>
        <button id="news-generation-close" type="button" class="mt-5 hidden w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-black text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900">Refresh results</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('select-all-news');
    const boxes = Array.from(document.querySelectorAll('.news-checkbox:not(:disabled)'));
    const counter = document.getElementById('selected-news-count');
    const generateButton = document.getElementById('bulk-generate-button');
    const approveButton = document.getElementById('bulk-approve-button');
    const modal = document.getElementById('news-generation-modal');
    const modalStatus = document.getElementById('news-generation-status');
    const progressBar = document.getElementById('news-generation-bar');
    const progressCount = document.getElementById('news-generation-count');
    const progressPercent = document.getElementById('news-generation-percent');
    const result = document.getElementById('news-generation-result');
    const closeButton = document.getElementById('news-generation-close');

    const refreshSelection = () => {
        const selected = boxes.filter((box) => box.checked).length;
        counter.textContent = `${selected} ${selected === 1 ? 'story' : 'stories'} selected`;
        generateButton.disabled = selected === 0;
        approveButton.disabled = selected === 0;
        selectAll.checked = boxes.length > 0 && selected === boxes.length;
        selectAll.indeterminate = selected > 0 && selected < boxes.length;
    };

    selectAll.addEventListener('change', () => {
        boxes.forEach((box) => box.checked = selectAll.checked);
        refreshSelection();
    });
    boxes.forEach((box) => box.addEventListener('change', refreshSelection));
    generateButton.addEventListener('click', async () => {
        const selected = boxes.filter((box) => box.checked);
        if (selected.length === 0 || !confirm('Generate or regenerate all selected stories with NVIDIA AI? This can take several minutes.')) {
            return;
        }

        generateButton.disabled = true;
        approveButton.disabled = true;
        selectAll.disabled = true;
        boxes.forEach((box) => box.disabled = true);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        modalStatus.textContent = `Generating story 1 of ${selected.length}...`;
        progressCount.textContent = `0 of ${selected.length} processed`;
        progressPercent.textContent = '0%';
        progressBar.style.width = '0%';
        progressBar.setAttribute('aria-valuenow', '0');
        result.classList.add('hidden');
        closeButton.classList.add('hidden');
        const token = document.querySelector('#bulk-news-form input[name="_token"]').value;
        let generated = 0;
        let attempted = 0;
        const failures = [];

        for (const [index, box] of selected.entries()) {
            modalStatus.textContent = `Generating story ${index + 1} of ${selected.length}...`;
            let stopAfterCurrent = false;

            try {
                const response = await fetch(box.dataset.regenerateUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': token,
                    },
                    body: new URLSearchParams({_token: token}),
                });
                const payload = await response.json();
                if (!response.ok) {
                    failures.push(payload.message || `Story #${box.value} failed.`);
                    stopAfterCurrent = response.status === 429;
                } else {
                    generated++;
                }
            } catch (error) {
                failures.push(`Story #${box.value}: ${error.message}`);
            }

            attempted++;
            const percent = Math.round((attempted / selected.length) * 100);
            progressCount.textContent = `${attempted} of ${selected.length} processed`;
            progressPercent.textContent = `${percent}%`;
            progressBar.style.width = `${percent}%`;
            progressBar.setAttribute('aria-valuenow', String(percent));
            if (stopAfterCurrent) {
                break;
            }
        }

        modalStatus.textContent = attempted === selected.length ? 'Generation finished.' : 'Generation stopped early.';
        result.textContent = `${generated} ${generated === 1 ? 'story was' : 'stories were'} generated.`
            + (failures.length ? ` ${failures.length} failed or were deferred. ${failures.slice(0, 3).join(' ')}` : '');
        result.className = `mt-5 rounded-xl p-3 text-sm font-semibold ${failures.length
            ? 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300'
            : 'bg-green-50 text-green-700 dark:bg-green-500/10 dark:text-green-300'}`;
        closeButton.classList.remove('hidden');
        closeButton.focus();
    });
    closeButton.addEventListener('click', () => window.location.reload());
    refreshSelection();
});
</script>
@endpush
