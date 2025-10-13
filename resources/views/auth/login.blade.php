@extends('layouts.auth')

@section('login')
<div class="login-box" style="max-width: 400px; margin: 40px auto; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); background-color: #fff; border-radius: 10px;">

    <!-- /.login-logo -->
    <div class="login-box-body">
        <div class="login-logo">
            <a href="{{ url('/') }}">
                <img src="{{ url($setting->path_logo) }}" alt="logo.png" width="200">
            </a>
        </div>

        <form action="{{ route('login') }}" method="post" class="form-login">
            @csrf
            <div class="form-group has-feedback @error('email') has-error @enderror">
                <input type="email" name="email" class="form-control" placeholder="Adresse e-mail" required value="{{ old('email') }}" autofocus>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                @error('email')
                    <span class="help-block">{{ $message }}</span>
                @else
                <span class="help-block with-errors"></span>
                @enderror
            </div>
            <div class="form-group has-feedback @error('password') has-error @enderror">
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                @error('password')
                    <span class="help-block">{{ $message }}</span>
                @else
                    <span class="help-block with-errors"></span>
                @enderror
            </div>
            <div class="row">
                <div class="col-xs-7" style="padding-right: 0;">
                    <div class="checkbox icheck">
                        <label>
                            <input type="checkbox"> Se souvenir de moi
                        </label>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-xs-5" style="padding-left: 0;">
                    <button type="submit" class="btn btn-success btn-block btn-flat" style="font-size: 14px;">Se connecter</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
    </div><!-- visitez "codeastro" pour plus de projets ! -->
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
@endsection
