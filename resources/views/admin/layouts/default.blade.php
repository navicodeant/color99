@include('admin.partials.head')
<body>
    <div class="container-scroller">
        @include('admin.partials.nav')
        <div class="container-fluid page-body-wrapper">
            @include('admin.partials.sidebar')
            @yield('content')
        </div>
    </div>
    @include('admin.partials.script')
</body>