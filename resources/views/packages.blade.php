@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="py-5 mt-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-4">Paket <span class="text-success">Membership</span></h1>
                <p class="lead mb-5">Pilih paket yang sesuai dengan kebutuhan fitness Anda</p>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <!-- Premium Package -->
                <div class="col-lg-5 col-md-6">
                    <div class="card h-100 shadow-lg border-0 position-relative">
                        <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #059669, #10b981);">
                            <h3 class="fw-bold mb-0">PREMIUM</h3>
                            <p class="mb-0">Paket Standar</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-success">Rp 500,000</h2>
                                <p class="text-muted">per bulan</p>
                            </div>
                            
                            <ul class="list-unstyled">
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Akses gym 24/7</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Semua peralatan fitness</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Locker gratis</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Konsultasi fitness dasar</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Akses kelas grup (terbatas)</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-times-circle text-muted me-3"></i>
                                    <span class="text-muted">Personal trainer</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-times-circle text-muted me-3"></i>
                                    <span class="text-muted">Program diet khusus</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-times-circle text-muted me-3"></i>
                                    <span class="text-muted">Akses sauna & spa</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-times-circle text-muted me-3"></i>
                                    <span class="text-muted">Suplemen gratis</span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent p-4">
                            <button class="btn btn-outline-success btn-lg w-100">Pilih Premium</button>
                        </div>
                    </div>
                </div>

                <!-- VIP Package -->
                <div class="col-lg-5 col-md-6">
                    <div class="card h-100 shadow-lg border-0 position-relative">
                        <div class="position-absolute top-0 start-50 translate-middle">
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                <i class="fas fa-crown me-1"></i>MOST POPULAR
                            </span>
                        </div>
                        <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(135deg, #dc2626, #ef4444);">
                            <h3 class="fw-bold mb-0">VIP</h3>
                            <p class="mb-0">Paket Premium</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold text-danger">Rp 1,200,000</h2>
                                <p class="text-muted">per bulan</p>
                            </div>
                            
                            <ul class="list-unstyled">
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Akses gym 24/7</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Semua peralatan fitness</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Locker premium gratis</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Konsultasi fitness unlimited</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span>Akses semua kelas grup</span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span><strong>Personal trainer (4 sesi/bulan)</strong></span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span><strong>Program diet khusus</strong></span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span><strong>Akses sauna & spa</strong></span>
                                </li>
                                <li class="d-flex align-items-center mb-3">
                                    <i class="fas fa-check-circle text-success me-3"></i>
                                    <span><strong>Suplemen gratis (1 botol/bulan)</strong></span>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent p-4">
                            <button class="btn btn-danger btn-lg w-100">Pilih VIP</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="text-center">
                        <h4 class="fw-bold mb-4">Semua Paket Termasuk:</h4>
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-wifi text-success me-2"></i>
                                    <span>WiFi Gratis</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-car text-success me-2"></i>
                                    <span>Parkir Gratis</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-tshirt text-success me-2"></i>
                                    <span>Handuk Bersih</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="fas fa-water text-success me-2"></i>
                                    <span>Air Minum</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center">
                <h3 class="fw-bold mb-3">Siap Memulai Perjalanan Fitness Anda?</h3>
                <p class="mb-4">Hubungi kami untuk konsultasi gratis dan dapatkan penawaran terbaik!</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('home') }}#join" class="btn btn-primary-custom btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                    </a>
                    <a href="#contact" class="btn btn-outline-success btn-lg">
                        <i class="fas fa-phone me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection