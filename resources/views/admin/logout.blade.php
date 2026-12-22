@extends('admin.layout')

@section('title', 'Logout')

@php
    use Illuminate\Support\Facades\Route;

    $dashboardUrl = Route::has('admin.dashboard') ? route('admin.dashboard') : '#';
    $logoutUrl    = Route::has('admin.logout') ? route('admin.logout') : '#';
    $userName     = optional(auth()->user())->name ?? (session('admin_name') ?? 'Admin / Staff');
@endphp

@push('styles')
<style>
    .cg-logout-banner {
        background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
        border: 1px solid rgba(212, 175, 55, 0.45);
        box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
        border-radius: 22px;
    }
    .cg-logout-card {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
        border: 1px solid rgba(212, 175, 55, 0.35);
        border-radius: 24px;
        box-shadow: 0 18px 40px -14px rgba(27, 15, 10, 0.14);
        overflow: hidden;
    }
    .cg-logout-top {
        background: linear-gradient(135deg, #20130D 0%, #2C1A12 100%);
        border-bottom: 2px solid #D4AF37;
        padding: 16px 24px;
    }
    .cg-logout-icon-ring {
        width: 78px;
        height: 78px;
        border-radius: 24px;
        background: rgba(220, 53, 69, 0.1);
        border: 1.5px solid rgba(220, 53, 69, 0.28);
        color: #DC3545;
        font-size: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 24px rgba(220, 53, 69, 0.12);
    }
    .cg-user-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: #FAF6F0;
        border: 1px solid #E7DAC6;
        color: #2C1A12;
        border-radius: 999px;
        padding: 6px 14px;
        font-weight: 700;
        font-size: 0.92rem;
    }
    .btn-cg-logout-confirm {
        background: linear-gradient(135deg, #E11D48 0%, #BE123C 100%);
        color: #FFFFFF;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 10px 22px;
        box-shadow: 0 10px 20px rgba(190, 18, 60, 0.24);
        transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .btn-cg-logout-confirm:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 24px rgba(190, 18, 60, 0.34);
        filter: brightness(1.04);
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    {{-- Header Banner --}}
    <div class="cg-logout-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>SESSION MANAGEMENT</span>
                </div>
                <h3 class="fw-bold mb-1 text-white">ចាកចេញពីប្រព័ន្ធ (Logout)</h3>
                <p class="mb-0 small" style="color: rgba(250, 246, 240, 0.78);">
                    បញ្ចប់ Session របស់អ្នកប្រើប្រាស់ដោយសុវត្ថិភាព មុនពេលបិទ ឬផ្លាស់ប្តូរគណនី
                </p>
            </div>

            <a href="{{ $dashboardUrl }}"
               class="btn btn-sm fw-bold rounded-3 px-3.5 py-2"
               style="background: rgba(255, 255, 255, 0.1); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                <i class="fa-solid fa-arrow-left me-1"></i> ត្រឡប់ទៅ Dashboard
            </a>
        </div>
    </div>

    {{-- Confirmation Card --}}
    <div class="row justify-content-center my-3">
        <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="cg-logout-card text-center">
                <div class="cg-logout-top d-flex justify-content-between align-items-center">
                    <span class="small fw-bold" style="color: #F3D36B;">
                        <i class="fa-solid fa-mug-hot me-1"></i> CG COFFEE ADMIN
                    </span>
                    <span class="badge rounded-pill px-3 py-1"
                          style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                        Session Security
                    </span>
                </div>

                <div class="p-4 p-md-5">
                    <div class="mb-3">
                        <span class="cg-logout-icon-ring">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </span>
                    </div>

                    <h4 class="fw-bold mb-2 text-dark">បញ្ជាក់ការចាកចេញពីប្រព័ន្ធ</h4>
                    <p class="text-muted small mb-3">
                        តើអ្នកពិតជាចង់បញ្ចប់ Session និងចាកចេញពីគណនីខាងក្រោមមែនទេ?
                    </p>

                    <div class="mb-4">
                        <span class="cg-user-pill">
                            <i class="fa-solid fa-user-shield text-warning"></i>
                            <span>{{ $userName }}</span>
                        </span>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2.5 pt-2">
                        <a href="{{ $dashboardUrl }}"
                           class="btn btn-outline-secondary rounded-3 px-4 py-2.5 fw-semibold">
                            <i class="fa-solid fa-arrow-left me-1"></i> ត្រឡប់ក្រោយ
                        </a>

                        <form action="{{ $logoutUrl }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-cg-logout-confirm">
                                <i class="fa-solid fa-right-from-bracket me-1"></i> ចាកចេញដោយសុវត្ថិភាព
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection