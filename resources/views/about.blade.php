@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="py-5 mt-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Tentang <span class="text-success">Doctor Fitness</span></h1>
                    <p class="lead mb-4">
                        Doctor Fitness adalah pusat kebugaran terdepan yang berkomitmen untuk membantu Anda mencapai 
                        gaya hidup sehat dan bugar dengan pendekatan holistik.
                    </p>
                    <p class="mb-4">
                        Didirikan dengan visi untuk menciptakan komunitas fitness yang supportif, kami menyediakan 
                        fasilitas modern, program latihan yang komprehensif, dan bimbingan dari trainer bersertifikat 
                        nasional dan internasional.
                    </p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3" 
                         class="img-fluid rounded-3 shadow" alt="About Doctor Fitness">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="h-100 p-4 bg-light rounded-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle p-3 me-3">
                                <i class="fas fa-bullseye text-white fs-4"></i>
                            </div>
                            <h3 class="fw-bold mb-0">Misi Kami</h3>
                        </div>
                        <p class="mb-0">
                            Memberikan layanan fitness berkualitas tinggi dengan pendekatan personal yang membantu 
                            setiap member mencapai target kesehatan dan kebugaran mereka melalui program yang 
                            disesuaikan dengan kebutuhan individual.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="h-100 p-4 bg-success text-white rounded-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white rounded-circle p-3 me-3">
                                <i class="fas fa-eye text-success fs-4"></i>
                            </div>
                            <h3 class="fw-bold mb-0">Visi Kami</h3>
                        </div>
                        <p class="mb-0">
                            Menjadi pusat kebugaran terdepan di Indonesia yang dikenal karena inovasi, kualitas 
                            layanan, dan komitmen dalam menciptakan komunitas sehat yang berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Nilai-Nilai Kami</h2>
                <p class="section-subtitle">Prinsip yang memandu setiap langkah kami</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="bg-success rounded-circle p-4 d-inline-flex mb-3">
                            <i class="fas fa-heart text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Kesehatan</h5>
                        <p>Mengutamakan kesehatan dan keselamatan member dalam setiap program</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="bg-success rounded-circle p-4 d-inline-flex mb-3">
                            <i class="fas fa-users text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Komunitas</h5>
                        <p>Membangun komunitas yang saling mendukung dan memotivasi</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="bg-success rounded-circle p-4 d-inline-flex mb-3">
                            <i class="fas fa-star text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Kualitas</h5>
                        <p>Memberikan layanan dan fasilitas dengan standar kualitas tertinggi</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <div class="bg-success rounded-circle p-4 d-inline-flex mb-3">
                            <i class="fas fa-lightbulb text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Inovasi</h5>
                        <p>Terus berinovasi dalam program dan teknologi fitness terbaru</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3" 
                         class="img-fluid rounded-3 shadow" alt="Our Story">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Cerita Kami</h2>
                    <p class="mb-4">
                        Doctor Fitness dimulai dari sebuah visi sederhana: menciptakan ruang di mana setiap orang 
                        dapat mencapai potensi terbaik mereka dalam hal kesehatan dan kebugaran.
                    </p>
                    <p class="mb-4">
                        Berlokasi di Kabupaten Buol, Provinsi Sulawesi Tengah, kami telah melayani ribuan member 
                        dengan berbagai latar belakang dan tujuan fitness yang berbeda.
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="fw-bold text-success">500+</h3>
                                <p class="mb-0">Happy Members</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="fw-bold text-success">5+</h3>
                                <p class="mb-0">Tahun Pengalaman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Tim Kami</h2>
                <p class="section-subtitle">Trainer berpengalaman dan bersertifikat</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="William">
                        <h5 class="fw-bold">William</h5>
                        <p class="text-muted">Head Trainer</p>
                        <p class="small">Sertifikat Nasional & Internasional</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Rio">
                        <h5 class="fw-bold">Rio</h5>
                        <p class="text-muted">Personal Trainer</p>
                        <p class="small">Spesialis Strength Training</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="April">
                        <h5 class="fw-bold">April</h5>
                        <p class="text-muted">Yoga Instructor</p>
                        <p class="small">Certified Yoga Alliance</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?ixlib=rb-4.0.3" 
                             class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;" alt="Roni">
                        <h5 class="fw-bold">Roni</h5>
                        <p class="text-muted">Cardio Specialist</p>
                        <p class="small">HIIT & Functional Training</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection