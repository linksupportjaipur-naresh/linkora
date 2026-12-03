{{-- Linkora logo: icon + wordmark. The white-text wordmark is shown automatically on dark
     backgrounds (site footer, admin sidebar) — see .lk-logo rules in linkora.css. --}}
<a class="lk-logo {{ $class ?? '' }}" href="{{ $href ?? route('home') }}" aria-label="{{ config('app.name') }} home">
    <img class="lk-logo-icon" src="{{ asset('assets/img/logo-icon.webp') }}?v=2" alt="" width="67" height="76">
    <img class="lk-logo-wm lk-logo-wm-dark" src="{{ asset('assets/img/logo-wordmark.webp') }}?v=2" alt="{{ config('app.name') }}" width="222" height="54">
    <img class="lk-logo-wm lk-logo-wm-light" src="{{ asset('assets/img/logo-wordmark-light.webp') }}?v=2" alt="" width="222" height="54" aria-hidden="true" loading="lazy">
</a>
