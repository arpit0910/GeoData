@if($article->image_url && (str_starts_with($article->image_url, 'https://') || (str_starts_with($article->image_url, '/') && !str_starts_with($article->image_url, '//'))))
    <img src="{{ $article->image_url }}" alt="{{ $article->image_alt ?? '' }}" loading="lazy" width="840" height="472" class="news-photo" referrerpolicy="no-referrer" onerror="this.hidden=true">
@endif
