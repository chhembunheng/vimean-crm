<!-- Main navbar -->
@php
    $systemConfig = \App\Models\Settings\SystemConfiguration::first();
@endphp
<div class="navbar navbar-static shadow-none px-3" style="min-height: 44px; padding-top: 3px; padding-bottom: 3px;">
    <div class="container-fluid p-0 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div class="d-flex me-2 align-items-center">
                <button type="button" class="navbar-toggler sidebar-toggle-btn rounded-pill p-1" id="sidebar-toggle-btn" aria-label="Toggle Sidebar" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-bars" style="font-size: 15px; color: #ffffff;"></i>
                </button>
            </div>
            <div class="navbar-brand flex-1 d-flex align-items-center py-0" style="height: auto;">
                <a href="{{ route('dashboard.index') }}" class="d-inline-flex align-items-center text-decoration-none">
                    @if($systemConfig && $systemConfig->logo_path)
                        <img src="{{ Storage::url($systemConfig->logo_path) }}" alt="Logo" class="me-2" style="height: 22px; width: auto;">
                    @else
                        <i class="fa-solid fa-city text-warning me-2" style="font-size: 1.15rem;"></i>
                    @endif
                    <span class="fw-bold text-white fs-5" style="letter-spacing: 0.3px;">{{ $systemConfig ? $systemConfig->localized_hotel_name : config('app.name') }}</span>
                </a>
            </div>
        </div>

        <ul class="nav flex-row justify-content-end align-items-center mb-0">
            <li class="nav-item nav-item-dropdown-lg dropdown language-switch">
                @php
                    $languages = collect(config('init.languages'));
                    $currentLocale = app()->getLocale();
                    $currentLanguage = $languages->firstWhere('code', $currentLocale);
                @endphp
                <a href="#" class="navbar-nav-link navbar-nav-link-icon rounded-pill lang-flag-text py-1 px-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset($currentLanguage['flag']) }}" class="lang-flag" style="width: 20px; height: 14px; object-fit: cover; border-radius: 2px;">
                    <span class="d-none d-lg-inline-block ms-2 me-1 text-white fs-sm">{{ $currentLanguage['name'] }}</span>
                    <i class="fa-solid fa-chevron-down ms-1 text-white-50" style="font-size: 10px;"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-sm">
                    @foreach ($languages as $locale => $lang)
                        @if ($locale != app()->getLocale())
                            <a href="{{ Route::has('admin.lang') ? route('admin.lang', ['lang' => $locale]) : '#' }}"
                                class="dropdown-item lang-flag-text py-1">
                                <img src="{{ asset($lang['flag']) }}" class="lang-flag" style="width: 20px; height: 14px; object-fit: cover; border-radius: 2px;">
                                <span class="ms-2 fs-sm">{{ $lang['name'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </li>
            @if (auth()->check())
                <li class="nav-item nav-item-dropdown-lg dropdown ms-lg-2">
                    <a href="#" class="navbar-nav-link align-items-center rounded-pill py-1 px-2"
                        data-bs-toggle="dropdown">
                        <div class="status-indicator-container">
                            @if (auth()->user()->avatar)
                                <img src="{{ asset(auth()->user()->avatar) }}"
                                    class="w-28px h-28px rounded-pill" style="width: 28px; height: 28px; object-fit: cover;">
                            @else
                                <img src="{{ asset('assets/images/default/male-avatar.jpg') }}"
                                    class="w-28px h-28px rounded-pill" style="width: 28px; height: 28px; object-fit: cover;">
                            @endif
                            <span class="status-indicator bg-success"></span>
                        </div>
                        <span class="d-none d-lg-inline-block mx-lg-2 text-white fs-sm fw-medium">{{ auth()->user()->name }}</span>
                        <i class="fa-solid fa-chevron-down ms-1 text-white-50" style="font-size: 10px;"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end shadow-sm">
                        @if (Route::has('settings.account'))
                            <a href="{{ route('settings.account') }}" class="dropdown-item">
                                <i class="fa-solid fa-user me-2 text-muted" style="font-size: 13px;"></i>
                                {{ __('root.nav.manage_your_account') }}
                            </a>
                        @endif
                        <a href="#" class="dropdown-item" onclick="clearCache()">
                            <i class="fa-solid fa-arrows-rotate me-2 text-muted" style="font-size: 13px;"></i>
                            {{ __('global.clear_cache') }}
                        </a>
                        <div class="dropdown-divider my-1"></div>
                        <a href="#" class="dropdown-item text-danger" onclick="logout()">
                            <i class="fa-solid fa-right-from-bracket me-2 text-danger" style="font-size: 13px;"></i>
                            {{ __('root.nav.logout') }}
                        </a>
                    </div>
                </li>
            @endif
        </ul>
    </div>
</div>
@include('layouts.partials.notifications')
