@include('website.partials.head')
  <body>
    @include('website.partials.header')
    @yield('content')
    @include('website.partials.footer')
    @include('website.partials.script')
  </body>
</html>