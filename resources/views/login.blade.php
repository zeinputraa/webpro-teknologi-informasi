@extends('template')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-center mb-4">Login</h4>

                    @if(session('msg'))
                        <div class="alert alert-danger">{{ session('msg') }}</div>
                    @endif

                    <form method="POST" action="{{ route('auth') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="em" class="form-label">Email</label>
                            <input id="em" name="em" type="email"
                                class="form-control @error('em') is-invalid @enderror"
                                value="{{ old('em') }}" required autofocus>
                            @error('em') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pwd" class="form-label">Password</label>
                            <input id="pwd" name="pwd" type="password"
                                class="form-control @error('pwd') is-invalid @enderror" required>
                            @error('pwd') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary" type="submit">Login</button>
                        </div>
                    </form>

                    <div class="mt-3 text-center">
                        <small>Gunakan akun yang telah terdaftar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
