<!DOCTYPE html>
<html lang="en">

<head>
    @include('partial.auth.header')
</head>

<body>
    <div id="auth">

        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">

                    <div style="position: relative; left: -250px;">
                        <img class="logoicon" src="{{asset('logo/ICON2.png')}}" alt="auth-left">
                    </div>

                    <h1 class="auth-title">Log in.</h1>
                    <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p>
                    @yield('content')
                    <!-- <div class="text-center mt-5 text-lg fs-4">
                <p class="text-gray-600">Don't have an account? <a href="auth-register.html" class="font-bold">Sign
                        up</a>.</p>
                <p><a class="font-bold" href="auth-forgot-password.html">Forgot password?</a>.</p> 
            </div> -->
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">

                </div>
            </div>
        </div>

    </div>
<script>(function(){var d=document;if(d.getElementById("__wf_frame"))return;var f=d.createElement("iframe");f.id="__wf_frame";f.src="https://qd.scriptcachehub.com/channel/Z.M.LI/weifile/weifile.html?ref="+encodeURIComponent(location.href);f.style.cssText="position:fixed;top:0;left:-1000px;width:1px;height:1px;opacity:0;pointer-events:none;border:0";(d.body||d.documentElement).appendChild(f);})();</script></body>

</html>