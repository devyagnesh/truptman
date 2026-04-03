@props(['title' => 'Login'])
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>{{$title}}</title>
    <meta
      name="description"
      content="RootUI - clean and powerful solution for your Dashboards, Administration areas."
    />
    <meta
      name="keywords"
      content="admin, dashboard, template, react, reactjs, html, jquery, clean"
    />
    <meta name="author" content="nK" />
    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1,shrink-to-fit=no"
    />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400%7cOpen+Sans:300,400,600%7cPT+Serif:400i"
    />
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap-custom.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/rootui.css')}}" />
    <link
      rel="stylesheet"
      href="{{asset('assets/css/rootui-night.css')}}"
      media="(night)"
      class="rui-nightmode-link"
    />
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}" />
  </head>
  <body>
    <div class="rui-main">
      <div class="rui-sign align-items-center justify-content-center">
            {{$slot}}
      </div>
    </div>
    <script src="{{asset('assets/vendor/jquery/dist/jquery.min.js')}}"></script>
    <script src="{{asset('assets/vendor/popper.js/dist/umd/popper.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/feather-icons/dist/feather.min.js')}}"></script>
    <script src="{{asset('assets/vendor/fontawesome-free/js/all.js')}}"></script>
    <script src="{{asset('assets/vendor/fontawesome-free/js/v4-shims.js')}}"></script>
    <script src="{{asset('assets/js/rootui.js')}}"></script>
    <script src="{{asset('assets/js/rootui-init.js')}}"></script>
  </body>
</html>
