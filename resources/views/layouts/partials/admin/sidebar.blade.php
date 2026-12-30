<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('home') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <svg width="26px" height="26px" viewBox="0 0 26 26" version="1.1" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient x1="50%" y1="0%" x2="50%" y2="100%" id="adminBrandGrad1">
                            <stop stop-color="#5A8DEE" offset="0%"></stop>
                            <stop stop-color="#699AF9" offset="100%"></stop>
                        </linearGradient>
                        <linearGradient x1="0%" y1="0%" x2="100%" y2="100%" id="adminBrandGrad2">
                            <stop stop-color="#FDAC41" offset="0%"></stop>
                            <stop stop-color="#E38100" offset="100%"></stop>
                        </linearGradient>
                    </defs>
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <g transform="translate(0, 4)">
                            <path d="M13.8863636,4.72727273 C18.9447899,4.72727273 23.0454545,8.82793741 23.0454545,13.8863636 C23.0454545,18.9447899 18.9447899,23.0454545 13.8863636,23.0454545 C8.82793741,23.0454545 4.72727273,18.9447899 4.72727273,13.8863636 C4.72727273,13.5423509 4.74623858,13.2027679 4.78318172,12.8686032 L8.54810407,12.8689442 C8.48567157,13.19852 8.45300462,13.5386269 8.45300462,13.8863636 C8.45300462,16.887125 10.8856023,19.3197227 13.8863636,19.3197227 C16.887125,19.3197227 19.3197227,16.887125 19.3197227,13.8863636 C19.3197227,10.8856023 16.887125,8.45300462 13.8863636,8.45300462 C13.5386269,8.45300462 13.19852,8.48567157 12.8689442,8.54810407 L12.8686032,4.78318172 C13.2027679,4.74623858 13.5423509,4.72727273 13.8863636,4.72727273 Z" fill="#4880EA"></path>
                            <path d="M13.5909091,1.77272727 C20.4442608,1.77272727 26,7.19618701 26,13.8863636 C26,20.5765403 20.4442608,26 13.5909091,26 C6.73755742,26 1.18181818,20.5765403 1.18181818,13.8863636 C1.18181818,13.540626 1.19665566,13.1982714 1.22574292,12.8598734 L6.30410592,12.859962 C6.25499466,13.1951893 6.22958398,13.5378796 6.22958398,13.8863636 C6.22958398,17.8551125 9.52536149,21.0724191 13.5909091,21.0724191 C17.6564567,21.0724191 20.9522342,17.8551125 20.9522342,13.8863636 C20.9522342,9.91761479 17.6564567,6.70030817 13.5909091,6.70030817 C13.2336969,6.70030817 12.8824272,6.72514561 12.5388136,6.77314791 L12.5392575,1.81561642 C12.8859498,1.78721495 13.2366963,1.77272727 13.5909091,1.77272727 Z" fill="url(#adminBrandGrad1)"></path>
                            <rect fill="url(#adminBrandGrad2)" x="0" y="0" width="7.68181818" height="7.68181818"></rect>
                        </g>
                    </g>
                </svg>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">{{ config('app.name', 'جالیزان هاب') }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
            <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <x-admin.sidebar-item :href="route('home')" icon="bx bx-home-circle" :active="request()->routeIs('home')">
            داشبورد
        </x-admin.sidebar-item>

        @canany(['blog-posts.create', 'blog-posts.edit', 'blog-posts.delete', 'blog-categories.create', 'blog-categories.edit', 'blog-categories.delete', 'menu.create', 'menu.edit', 'menu.delete'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">محتوا و منو</span>
            </li>
        @endcanany

        @canany(['blog-posts.create', 'blog-posts.edit', 'blog-posts.delete'])
            <x-admin.sidebar-item
                :href="route('dashboard.blog-posts.index')"
                icon="bx bx-news"
                :active="request()->routeIs('dashboard.blog-posts.*')"
            >
                پست‌ها
            </x-admin.sidebar-item>
        @endcanany

        @canany(['blog-categories.create', 'blog-categories.edit', 'blog-categories.delete'])
            <x-admin.sidebar-item
                :href="route('dashboard.blog-categories.index')"
                icon="bx bx-category"
                :active="request()->routeIs('dashboard.blog-categories.*')"
            >
                دسته‌بندی پست‌ها
            </x-admin.sidebar-item>
        @endcanany

        @canany(['menu.create', 'menu.edit', 'menu.delete'])
            <x-admin.sidebar-item
                :href="route('dashboard.menu.index')"
                icon="bx bx-menu"
                :active="request()->routeIs('dashboard.menu.*')"
            >
                منوی سایت
            </x-admin.sidebar-item>
        @endcanany

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">مدیریت</span>
        </li>

        @canany(['employees.view', 'employees.create', 'employees.edit', 'employees.delete'])
            <x-admin.sidebar-item
                :href="route('dashboard.employees.index')"
                icon="bx bx-id-card"
                :active="request()->routeIs('dashboard.employees.*')"
            >
                کارت‌های تماس کارمندان
            </x-admin.sidebar-item>
        @endcanany

        <x-admin.sidebar-item
            href="javascript:void(0);"
            icon="bx bx-user"
            :has-submenu="true"
            :active="request()->routeIs('dashboard.users.*', 'dashboard.roles.*', 'dashboard.permissions.*')"
        >
            کاربران و دسترسی‌ها
            <x-slot:submenu>
                <x-admin.sidebar-item
                    :href="route('dashboard.users.index')"
                    :active="request()->routeIs('dashboard.users.*')"
                >
                    لیست کاربران
                </x-admin.sidebar-item>
                @role('super-admin')
                    <x-admin.sidebar-item
                        :href="route('dashboard.roles.index')"
                        :active="request()->routeIs('dashboard.roles.*')"
                    >
                        نقش‌ها
                    </x-admin.sidebar-item>
                    <x-admin.sidebar-item
                        :href="route('dashboard.permissions.index')"
                        :active="request()->routeIs('dashboard.permissions.*')"
                    >
                        دسترسی‌ها
                    </x-admin.sidebar-item>
                    <x-admin.sidebar-item href="javascript:void(0);">کلاینت‌های API</x-admin.sidebar-item>
                @endrole
            </x-slot:submenu>
        </x-admin.sidebar-item>

        @canany(['api-docs.view', 'api-docs.download-postman'])
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text">توسعه‌دهندگان</span>
            </li>
        @endcanany

        @can('api-docs.view')
            <x-admin.sidebar-item
                :href="route('l5-swagger.default.api')"
                icon="bx bx-code-alt"
                target="_blank"
            >
                مستندات توسعه API
            </x-admin.sidebar-item>
        @endcan

        @can('api-docs.download-postman')
            <x-admin.sidebar-item
                :href="route('dashboard.api-docs.postman')"
                icon="bx bx-download"
            >
                دانلود Postman Collection
            </x-admin.sidebar-item>
        @endcan

        @stack('sidebar-items')
    </ul>
</aside>
