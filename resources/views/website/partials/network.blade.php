<div class="sg-network">
    <img src="{{ asset('assets/img/network.webp') }}" width="1600" height="1440" fetchpriority="high" alt="">
    @foreach(config('solutions') as $key => $item)
        <a href="{{ route('solutions.show', $key) }}" aria-label="{{ $item['name'] }}{{ empty($item['upcoming']) ? '' : ' (coming soon)' }}">
            <i class="fa-solid fa-{{ $item['icon'] }}" aria-hidden="true"></i>
        </a>
    @endforeach
</div>
