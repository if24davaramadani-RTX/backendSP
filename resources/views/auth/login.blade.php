@extends('layouts.app')

@section('title', 'Login Admin - InventoryKu')

@section('content')
    <div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
        <div class="row justify-content-center w-100">
            <div class="col-md-5 col-lg-4">

                <!-- Logo & Brand Header -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-indigo bg-gradient text-white rounded-circle mb-3 shadow"
                        style="width: 70px; height: 70px; background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);">
                        <i class="fa-solid fa-user-shield fs-2 text-warning"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Admin Portal</h3>
                    <p class="text-muted small">Sistem Manajemen Inventaris Barang</p>
                </div>

                <!-- Login Card -->
                <div class="card card-custom p-4">
                    <div class="card-body">

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
                                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary small">EMAIL ADMIN</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i
                                            class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control bg-light border-start-0 ps-0" id="email"
                                        name="email" value="{{ old('email') }}" placeholder="Masukkan email" required
                                        autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-secondary small">PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i
                                            class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control bg-light border-start-0 ps-0" id="password"
                                        name="password" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-secondary small" for="remember">
                                    Ingat Saya di Perangkat Ini
                                </label>
                            </div>

                            <button type="submit"
                                class="btn btn-indigo w-100 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <span>Masuk Admin</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection