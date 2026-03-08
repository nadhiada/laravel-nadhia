@extends('layouts.master')

@section('title', 'Hobby & Interest')

@section('content')
<div class="container">
    <!-- Page Header -->
    <section class="page-header fade-in">
        <h1><i class="fas fa-heart"></i> Hobby & Interest</h1>
        <p>Aktivitas yang saya nikmati di waktu luang</p>
    </section>

    <!-- Hobby Grid -->
    <section class="content fade-in">
        <div class="hobby-detailed-grid">
            @foreach($hobbies as $hobby)
            <div class="hobby-detailed-card">
                <div class="hobby-icon-large">
                    <i class="fas {{ $hobby->icon }}"></i>
                </div>
                <div class="hobby-info">
                    <h3>{{ $hobby->title }}</h3>
                    <span class="hobby-tag">{{ $hobby->tag }}</span>
                    <p>{{ $hobby->description }}</p>
                    <div class="hobby-detail">
                        <i class="fas fa-info-circle"></i>
                        <span>{{ $hobby->detail }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Time Spent -->
    <section class="content fade-in">
        <h2><i class="fas fa-clock"></i> How I Spend My Time</h2>
        <div class="time-chart">
            <div class="time-item">
                <span class="time-label">Coding & Learning</span>
                <div class="time-bar">
                    <div class="time-fill" style="width: 40%">40%</div>
                </div>
            </div>
            <div class="time-item">
                <span class="time-label">Drawing</span>
                <div class="time-bar">
                    <div class="time-fill" style="width: 15%">15%</div>
                </div>
            </div>
            <div class="time-item">
                <span class="time-label">Data Analytics</span>
                <div class="time-bar">
                    <div class="time-fill" style="width: 20%">20%</div>
                </div>
            </div>
            <div class="time-item">
                <span class="time-label">Photography</span>
                <div class="time-bar">
                    <div class="time-fill" style="width: 10%">10%</div>
                </div>
            </div>
            <div class="time-item">
                <span class="time-label">Reading & Music</span>
                <div class="time-bar">
                    <div class="time-fill" style="width: 15%">15%</div>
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
    
    /* Hobby Detailed Grid */
    .hobby-detailed-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
    }
    
    .hobby-detailed-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        display: flex;
        gap: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid rgba(139, 92, 246, 0.1);
    }
    
    .hobby-detailed-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(139, 92, 246, 0.15);
    }
    
    .hobby-icon-large {
        width: 70px;
        height: 70px;
        background: var(--gradient);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        flex-shrink: 0;
    }
    
    .hobby-info {
        flex: 1;
    }
    
    .hobby-info h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }
    
    .hobby-info p {
        color: #6B7280;
        line-height: 1.6;
        margin: 1rem 0;
    }
    
    .hobby-detail {
        background: #F3F4F6;
        padding: 1rem;
        border-radius: 10px;
        display: flex;
        gap: 0.8rem;
        align-items: flex-start;
        font-size: 0.9rem;
        color: #4B5563;
    }
    
    .hobby-detail i {
        color: var(--primary);
        margin-top: 3px;
    }
    
    /* Time Chart */
    .time-chart {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        margin-top: 2rem;
    }
    
    .time-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .time-label {
        width: 150px;
        color: #4B5563;
        font-weight: 500;
    }
    
    .time-bar {
        flex: 1;
        height: 30px;
        background: #F3F4F6;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .time-fill {
        height: 100%;
        background: var(--gradient);
        color: white;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 1rem;
        border-radius: 15px;
        animation: fillBar 1.5s ease;
    }
    
    @keyframes fillBar {
        from { width: 0; }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hobby-detailed-grid {
            grid-template-columns: 1fr;
        }
        
        .hobby-detailed-card {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .hobby-detail {
            text-align: left;
        }
        
        .time-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .time-label {
            width: auto;
        }
        
        .time-bar {
            width: 100%;
        }
    }
</style>
@endpush