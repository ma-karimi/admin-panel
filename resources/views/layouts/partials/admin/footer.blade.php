<footer class="content-footer footer bg-footer-theme">
    <div class="container-fluid d-flex flex-wrap justify-content-between py-3 flex-md-row flex-column">
        <div class="mb-2 mb-md-0">
            © {{ date('Y') }} {{ config('app.name', 'جالیزان هاب') }}
        </div>
        <div>
            @yield('footer_links')
        </div>
    </div>
</footer>
