@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title">
                        Achieve balance in <span class="text-success">mind, body, and soul.</span>
                    </h1>
                    <p class="hero-subtitle">
                        Tempat terbaik untuk memulai gaya hidup sehat dan bugar.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#join" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-play me-2"></i>Join Us Now
                        </a>
                        <a href="#video" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-play me-2"></i>View Video
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="position-relative rounded overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3" 
                             class="img-fluid w-100" style="height: 300px; object-fit: cover;" alt="Gym Video">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <button class="btn btn-light rounded-circle p-3">
                                <i class="fas fa-play text-success"></i>
                            </button>
                        </div>
                        <div class="position-absolute top-3 start-3">
                            <span class="badge bg-dark">View video</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="position-relative rounded overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3" 
                             class="img-fluid w-100" style="height: 300px; object-fit: cover;" alt="Gym Training">
                        <div class="position-absolute top-50 start-50 translate-middle">
                            <button class="btn btn-light rounded-circle p-3">
                                <i class="fas fa-play text-success"></i>
                            </button>
                        </div>
                        <div class="position-absolute top-3 start-3">
                            <span class="badge bg-dark">View video</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Benefits of working out at <span class="text-success">Doctor Fitness</span></h2>
                <p class="section-subtitle">Why Choose Us</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3" 
                                 class="img-fluid rounded" style="height: 200px; width: 100%; object-fit: cover;" alt="Gym Equipment">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3" 
                                 class="img-fluid rounded" style="height: 200px; width: 100%; object-fit: cover;" alt="Personal Training">
                        </div>
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3" 
                                 class="img-fluid rounded" style="height: 200px; width: 100%; object-fit: cover;" alt="Group Training">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary-custom">Check it out</button>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    @foreach($benefits as $benefit)
                    <div class="benefit-card">
                        <h5 class="fw-bold">{{ $benefit['title'] }}</h5>
                        <p class="mb-0">{{ $benefit['description'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Trainers Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Personal Trainer dan<br>Instruktur Bersertifikat<br>Nasional dan<br>Internasional</h2>
                <p class="section-subtitle">
                    Nikmati bimbingan dari <em>personal trainer</em> bersertifikat nasional dan internasional yang siap 
                    menemani di setiap latihan seru mu
                </p>
                <a href="{{ route('packages') }}" class="btn btn-primary-custom">Lihat Paket</a>
            </div>
            
            <div class="row g-4">
                @foreach($trainers as $trainer)
                <div class="col-lg-3 col-md-6">
                    <div class="trainer-card">
                        <div class="trainer-image" style="background-image: url('{{ $trainer['image'] }}');">
                            <div class="trainer-overlay">
                                <h5 class="fw-bold mb-1">{{ $trainer['name'] }}</h5>
                                <p class="mb-0 small">{{ $trainer['certification'] }}</p>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5">{{ $trainer['price'] }}</span>
                                <span class="badge bg-success">Bersertifikat</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Registration Form Section -->
    <section id="join" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <h2 class="section-title">Daftar Sekarang</h2>
                        <p class="section-subtitle">Mulai perjalanan fitness Anda bersama kami</p>
                    </div>
                    
                    <div class="registration-form bg-white rounded-3 shadow p-4 p-md-5">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST" id="registrationForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Nomor HP <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg @error('address') is-invalid @enderror" 
                                           id="address" name="address" value="{{ old('address') }}" required>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                        <label class="form-check-label" for="terms">
                                            Saya setuju dengan <a href="#" class="text-success">syarat dan ketentuan</a> yang berlaku
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection