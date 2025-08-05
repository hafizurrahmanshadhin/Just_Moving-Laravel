@php
    $systemSetting = App\Models\SystemSetting::first();
@endphp

<div class="sticky">
    <div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
    <div class="app-sidebar">
        <div class="side-header">
            <a class="header-brand1" href="{{ route('dashboard') }}">
                <img src="{{ asset($systemSetting->logo ?? 'images/png/homiez white.png') }}"
                    class="header-brand-img desktop-logo" alt="logo">
                <img src="{{ asset($systemSetting->logo ?? 'images/png/homiez white.png') }}"
                    class="header-brand-img toggle-logo" alt="logo">
                <img src="{{ asset($systemSetting->logo ?? 'images/png/homiez device.png') }}"
                    class="header-brand-img light-logo" alt="logo">
                <img src="{{ asset($systemSetting->logo ?? 'images/png/homiez blue.png') }}"
                    class="header-brand-img light-logo1" alt="logo">
            </a>
        </div>

        <div class="main-sidemenu">
            <div class="slide-left disabled" id="slide-left"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M13.293 6.293 7.586 12l5.707 5.707 1.414-1.414L10.414 12l4.293-4.293z" />
                </svg>
            </div>

            <ul class="side-menu">
                <li class="slide">
                    <a class="side-menu__item has-link" data-bs-toggle="slide" href="{{ route('dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"
                            enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                            <path
                                d="M19.9794922,7.9521484l-6-5.2666016c-1.1339111-0.9902344-2.8250732-0.9902344-3.9589844,0l-6,5.2666016C3.3717041,8.5219116,2.9998169,9.3435669,3,10.2069702V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h2.5h7c0.0001831,0,0.0003662,0,0.0006104,0H18c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-8.7930298C21.0001831,9.3435669,20.6282959,8.5219116,19.9794922,7.9521484z M15,21H9v-6c0.0014038-1.1040039,0.8959961-1.9985962,2-2h2c1.1040039,0.0014038,1.9985962,0.8959961,2,2V21z M20,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-2v-6c-0.0018311-1.6561279-1.3438721-2.9981689-3-3h-2c-1.6561279,0.0018311-2.9981689,1.3438721-3,3v6H6c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8.7930298C3.9997559,9.6313477,4.2478027,9.0836182,4.6806641,8.7041016l6-5.2666016C11.0455933,3.1174927,11.5146484,2.9414673,12,2.9423828c0.4853516-0.0009155,0.9544067,0.1751099,1.3193359,0.4951172l6,5.2665405C19.7521973,9.0835571,20.0002441,9.6313477,20,10.2069702V19z" />
                        </svg>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>

                @if (Auth::user()->role == 'admin')
                    <li class="slide">
                        <a class="side-menu__item has-link {{ request()->routeIs('agency.index') || request()->routeIs('agency.create') || request()->routeIs('agency.edit') ? 'active' : '' }}"
                            data-bs-toggle="slide" href="{{ route('agency.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C10.8954 2 10 2.89543 10 4V5H8C6.89543 5 6 5.89543 6 7V20C6 21.1046 6.89543 22 8 22H16C17.1046 22 18 21.1046 18 20V7C18 5.89543 17.1046 5 16 5H14V4C14 2.89543 13.1046 2 12 2ZM12 4C12.5523 4 13 4.44772 13 5V6H11V5C11 4.44772 11.4477 4 12 4ZM8 7H16C16.5523 7 17 7.44772 17 8V20C17 20.5523 16.5523 21 16 21H8C7.44772 21 7 20.5523 7 20V8C7 7.44772 7.44772 7 8 7ZM9 9V11H11V9H9ZM13 9V11H15V9H13ZM9 13V15H11V13H9ZM13 13V15H15V13H13ZM9 17V19H11V17H9ZM13 17V19H15V17H13Z" />
                            </svg>
                            <span class="side-menu__label">Agency</span>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'agency')
                    <li class="slide">
                        <a class="side-menu__item has-link" data-bs-toggle="slide" href="{{ route('agent.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                                <path
                                    d="M12 2a6 6 0 1 0 0 12 6 6 0 0 0 0-12zm0 10a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm7 9a1 1 0 0 0 1-1c0-2.8-3.5-5-8-5s-8 2.2-8 5a1 1 0 0 0 1 1h14zm-7-4c3.9 0 6 1.6 6 3H5c0-1.4 2.1-3 6-3z" />
                            </svg>
                            <span class="side-menu__label">Agent</span>
                        </a>
                    </li>
                @endif

                @if (Auth::user()->role == 'agency')
                    <li class="slide">
                        <a class="side-menu__item has-link" data-bs-toggle="slide"
                            href="{{ route('proper-type.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon"
                                enable-background="new 0 0 24 24" viewBox="0 0 24 24">
                                <path
                                    d="M19.9794922,7.9521484l-6-5.2666016c-1.1339111-0.9902344-2.8250732-0.9902344-3.9589844,0l-6,5.2666016C3.3717041,8.5219116,2.9998169,9.3435669,3,10.2069702V19c0.0018311,1.6561279,1.3438721,2.9981689,3,3h2.5h7c0.0001831,0,0.0003662,0,0.0006104,0H18c1.6561279-0.0018311,2.9981689-1.3438721,3-3v-8.7930298C21.0001831,9.3435669,20.6282959,8.5219116,19.9794922,7.9521484z M15,21H9v-6c0.0014038-1.1040039,0.8959961-1.9985962,2-2h2c1.1040039,0.0014038,1.9985962,0.8959961,2,2V21z M20,19c-0.0014038,1.1040039-0.8959961,1.9985962-2,2h-2v-6c-0.0018311-1.6561279-1.3438721-2.9981689-3-3h-2c-1.6561279,0.0018311-2.9981689,1.3438721-3,3v6H6c-1.1040039-0.0014038-1.9985962-0.8959961-2-2v-8.7930298C3.9997559,9.6313477,4.2478027,9.0836182,4.6806641,8.7041016l6-5.2666016C11.0455933,3.1174927,11.5146484,2.9414673,12,2.9423828c0.4853516-0.0009155,0.9544067,0.1751099,1.3193359,0.4951172l6,5.2665405C19.7521973,9.0835571,20.0002441,9.6313477,20,10.2069702V19z" />
                            </svg>
                            <span class="side-menu__label">Property Type</span>
                        </a>
                    </li>

                    <li class="slide">
                        <a class="side-menu__item has-link" data-bs-toggle="slide"
                            href="{{ route('garden-type.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 4.42 5 11 7 13 2-2 7-8.58 7-13 0-3.87-3.13-7-7-7z">
                                </path>
                                <path d="M9 10h6"></path>
                                <path d="M10 13h4"></path>
                            </svg>
                            <span class="side-menu__label">Garden Type</span>
                        </a>
                    </li>
                @endif

                <hr>
                <li class="slide {{ request()->is('admin/dynamic-page*') ? 'active is-expanded' : '' }}">
                    <a class="side-menu__item {{ request()->is('admin/dynamic-page*') ? 'active is-expanded' : '' }}"
                        data-bs-toggle="slide" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 512 512">
                            <path
                                d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z" />
                        </svg>
                        <span class="side-menu__label">Settings</span><i class="angle fa fa-angle-right"></i>
                    </a>
                    <ul class="slide-menu">
                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'agency')
                            <li>
                                <a href="{{ route('profile.setting') }}" class="slide-item">Profile Setting</a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li>
                                <a href="{{ route('system.index') }}" class="slide-item">System Settings</a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li>
                                <a href="{{ route('mail.setting') }}" class="slide-item">Mail Settings</a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li>
                                <a href="{{ route('dynamic_page.index') }}"
                                    class="slide-item {{ request()->is('admin/dynamic-page*') ? 'active' : '' }}">Dynamic
                                    Page Settings</a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            @if (false)
                                <li>
                                    <a href="{{ route('stripe.index') }}" class="slide-item">Stripe Settings</a>
                                </li>
                            @endif
                        @endif
                    </ul>
                </li>
            </ul>

            <div class="slide-right" id="slide-right"><svg xmlns="http://www.w3.org/2000/svg" fill="#7b8191"
                    width="24" height="24" viewBox="0 0 24 24">
                    <path d="M10.707 17.707 16.414 12l-5.707-5.707-1.414 1.414L13.586 12l-4.293 4.293z" />
                </svg>
            </div>
        </div>
    </div>
</div>
