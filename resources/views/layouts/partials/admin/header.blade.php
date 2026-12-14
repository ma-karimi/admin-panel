<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>@yield('title', 'پنل مدیریت') | {{ config('app.name', 'جالیزان هاب') }}</title>

<meta name="description" content="@yield('meta_description', '')" />

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
