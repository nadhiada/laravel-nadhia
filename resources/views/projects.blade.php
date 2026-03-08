@extends('layouts.master')

@section('title', 'My Projects')

@section('content')
<div class="container">
    <!-- Page Header -->
    <section class="page-header fade-in">
        <h1><i class="fas fa-code-branch"></i> My Projects</h1>
        <p>Kumpulan project yang pernah saya kerjakan</p>
    </section>

    <!-- Projects Stats -->
    <section class="content fade-in">
        <div class="projects-stats">
            <div class="stat-card">
                <div class="stat-number">{{ $projects->count() }}</div>
                <div class="stat-label">Total Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $projects->where('is_winner', true)->count() }}</div>
                <div class="stat-label">Juara</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $projects->pluck('technologies')->flatten()->unique()->count() }}</div>
                <div class="stat-label">Tech Stack</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $projects->whereNotNull('github_link')->count() }}</div>
                <div class="stat-label">Open Source</div>
            </div>
        </div>
    </section>

    <!-- All Projects -->
    <section class="content fade-in">
        <h2><i class="fas fa-list"></i> Semua Projects</h2>
        <div class="projects-grid">
            @foreach($projects as $project)
            <div class="project-card @if($project->is_winner) highlight @endif">
                <div class="project-header">
                    <i class="fas {{ $project->icon }} project-icon"></i>
                    <span class="project-category @if($project->is_winner) winner @endif">
                        @if($project->is_winner)
                            {{ $project->achievement }}
                        @else
                            {{ $project->category }}
                        @endif
                    </span>
                </div>
                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
                <div class="project-tech">
                    @foreach($project->technologies as $tech)
                    <span>{{ $tech }}</span>
                    @endforeach
                </div>
                <div class="project-links">
                    @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank"><i class="fab fa-github"></i> Code</a>
                    @endif
                    
                    @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" target="_blank"><i class="fas fa-external-link-alt"></i> Demo</a>
                    @endif
                    
                    @if($project->youtube_link)
                    <a href="{{ $project->youtube_link }}" target="_blank"><i class="fab fa-youtube"></i> Video</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Projects by Category -->
    @foreach($groupedProjects as $category => $categoryProjects)
        @if($categoryProjects->count() > 0)
        <section class="content fade-in">
            <h2><i class="fas fa-folder"></i> {{ $category }}</h2>
            <div class="projects-grid">
                @foreach($categoryProjects as $project)
                <div class="project-card">
                    <div class="project-header">
                        <i class="fas {{ $project->icon }} project-icon"></i>
                        <span class="project-category">{{ $project->category }}</span>
                    </div>
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                    <div class="project-tech">
                        @foreach($project->technologies as $tech)
                        <span>{{ $tech }}</span>
                        @endforeach
                    </div>
                    <div class="project-links">
                        @if($project->github_link)
                        <a href="{{ $project->github_link }}" target="_blank"><i class="fab fa-github"></i> Code</a>
                        @endif
                        
                        @if($project->demo_link)
                        <a href="{{ $project->demo_link }}" target="_blank"><i class="fas fa-external-link-alt"></i> Demo</a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    @endforeach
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
    
    /* Projects Stats */
    .projects-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }
    
    .projects-stats .stat-card {
        text-align: center;
        padding: 2rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .projects-stats .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(139, 92, 246, 0.15);
    }
    
    .projects-stats .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }
    
    .projects-stats .stat-label {
        color: #6B7280;
        font-size: 0.95rem;
    }
    
    /* Projects Grid */
    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    @media (max-width: 768px) {
        .projects-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 480px) {
        .projects-stats {
            grid-template-columns: 1fr;
        }
        
        .projects-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush