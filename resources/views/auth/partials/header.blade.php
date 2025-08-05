@php
    $systemSetting = App\Models\SystemSetting::first();
@endphp

<div class="col col-login mx-auto text-center">
    <a href="{{ route('home') }}">
        {{-- <img src="{{ isset($systemSetting->logo) && !empty($systemSetting->logo) ? asset($systemSetting->logo) : asset('images/png/homiez white.png') }}"
            class="header-brand-img" alt=""> --}}

        {{-- <img src="{{ isset($systemSetting->logo) && !empty($systemSetting->logo) ? asset($systemSetting->logo) : asset('images/png/homiez black.png') }}"
            class="header-brand-img" alt=""> --}}

        <img src="{{ isset($systemSetting->logo) && !empty($systemSetting->logo) ? asset($systemSetting->logo) : asset('images/png/homiez blue.png') }}"
            class="header-brand-img" alt="">
    </a>
</div>
