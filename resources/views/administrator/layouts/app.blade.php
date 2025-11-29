<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="This is admin template for laravel putra 2025">
    <meta name="author" content="AdminKit">
    <meta name="keywords"
        content="unuja, teknik, if, bem-ft, bootcamp, laravel, 2025, css, sass, html, theme, front-end, web">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="shortcut icon" href="img/icons/icon-48x48.png" />

    <link rel="canonical" href="https://demo-basic.adminkit.io/" />

    <link rel="stylesheet" href="/template-admin/css/app.css">
    <script src="/template-admin/js/app.js"></script>

    <title>Bootcamp Laravel 2025</title>

    @include('administrator.layouts.style')
    <script src="/template-admin/js/app.js"></script>

    @yield('this-page-style')
</head>

<body>
    <div class="wrapper">
        @include('administrator.layouts.sidebar')

        <div class="main">
            @include('administrator.layouts.header')

            <main class="content">
                @yield('this-page-contain')
            </main>

            @include('administrator.layouts.footer')
        </div>
    </div>

    @include('administrator.layouts.script')
    @yield('this-page-scripts')

</body>

</html>
