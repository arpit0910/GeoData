<img src="{{ asset('assets/img/'.$photo.'-880.webp') }}"
     srcset="{{ asset('assets/img/'.$photo.'-480.webp') }} 480w, {{ asset('assets/img/'.$photo.'-880.webp') }} 880w"
     sizes="{{ $sizes ?? '(max-width: 650px) 94vw, (max-width: 1000px) 46vw, 330px' }}"
     width="880" height="436" loading="{{ $loading ?? 'lazy' }}" alt="">
