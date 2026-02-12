@extends('layouts.guest')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card-group d-block d-md-flex row">
            <div class="card col-md-7 p-4 mb-0">
                <div class="card-body">
                    <h1>Login</h1>
                    <p class="text-medium-emphasis">Sign In to your account</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="input-group mb-3">
                            <span class="input-group-text">@</span>
                            <input class="form-control" type="email" placeholder="Email" name="email" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="input-group mb-4">
                            <span class="input-group-text">
                                <span class="cil-lock-locked"></span> PWD
                            </span>
                            <input class="form-control" type="password" placeholder="Password" name="password" required>
                        </div>
                        <div class="row mb-4">
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Remember Me
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-primary px-4" type="submit">Login</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
