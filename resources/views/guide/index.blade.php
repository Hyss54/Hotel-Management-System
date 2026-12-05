@extends('layouts.app')

@section('title', 'Easy User Guide')
@section('page_title', 'Easy Hotel User Guide')

@section('content')
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1d2e28 0%, #2c463d 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark mb-2">Simple Step-by-Step Guide</span>
                <h3 class="fw-bold mb-1">Welcome to Gold Plus Hotel System</h3>
                <p class="mb-0 opacity-75">
                    Written in plain, simple words so anyone—from new staff to supervisors—can learn every screen in minutes.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('user-guide.pdf') }}" class="btn btn-warning fw-bold px-4 py-2 shadow-sm">
                    <i class="fas fa-file-pdf me-2"></i>Download PDF Guide
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Jump Pills --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="small fw-bold text-uppercase text-muted mb-2">Jump to a section:</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($sections as $section)
                    <a href="#guide-section-{{ $section['number'] }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        {{ $section['number'] }}. {{ $section['title'] }}
                    </a>
                @endforeach
                <a href="#guide-cheat-sheet" class="btn btn-sm btn-outline-primary rounded-pill">
                    Quick Cheat Sheet
                </a>
            </div>
        </div>
    </div>

    {{-- Step-by-step Cards --}}
    <div class="row g-4">
        @foreach($sections as $section)
            <div class="col-12 col-lg-6" id="guide-section-{{ $section['number'] }}">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
                                style="width: 30px; height: 30px; background-color: {{ $section['color'] }}; color: #fff;">
                                {{ $section['number'] }}
                            </span>
                            <h5 class="mb-0 fw-bold">{{ $section['title'] }}</h5>
                        </div>
                        <span class="badge bg-light text-dark border">{{ $section['who'] }}</span>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <p class="text-muted mb-3">{{ $section['summary'] }}</p>
                            @if(!empty($section['screenshot']))
                                <div class="mb-3 border rounded overflow-hidden bg-light shadow-sm">
                                    <img src="{{ asset($section['screenshot']) }}"
                                        alt="{{ $section['title'] }} screenshot"
                                        class="img-fluid w-100 d-block"
                                        style="max-height: 270px; object-fit: cover; object-position: top left;">
                                    @if(!empty($section['screenshot_caption']))
                                        <div class="px-2 py-1 bg-white border-top small text-muted">
                                            <i class="fas fa-camera me-1 text-primary"></i>{{ $section['screenshot_caption'] }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                            <ol class="ps-3 mb-3">
                                @foreach($section['steps'] as $step)
                                    <li class="mb-2">{{ $step }}</li>
                                @endforeach
                            </ol>
                        </div>
                        <div class="alert alert-light border-start border-4 mb-0 py-2 px-3 small"
                            style="border-left-color: {{ $section['color'] }} !important;">
                            <strong class="text-dark"><i class="fas fa-lightbulb text-warning me-1"></i> Remember:</strong>
                            {{ $section['tip'] }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Quick Cheat Sheet --}}
    <div class="card border-0 shadow-sm mt-4" id="guide-cheat-sheet">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="fas fa-compass text-primary me-2"></i>Quick "I Want To..." Cheat Sheet</h5>
            <a href="{{ route('user-guide.pdf') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-download me-1"></i> Save as PDF
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40%;">I Want To...</th>
                            <th>Where To Click</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cheatSheet as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row['goal'] }}</td>
                                <td><span class="badge bg-light text-dark border fw-normal fs-6 text-wrap text-start">{{ $row['where'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
