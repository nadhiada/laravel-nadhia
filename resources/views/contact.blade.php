@extends('layouts.master')

@section('title', 'Contact Me')

@section('content')
<div class="container">
    <!-- Page Header -->
    <section class="page-header fade-in">
        <h1><i class="fas fa-paper-plane"></i> Contact Me</h1>
        <p>Hubungi saya untuk diskusi, kolaborasi, atau sekedar ngobrol</p>
    </section>

    <!-- Contact Section -->
    <section class="content fade-in">
        <div class="contact-container">
            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Let's Connect!</h3>
                <p>Saya selalu terbuka untuk diskusi, kolaborasi, atau sekedar ngobrol santai. Jangan ragu untuk menghubungi saya melalui salah satu kontak di bawah ini atau kirim pesan langsung melalui form.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>{{ $profile->address }}</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>{{ $profile->email }}</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telepon</h4>
                            <p>{{ $profile->phone }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-social">
                    <h4>Social Media</h4>
                    <div class="social-links">
                        <a href="{{ $profile->social_links['instagram'] }}" target="_blank" class="social-icon instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="{{ $profile->social_links['youtube'] }}" target="_blank" class="social-icon youtube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="{{ $profile->social_links['github'] }}" target="_blank" class="social-icon github">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="{{ $profile->social_links['linkedin'] }}" target="_blank" class="social-icon linkedin">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h3>Kirim Pesan</h3>
                <form class="contact-form" method="POST" action="{{ url('/contact/send') }}">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Nama Lengkap" required>
                        <i class="fas fa-user"></i>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="Subjek" required>
                        <i class="fas fa-tag"></i>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" rows="5" placeholder="Pesan" required></textarea>
                        <i class="fas fa-comment"></i>
                    </div>
                    
                    <button type="submit" class="send-btn">
                        <span>Kirim Pesan</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Map Section (Optional) -->
    <section class="content fade-in">
        <h2><i class="fas fa-map"></i> Lokasi Saya</h2>
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126646.21982288754!2d106.77489125!3d-6.2297283!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945b34bbd%3A0x5371bf0fdad786a2!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .page-header {
        text-align: center;
        margin: 2rem 0 3rem;
    }
    
    .page-header h1 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 0.5rem;
    }
    
    .page-header h1 i {
        color: var(--primary);
    }
    
    .page-header p {
        color: #6B7280;
        font-size: 1.1rem;
    }
    
    .contact-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
    }
    
    /* Contact Info */
    .contact-info h3 {
        font-size: 1.8rem;
        color: var(--dark);
        margin-bottom: 1rem;
    }
    
    .contact-info > p {
        color: #6B7280;
        margin-bottom: 2rem;
        line-height: 1.8;
    }
    
    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .contact-item {
        display: flex;
        gap: 1rem;
        padding: 1.2rem;
        background: #F3F4F6;
        border-radius: 15px;
        transition: all 0.3s ease;
    }
    
    .contact-item:hover {
        background: var(--gradient);
        color: white;
        transform: translateX(10px);
    }
    
    .contact-item:hover h4,
    .contact-item:hover p,
    .contact-item:hover i {
        color: white;
    }
    
    .contact-item i {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .contact-item h4 {
        font-size: 1.1rem;
        color: var(--dark);
        margin-bottom: 0.3rem;
    }
    
    .contact-item p {
        color: #6B7280;
    }
    
    /* Social Media */
    .contact-social h4 {
        font-size: 1.2rem;
        color: var(--dark);
        margin-bottom: 1rem;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
    }
    
    .social-icon {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        transition: all 0.3s ease;
    }
    
    .social-icon.instagram { background: linear-gradient(45deg, #F58529, #DD2A7B, #8134AF, #515BD4); }
    .social-icon.youtube { background: #FF0000; }
    .social-icon.github { background: #333; }
    .social-icon.linkedin { background: #0077B5; }
    
    .social-icon:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    /* Contact Form */
    .contact-form-wrapper {
        background: #F3F4F6;
        padding: 2.5rem;
        border-radius: 25px;
    }
    
    .contact-form-wrapper h3 {
        font-size: 1.8rem;
        color: var(--dark);
        margin-bottom: 2rem;
    }
    
    .form-group {
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid transparent;
        border-radius: 12px;
        font-family: inherit;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
    }
    
    .form-group i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9CA3AF;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }
    
    .form-group textarea ~ i {
        top: 1.5rem;
        transform: none;
    }
    
    .form-group input:focus ~ i,
    .form-group textarea:focus ~ i {
        color: var(--primary);
    }
    
    .send-btn {
        width: 100%;
        padding: 1rem;
        background: var(--gradient);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.8rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .send-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(139, 92, 246, 0.4);
    }
    
    .send-btn i {
        transition: transform 0.3s ease;
    }
    
    .send-btn:hover i {
        transform: translateX(5px);
    }
    
    /* Map Container */
    .map-container {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-top: 2rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .contact-container {
            grid-template-columns: 1fr;
        }
        
        .contact-item {
            padding: 1rem;
        }
        
        .social-links {
            flex-wrap: wrap;
        }
    }
</style>
@endpush