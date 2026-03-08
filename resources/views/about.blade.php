@extends('layouts.master')

@section('title', 'About Me')

@section('content')
<div class="container">
    <!-- Profile Section -->
    <section class="profile fade-in">
        <div class="profile-img-wrapper">
            <img src="{{ asset('img/myphoto.jpg') }}" alt="Profile Picture">
            <div class="status-badge">
                <i class="fas fa-circle"></i> Student
            </div>
        </div>
        <div class="profile-info">
            <h1><span class="nama">{{ $profile->name }}</span> <span class="lengkap">Dewi Artifasari</span></h1>
            <p class="tagline">{{ $profile->title }}</p>
            <p class="bio">{{ $profile->bio }}</p>
            
            <!-- BAGIAN INI DIHAPUS (personal-details) -->
            
            <div class="social-links">
                <a href="{{ $profile->social_links['instagram'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="mailto:{{ $profile->email }}"><i class="fas fa-envelope"></i></a>
                <a href="{{ $profile->social_links['youtube'] }}" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="{{ $profile->social_links['github'] }}" target="_blank"><i class="fab fa-github"></i></a>
                <a href="{{ $profile->social_links['linkedin'] }}" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </section>

    <!-- BAGIAN INI DIHAPUS (Bio Panjang) -->

    <!-- Quick Stats -->
    <section class="content fade-in">
        <h2><i class="fas fa-chart-bar"></i> Quick Stats</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">7+</div>
                <div class="stat-label">Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">2</div>
                <div class="stat-label">Juara Lomba</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4</div>
                <div class="stat-label">Skills</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">∞</div>
                <div class="stat-label">Semangat Belajar</div>
            </div>
        </div>
    </section>
</div>
@endsection