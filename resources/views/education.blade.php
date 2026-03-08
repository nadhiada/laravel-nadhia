@extends('layouts.master')

@section('title', 'Education')

@section('content')
<div class="container">
    <!-- Page Header -->
    <section class="page-header fade-in">
        <h1><i class="fas fa-graduation-cap"></i> Education Journey</h1>
        <p>Perjalanan pendidikan saya dari SD hingga kuliah</p>
    </section>

    <!-- Education Cards - Rata Kiri -->
    <section class="content fade-in">
        <div class="education-timeline">
            
            <!-- SD -->
            <div class="education-card">
                <div class="edu-year-badge">2012-2018</div>
                <div class="edu-content">
                    <h3><i class="fas fa-school"></i> SD - SDN Sukorejo</h3>
                    <p class="edu-desc">Sekolah Dasar Negeri Sukorejo, Lamongan</p>
                    
                    <div class="edu-details">
                        <div class="edu-activities">
                            <h4><i class="fas fa-star"></i> Kegiatan</h4>
                            <ul>
                                <li>Pramuka</li>
                                <li>Lomba Cerdas Cermat</li>
                            </ul>
                        </div>
                        
                        <div class="edu-achievements">
                            <h4><i class="fas fa-trophy"></i> Prestasi</h4>
                            <ul>
                                <li>Rank 1 Kelas 1-6 SD</li>
                                <li>Juara 1 Cerdas Cermat Agama Tingkat Kecamatan</li>
                                <li>Juara 2 Olimpiade Matematika Tingkat Kecamatan</li>
                                <li>Juara Harapan 1 Cerdas Cermat Agama Tingkat Kabupaten</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SMP -->
            <div class="education-card">
                <div class="edu-year-badge">2018-2021</div>
                <div class="edu-content">
                    <h3><i class="fas fa-building"></i> SMP - SMPN 1 Turi</h3>
                    <p class="edu-desc">SMP Negeri 1 Turi, Lamongan</p>
                    
                    <div class="edu-details">
                        <div class="edu-activities">
                            <h4><i class="fas fa-star"></i> Kegiatan</h4>
                            <ul>
                                <li>OSIS</li>
                                <li>Pramuka</li>
                                <li>Drumband</li>
                            </ul>
                        </div>
                        
                        <div class="edu-achievements">
                            <h4><i class="fas fa-trophy"></i> Prestasi</h4>
                            <ul>
                                <li>Rank 1 Seangkatan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SMA -->
            <div class="education-card">
                <div class="edu-year-badge">2021-2024</div>
                <div class="edu-content">
                    <h3><i class="fas fa-university"></i> SMA - SMAN 1 Lamongan</h3>
                    <p class="edu-desc">SMA Negeri 1 Lamongan, Jurusan IPA</p>
                    
                    <div class="edu-details">
                        <div class="edu-activities">
                            <h4><i class="fas fa-star"></i> Kegiatan</h4>
                            <ul>
                                <li>Paskibra</li>
                                <li>English Club</li>
                                <li>KSN</li>
                            </ul>
                        </div>
                        
                        <div class="edu-achievements">
                            <h4><i class="fas fa-trophy"></i> Prestasi</h4>
                            <ul>
                                <li>Juara 1 Olimpiade Matematika</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- D3 TI -->
            <div class="education-card">
                <div class="edu-year-badge">2024-Sekarang</div>
                <div class="edu-content">
                    <h3><i class="fas fa-laptop-code"></i> D3 TI - PENS Surabaya</h3>
                    <p class="edu-desc">Politeknik Elektronika Negeri Surabaya, D3 Teknik Informatika</p>
                    
                    <div class="edu-details">
                        <div class="edu-activities">
                            <h4><i class="fas fa-star"></i> Kegiatan</h4>
                            <ul>
                                <li>Pemandu LKMM</li>
                                <li>Komunitas Robotic</li>
                            </ul>
                        </div>
                        
                        <div class="edu-achievements">
                            <h4><i class="fas fa-trophy"></i> Prestasi</h4>
                            <ul>
                                <li>Juara 1 Web Design E-CODE 2025</li>
                                <li>Juara 1 KMIPN VII 2025</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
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
    
    /* Education Timeline - Rata Kiri */
    .education-timeline {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }
    
    .education-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        border-left: 5px solid var(--primary);
    }
    
    .education-card:hover {
        transform: translateX(10px);
        box-shadow: 0 15px 30px rgba(139, 92, 246, 0.15);
    }
    
    .edu-year-badge {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        background: var(--gradient);
        color: white;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 1rem;
    }
    
    .edu-content h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }
    
    .edu-content h3 i {
        color: var(--primary);
        margin-right: 0.5rem;
    }
    
    .edu-desc {
        color: #6B7280;
        margin-bottom: 1.5rem;
        font-size: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px dashed #e5e7eb;
    }
    
    .edu-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }
    
    .edu-activities h4,
    .edu-achievements h4 {
        font-size: 1.1rem;
        margin-bottom: 1rem;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .edu-activities h4 i {
        color: #FBBF24;
    }
    
    .edu-achievements h4 i {
        color: #F59E0B;
    }
    
    .edu-details ul {
        list-style: none;
    }
    
    .edu-details ul li {
        color: #4B5563;
        margin-bottom: 0.5rem;
        padding-left: 1.5rem;
        position: relative;
    }
    
    .edu-details ul li::before {
        content: '•';
        color: var(--primary);
        position: absolute;
        left: 0;
        font-weight: bold;
        font-size: 1.2rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edu-details {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .education-card {
            padding: 1.5rem;
        }
        
        .edu-content h3 {
            font-size: 1.3rem;
        }
    }
</style>
@endpush