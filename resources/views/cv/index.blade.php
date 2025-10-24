@extends('layouts.cv')

@section('cv-content')
    @php
        $personalInfo = [
            'name' => 'Mathius Ronald Kuncoro Jati',
            'title' => 'Mahasiswa Universitas Teknologi Yogyakarta',
            'email' => 'mathiusjati19@gmail.com',
            'phone' => '081227682833',
            'address' => 'Jl. Persandian, Purwoharjo, Samigaluh, Kulon Progo, DIY',
            'photo' => '/images/mathius-profile.jpg'
        ];
    @endphp

    <!-- Hero Section -->
    <div class="hero-section">
        <x-header 
            title="Curriculum Vitae" 
            subtitle="Mahasiswa Aktif Sistem Informasi"
            icon="fas fa-user-graduate"
        />
    </div>

    <!-- Personal Data Section -->
    @include('cv.personal-data')

    <!-- Education Section -->
    @include('cv.education')

    <!-- Skills Section -->
    @include('cv.skills')

    <!-- Organization & Achievement Section -->
    <x-section title="Pengalaman Organisasi" icon="fas fa-trophy" id="achievements">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="achievement-content">
                        <h5 class="mb-2">Organisasi OSIS SMA</h5>
                        <p class="text-muted mb-2">Anggota Aktif Divisi Keamanan</p>
                        <span class="text-primary fw-bold">2021 - 2022</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <div class="achievement-content">
                        <h5 class="mb-2"> Organisasi Pramuka SMA</h5>
                        <p class="text-muted mb-2">Anggota Aktif Divisi Kesehatan</p>
                        <span class="text-primary fw-bold">2022-2023</span>
                    </div>
                </div>
            </div>
        </div>
    </x-section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth scroll untuk navigasi
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Animation on scroll untuk progress bars
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate skill progress bars
                const progressBars = entry.target.querySelectorAll('.skill-progress, .language-progress');
                progressBars.forEach(bar => {
                    const width = bar.style.width;
                    bar.style.width = '0%';
                    setTimeout(() => {
                        bar.style.width = width;
                    }, 300);
                });
                
                // Animate sections
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.cv-section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });

    // Animate progress bars on load
    document.addEventListener('DOMContentLoaded', function() {
        const progressBars = document.querySelectorAll('.skill-progress, .language-progress');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 500);
        });
    });
</script>
@endpush