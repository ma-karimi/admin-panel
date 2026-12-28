<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="light-style layout-navbar-fixed layout-menu-fixed"
    dir="rtl"
    data-theme="theme-default"
    data-assets-path="{{ asset('assets') }}/"
    data-template="vertical-menu-template-starter"
>
<head>
    @include('layouts.partials.admin.header')
    @include('layouts.partials.admin.styles')
</head>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Sidebar -->
            @include('layouts.partials.admin.sidebar')
            <!-- / Sidebar -->

            <!-- Layout page -->
            <div class="layout-page">
                <!-- Topbar -->
                @include('layouts.partials.admin.topbar')
                <!-- / Topbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if (session()->has('impersonator_id'))
                            <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
                                <div>
                                    <i class="bx bx-user-check me-1"></i>
                                    شما به‌عنوان <strong>{{ auth()->user()?->name }}</strong> وارد شده‌اید
                                    (حساب اصلی: <strong>{{ session('impersonator_name') }}</strong>)
                                </div>
                                <form method="POST" action="{{ route('dashboard.impersonate.leave') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning fw-semibold">
                                        <i class="bx bx-log-out me-1"></i>
                                        بازگشت به حساب اصلی
                                    </button>
                                </form>
                            </div>
                        @endif

                        <x-admin.alert />

                        @hasSection('content')
                            @yield('content')
                        @else
                            {{ $slot ?? '' }}
                        @endif
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('layouts.partials.admin.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- / Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    @include('layouts.partials.admin.scripts')
</body>
</html>
