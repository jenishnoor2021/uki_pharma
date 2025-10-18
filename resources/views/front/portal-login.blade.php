@extends('layouts.front')

@section('page_style')
<style>
    .wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-color: #FFF;
        padding: 60px 0;
    }

    .login-box {
        position: relative;
        width: 450px;
        backdrop-filter: blur(25px);
        border: 2px solid var(--primary-color);
        box-shadow: 0px 0px 10px 2px rgba(0, 0, 0, 0.2);
        border-radius: 15px;
        padding: 7.5em 2.5em 4em 2.5em;
        color: var(--second-color);
    }

    .login-header {
        position: absolute;
        top: 0;
        left: 50%;

        transform: translateX(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--primary-color);
        background-color: #00000;
        width: 140px;
        height: 70px;
        border-radius: 0 0 20px 20px;
    }

    .login-header span {
        font-size: 30px;
        color: #FFF;
    }

    .login-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: -30px;
        width: 30px;
        height: 30px;
        border-top-right-radius: 50%;
        background: transparent;

        box-shadow: 15px 0 0 0 var(--primary-color);
    }

    .login-header::after {
        content: "";
        position: absolute;
        top: 0;
        right: -30px;
        width: 30px;

        height: 30px;
        border-top-left-radius: 50%;
        background: transparent;

        box-shadow: -15px 0 0 0 var(--primary-color);
    }

    .input-box {
        position: relative;
        display: flex;
        flex-direction: column;
        margin: 20px 0;
    }

    .input-field {
        width: 100%;
        height: 55px;
        font-size: 16px;
        background: transparent;
        color: var(--second-color);
        padding-inline: 20px 50px;
        border: 2px solid var(--primary-color);
        border-radius: 30px;
        outline: none;
    }

    #user {
        margin-bottom: 10px;
    }

    .label {
        position: absolute;
        top: -28px;
        left: 20px;
        transition: 0.2s;
    }

    .input-field:focus~.label,
    .input-field:valid .label {
        position: absolute;
        top: -10px;
        left: 20px;
        font-size: 14px;
        background-color: var(--primary-color);
        border-radius: 30px;
        color: #FFF;
        padding: 3px 10px;
    }

    .icon {
        position: absolute;
        top: 18px;
        right: 25px;

        font-size: 20px;
    }

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        font-size: 15px;
    }

    .register {
        text-align: center;
    }

    .register a {
        font-weight: 500;
    }

    @media only screen and (max-width: 564px) {
        .wrapper {
            padding: 20px;
        }

        .login_box {
            padding: 7.5em 1.5em 4em 1.5em;
        }
    }

    @keyframes blink {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    .icon.blinking {
        animation: blink 1s infinite;
    }
</style>
@endsection

@section('content')

@include('front_includes.page_header', [
'title' => 'Portal Login',
'breadcrumbs' => [
['label' => 'Home', 'url' => route('site.home')],
['label' => 'Portal Login']
]
])

@include('front_includes.scrolling_ticker')

<div class="wrapper">
    <div class="login-box">
        <div class="login-header">
            <span> Login</span>
        </div>

        @foreach (['alert' => 'success', 'alert-error' => 'danger'] as $msg => $type)
        @if (session($msg))
        <div class="alert alert-{{ $type }} alert-dismissible fade show mb-5" role="alert">
            {!! session($msg) !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        @endforeach

        <form class="form-horizontal" action="{{ route('login') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- <form get="" enctype="multipart/form-data" onsubmit="return login()"> -->
            <div class="input-box" style="margin-bottom: 40px;">
                <input type="text" id="username" name="username" class="input-field" placeholder="Username" required>

                <label for="username" class="label">Username
                </label>
                <i class="bx bx-user icon"></i>
            </div>
            <div class="input-box">
                <input type="password" id="password" name="password" class="input-field" placeholder="Password" autocomplete="off">
                <label for="password" class="label">Password</label>
                <i class="bx bx-lock-alt icon" id="show-password">

                </i>
            </div>
            <!-- <div class="remember-forgot">
                <div class="remember-me">
                    <input type="checkbox" id="remember">
                    <label for="remember">Remember me</label>
                </div>
                <div class="forgot">
                    <a href="#">Forgot password</a>
                </div>
            </div> -->

            <div class="input-box">
                <input type="submit" class="input-submit btn-default btn-highlighted" value="Login">
            </div>
            <!-- <div class="register">
                <span>Don't have an account?
                    <a href="#">Register</a></span>
            </div> -->
        </form>
    </div>
</div>

@endsection

@section('page_script')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection