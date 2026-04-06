@extends('layouts.fullwidth')

@section('title', 'Iniciar Sesión')

@section('content')

<div class="col-xl-5 col-lg-6 col-md-6 col-sm-8 mx-auto align-self-center">
    <div class="login-form">
        <div class="text-center mb-5">
            <h3 class="title">Changarrito OS</h3>
            <p class="sub-title">Sistema de Gestión del Estudio</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="mb-1 text-dark">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="correo@ejemplo.com" required autofocus>
            </div>

            <div class="mb-4">
                <label class="mb-1 text-dark">Contraseña</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Contraseña" required>
            </div>

            <div class="row d-flex justify-content-between mb-4">
                <div class="col-auto">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                </div>
            </div>

            <div class="text-center mb-4">
                <button type="submit" class="btn btn-primary btn-block w-100">
                    Iniciar Sesión
                </button>
            </div>
        </form>
    </div>
</div>

<div class="col-xl-7 col-lg-6 col-md-6 d-none d-md-flex align-self-center">
    <div class="intro-social" style="width:100%;">
        <div class="text-center">
            <h2 class="main-title text-white">Changarrito Estudio Creativo</h2>
            <p class="text-white">Sistema integral de gestión de clientes, aprobaciones y pagos.</p>
        </div>
    </div>
</div>

@endsection
