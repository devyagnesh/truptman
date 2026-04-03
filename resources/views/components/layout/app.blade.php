@props(['title'=> 'Dashboard'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{$title}}</title>
    <meta name="description" content="RootUI - clean and powerful solution for your Dashboards, Administration areas.">
    <meta name="keywords" content="admin, dashboard, template, react, reactjs, html, jquery, clean">
    <meta name="author" content="nK">
    <link rel="icon" type="image/png" href="{{asset('assets/images/favicon.png')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400%7cOpen+Sans:300,400,600%7cPT+Serif:400i">
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-custom.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/overlayscrollbars/css/OverlayScrollbars.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/yaybar.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/fancybox/dist/jquery.fancybox.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/emojionearea/dist/emojionearea.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/chartist/dist/chartist.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/jqvmap/dist/jqvmap.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/rootui.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/rootui-night.css')}}" media="(night)" class="rui-nightmode-link">
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
    @stack('styles')
</head>

<body data-spy="scroll" data-target=".rui-page-sidebar" data-offset="140"
    class="rui-no-transition rui-navbar-autohide rui-section-lines">

    @include('components.sidebar')
    @include('components.header')
    <div class="rui-page content-wrap">
        <div class="rui-page-title">
            <div class="container-fluid">
                <h1>{{$title}}</h1>
            </div>
        </div>
        {{$slot}}
        @include('components.footer')
    </div>
    <script src="{{asset('assets/vendor/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{asset('assets/vendor/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/feather-icons/dist/feather.min.js')}}"></script>
    <script src="{{asset('assets/vendor/overlayscrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
    <script src="{{asset('assets/js/yaybar.js')}}"></script>
    <script src="{{asset('assets/vendor/object-fit-images/dist/ofi.min.js')}}"></script>
    <script src="{{asset('assets/vendor/fancybox/dist/jquery.fancybox.min.js')}}"></script>
    <script src="{{asset('assets/vendor/emojione/lib/js/emojione.min.js')}}"></script>
    <script src="{{asset('assets/vendor/emojionearea/dist/emojionearea.min.js')}}"></script>
    <script src="{{asset('assets/vendor/moment/min/moment.min.js')}}"></script>
    <script src="{{asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('assets/vendor/chart.js/dist/Chart.min.js')}}"></script>
    <script src="{{asset('assets/vendor/chartist/dist/chartist.min.js')}}"></script>
    <script src="{{asset('assets/vendor/jqvmap/dist/jquery.vmap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/jqvmap/dist/maps/jquery.vmap.usa.js')}}"></script>
    <script src="{{asset('assets/vendor/datatables/media/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/js/rootui.js')}}"></script>
    <script src="{{asset('assets/js/rootui-init.js')}}"></script>

    @stack('scripts')
</body>
</html>
