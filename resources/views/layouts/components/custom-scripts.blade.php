        <!-- JQUERY JS -->
        <script src="{{asset('assets/plugins/jquery/jquery.min.js')}}"></script>

        <!-- BOOTSTRAP JS -->
        <script src="{{asset('assets/plugins/bootstrap/js/popper.min.js')}}"></script>
        <script src="{{asset('assets/plugins/bootstrap/js/bootstrap.min.js')}}"></script>

        <!-- Perfect SCROLLBAR JS-->

        <!-- STICKY JS -->
        <script src="{{asset('assets/js/sticky.js')}}"></script>

        @yield('scripts')

        <!-- COLOR THEME JS -->
        <script src="{{asset('assets/js/themeColors.js')}}"></script>

        <!-- CUSTOM JS -->
        <script src="{{asset('assets/js/custom.js')}}"></script>

        <!-- SWITCHER JS -->
        <script src="{{asset('assets/switcher/js/switcher.js')}}"></script>

        @livewireScriptConfig
        @vite(['resources/assets/js/themeColors.js', 'resources/js/app.js'])
