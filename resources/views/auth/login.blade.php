@extends('layouts.public')

@section('title', 'Admin Login — PIXELAB')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="px-card p-4 p-md-5">
                    <span class="px-lime-pill mb-2">ADMIN ACCESS</span>
                    <h1 class="h3 fw-bold mb-2">Masuk ke PIXELAB Admin</h1>
                    <p class="small px-muted mb-4">Gunakan username dan password admin yang terdaftar.</p>

                    @if(session('status'))
                    <div class="alert alert-info border-2 border-dark small">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger border-2 border-dark small">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold small text-uppercase">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control border-2 border-dark" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold small text-uppercase">Password</label>
                            <input type="password" id="password" name="password" class="form-control border-2 border-dark" required>
                        </div>
                        <button type="submit" class="btn px-btn-lime w-100 py-2">Login Admin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection