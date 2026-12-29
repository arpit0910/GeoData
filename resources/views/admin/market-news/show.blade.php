@extends('layouts.app')

@section('header', 'Review Market News')

@section('content')
@php
    $statusClasses = match($marketNews->thumbnailHoldReason() ? 'failed' : $marketNews->editorial_status) {
        'published' => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-300',
        'ready' => 'bg-purple-100 text-purple-700 dark:bg-purple-500/10 dark:text-purple-300',
        'failed' => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-300',
        'processing' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-300',
        default => 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
    };
@endphp
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <a href="{{ route('admin.market-news.index') }}" class="text-sm font-bold text-amber-600 hover:text-amber-700"><i class="fas fa-arrow-left mr-2"></i>Back to Market News</a>
            <div class="mt-3 flex flex-wrap items-center gap-3"><h1 class="text-3xl font-black text-gray-900 dark:text-white">Review News #{{ $marketNews->id }}</h1><span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses }}">{{ $marketNews->thumbnailHoldReason() ?? ($marketNews->editorial_status === 'ready' ? 'Ready for approval' : ucfirst($marketNews->editorial_status)) }}</span></div>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $marketNews->symbol ?: 'No symbol' }} · {{ $marketNews->isin ?: 'No ISIN' }} · {{ $marketNews->published_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?: 'No story date' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.market-news.regenerate', $marketNews) }}" onsubmit="return confirm('Refresh the source and regenerate this story?');">@csrf<button class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-black text-white hover:bg-blue-700"><i class="fas fa-rotate mr-2"></i>{{ $marketNews->rewritten_at ? 'Regenerate' : 'Generate' }}</button></form>
            <form method="POST" action="{{ route('admin.market-news.generate-thumbnail', $marketNews) }}" onsubmit="return confirm('{{ $marketNews->thumbnail_is_custom ? 'Replace the uploaded thumbnail with a newly generated AI thumbnail?' : 'Generate an AI thumbnail for this story?' }}');">@csrf<button @disabled($marketNews->thumbnail_generation_status === 'processing') class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-black text-gray-950 hover:bg-amber-400 disabled:cursor-wait disabled:opacity-60"><i class="fas fa-wand-magic-sparkles mr-2"></i>{{ $marketNews->thumbnail_generation_status === 'processing' ? 'Generating thumbnail…' : ($marketNews->thumbnail_is_ai_generated ? 'Regenerate AI thumbnail' : 'Generate AI thumbnail') }}</button></form>
            @if(! $marketNews->thumbnailHoldReason() && $marketNews->editorial_status === 'ready')<form method="POST" action="{{ route('admin.market-news.approve', $marketNews) }}">@csrf<button class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-black text-white hover:bg-green-700"><i class="fas fa-check mr-2"></i>Approve & Publish</button></form>@endif
            @if(Route::has('admin.market-news.publish-source') && !$marketNews->thumbnailHoldReason() && !$marketNews->is_published && $marketNews->original_title && $marketNews->original_summary)<form method="POST" action="{{ route('admin.market-news.publish-source', $marketNews) }}" onsubmit="return confirm('Publish the original title and summary without AI generation?');">@csrf<button class="rounded-xl border border-amber-500 px-4 py-2.5 text-sm font-black text-amber-700 hover:bg-amber-50 dark:text-amber-300 dark:hover:bg-amber-500/10"><i class="fas fa-upload mr-2"></i>Publish Source Directly</button></form>@endif
            @if($marketNews->is_published)<form method="POST" action="{{ route('admin.market-news.unpublish', $marketNews) }}" onsubmit="return confirm('Remove this story from the public website?');">@csrf<button class="rounded-xl bg-gray-700 px-4 py-2.5 text-sm font-black text-white hover:bg-gray-800"><i class="fas fa-eye-slash mr-2"></i>Unpublish</button></form>@endif
        </div>
    </div>

    @if(session('success') || session('error'))
        <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ session('error') ? 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300' : 'border-green-200 bg-green-50 text-green-700 dark:border-green-500/20 dark:bg-green-500/10 dark:text-green-300' }}">{{ session('error') ?: session('success') }}</div>
    @endif
    @if($marketNews->rewrite_error)<div class="rounded-xl border {{ $marketNews->rewrite_retry_at?->isFuture() ? 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300' : 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-300' }} p-4 text-sm"><div class="font-black">{{ $marketNews->rewrite_retry_at?->isFuture() ? 'Generation deferred' : 'Regeneration error' }}</div><div class="mt-1 whitespace-pre-wrap">{{ $marketNews->rewrite_error }}</div>@if($marketNews->rewrite_retry_at?->isFuture())<div class="mt-2 font-bold">Automatic retry after {{ $marketNews->rewrite_retry_at->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') }}</div>@endif</div>@endif

    <section class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-white/10 dark:bg-richdark-surface" aria-labelledby="news-thumbnail-heading">
        <h2 id="news-thumbnail-heading" class="text-lg font-bold text-gray-900 dark:text-white">Thumbnail</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Generate an editorial image with AI, or upload your own. AI thumbnails run through the existing provider-branding screen, and uploads remain in place when the news feed updates.</p>
        @if($marketNews->thumbnail_generation_status === 'pending')<p class="mt-3 text-sm font-semibold text-amber-700 dark:text-amber-300">AI thumbnail generation is queued for the next background run.</p>@elseif($marketNews->thumbnail_generation_status === 'failed')<p class="mt-3 text-sm font-semibold text-red-700 dark:text-red-300">The last AI thumbnail attempt failed. Use the button above to try again.</p>@elseif($marketNews->thumbnail_is_ai_generated)<p class="mt-3 text-sm font-semibold text-green-700 dark:text-green-300">This story is using an AI-generated thumbnail.</p>@endif
        <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-start">
            <div class="w-full shrink-0 sm:w-56">
                @if($marketNews->thumbnail)
                    <img src="{{ $marketNews->thumbnail }}" alt="Current thumbnail for {{ $marketNews->title }}" class="aspect-video w-full rounded-lg object-cover">
                @else
                    <div class="flex aspect-video items-center justify-center rounded-lg border border-dashed border-gray-300 text-sm text-gray-600 dark:border-gray-600 dark:text-gray-400">No thumbnail saved</div>
                @endif
                <div id="news-thumbnail-preview" class="mt-3"></div>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.market-news.thumbnail', $marketNews) }}" class="min-w-0 flex-1 space-y-3">
                @csrf
                <label for="news-thumbnail" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $marketNews->thumbnail ? 'Replace thumbnail' : 'Upload thumbnail' }}</label>
                <input id="news-thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp,image/gif" required aria-describedby="news-thumbnail-help @error('thumbnail') news-thumbnail-error @enderror" class="block w-full rounded-lg border border-gray-300 p-2 text-sm text-gray-700 dark:border-gray-600 dark:text-gray-300 file:mr-3 file:rounded file:border-0 file:bg-amber-600 file:px-3 file:py-2 file:font-semibold file:text-white">
                <p id="news-thumbnail-help" class="text-xs leading-5 text-gray-600 dark:text-gray-400">JPG, PNG, WebP, or GIF. Maximum 5 MB and 6,000 pixels per side.</p>
                @error('thumbnail')<p id="news-thumbnail-error" role="alert" class="text-sm font-semibold text-red-700 dark:text-red-300">{{ $message }}</p>@enderror
                <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">Save thumbnail</button>
            </form>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/5 dark:bg-richdark-surface">
            <div class="flex items-center justify-between gap-3"><h2 class="text-lg font-black text-gray-900 dark:text-white">Original source</h2></div>
            <div class="mt-5 text-xs font-black uppercase tracking-wider text-gray-400">Title</div>
            <h3 class="mt-2 text-xl font-black leading-8 text-gray-900 dark:text-white">{{ $marketNews->original_title ?: 'No source title' }}</h3>
            <div class="mt-6 text-xs font-black uppercase tracking-wider text-gray-400">Summary supplied by source feed</div>
            <div class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-700 dark:text-gray-300">{{ $marketNews->original_summary ?: 'No source summary was supplied.' }}</div>
            <div class="mt-6 text-xs font-black uppercase tracking-wider text-gray-400">Extracted source article</div>
            <div class="mt-2 max-h-[32rem] overflow-y-auto whitespace-pre-line rounded-xl bg-gray-50 p-4 text-sm leading-7 text-gray-700 dark:bg-black/20 dark:text-gray-300">{{ $marketNews->original_content ?: 'The full source article has not been fetched yet. Generate the story to fetch and validate it.' }}</div>
            <div class="mt-3 text-xs text-gray-400">Source fetched: {{ $marketNews->source_fetched_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?: 'Not yet' }}</div>
        </section>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-white/5 dark:bg-richdark-surface">
            <h2 class="text-lg font-black text-gray-900 dark:text-white">Regenerated draft</h2>
            <div class="mt-5 text-xs font-black uppercase tracking-wider text-gray-400">Title</div>
            <h3 class="mt-2 text-xl font-black leading-8 text-gray-900 dark:text-white">{{ $marketNews->rewritten_at ? $marketNews->title : 'Not regenerated yet' }}</h3>
            <div class="mt-6 text-xs font-black uppercase tracking-wider text-gray-400">Article</div>
            <div class="mt-2 max-h-[42rem] overflow-y-auto whitespace-pre-line rounded-xl bg-gray-50 p-4 text-sm leading-7 text-gray-700 dark:bg-black/20 dark:text-gray-300">{{ $marketNews->rewritten_at ? $marketNews->summary : 'Generate this story to create a verified draft.' }}</div>
            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs font-black uppercase tracking-wider text-gray-400">Model</dt><dd class="mt-1 font-semibold text-gray-700 dark:text-gray-200">{{ $marketNews->rewrite_model ?: '—' }}</dd></div>
                <div><dt class="text-xs font-black uppercase tracking-wider text-gray-400">Version</dt><dd class="mt-1 font-semibold text-gray-700 dark:text-gray-200">{{ $marketNews->rewrite_version ?: '—' }}</dd></div>
                <div><dt class="text-xs font-black uppercase tracking-wider text-gray-400">Regenerated</dt><dd class="mt-1 font-semibold text-gray-700 dark:text-gray-200">{{ $marketNews->rewritten_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?: '—' }}</dd></div>
                <div><dt class="text-xs font-black uppercase tracking-wider text-gray-400">Approved</dt><dd class="mt-1 font-semibold text-gray-700 dark:text-gray-200">{{ $marketNews->reviewed_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') ?: '—' }}</dd></div>
            </dl>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const input = document.getElementById('news-thumbnail');
        const preview = document.getElementById('news-thumbnail-preview');
        let previewUrl;
        input.addEventListener('change', () => {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            preview.replaceChildren();
            const file = input.files[0];
            if (!file || !['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
                return;
            }
            previewUrl = URL.createObjectURL(file);
            const image = document.createElement('img');
            image.src = previewUrl;
            image.alt = 'Selected thumbnail preview';
            image.className = 'aspect-video w-full rounded-lg object-cover';
            preview.append(image);
        });
    })();
</script>
@endpush
