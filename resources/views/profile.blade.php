@extends('layouts.app')

@section('title', 'Profil Saya - TIX ID Clone')

@section('content')
<div class="container py-4" style="max-width: 500px;">
    <!-- Profile Header -->
    <div class="glass-card p-4 text-center mb-4">
        <div class="mb-3">
            <i class="fas fa-user-circle fa-5x text-primary"></i>
        </div>
        <h3 class="fw-bold">Budi Santoso</h3>
        <p class="text-white-50">budi.santoso@email.com</p>
        <span class="badge bg-primary">Member since 2024</span>
    </div>
    
    <!-- Menu Settings -->
    <div class="glass-card p-3 mb-3">
        <div class="d-flex align-items-center gap-3 p-2">
            <i class="fas fa-ticket-alt fa-2x text-primary"></i>
            <div class="flex-grow-1">
                <h6 class="mb-0">Riwayat Tiket</h6>
                <small class="text-white-50">Lihat tiket yang sudah dibeli</small>
            </div>
            <i class="fas fa-chevron-right text-white-50"></i>
        </div>
    </div>
    
    <!-- Ticket History -->
    <div class="glass-card p-3 mb-3">
        <h6 class="fw-bold mb-3"><i class="fas fa-history me-2 text-primary"></i>Riwayat Pemesanan</h6>
        <div class="border-bottom border-secondary pb-2 mb-2">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>TUMBAL PROYEK</strong>
                    <div class="small text-white-50">23 May 2026, 12:20</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-success">Used</span>
                    <div class="small">Kursi: G7</div>
                </div>
            </div>
        </div>
        <div class="border-bottom border-secondary pb-2 mb-2">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>SUAMIKU LUKAKU</strong>
                    <div class="small text-white-50">15 May 2026, 19:30</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-secondary">Expired</span>
                    <div class="small">Kursi: D2, D3</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Settings Menu -->
    <div class="glass-card p-2">
        <div class="d-flex align-items-center gap-3 p-2">
            <i class="fas fa-bell fa-2x text-primary"></i>
            <div class="flex-grow-1">
                <h6 class="mb-0">Notifikasi</h6>
                <small class="text-white-50">Atur preferensi notifikasi</small>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" checked>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3 p-2">
            <i class="fas fa-shield-alt fa-2x text-primary"></i>
            <div class="flex-grow-1">
                <h6 class="mb-0">Privasi & Keamanan</h6>
                <small class="text-white-50">Kelola data pribadi</small>
            </div>
            <i class="fas fa-chevron-right text-white-50"></i>
        </div>
        <div class="d-flex align-items-center gap-3 p-2">
            <i class="fas fa-question-circle fa-2x text-primary"></i>
            <div class="flex-grow-1">
                <h6 class="mb-0">Pusat Bantuan</h6>
                <small class="text-white-50">FAQ dan dukungan</small>
            </div>
            <i class="fas fa-chevron-right text-white-50"></i>
        </div>
        <div class="d-flex align-items-center gap-3 p-2">
            <i class="fas fa-sign-out-alt fa-2x text-danger"></i>
            <div class="flex-grow-1">
                <h6 class="mb-0 text-danger">Keluar</h6>
                <small class="text-white-50">Keluar dari akun</small>
            </div>
            <i class="fas fa-chevron-right text-white-50"></i>
        </div>
    </div>
    
    <!-- App Version -->
    <div class="text-center mt-4">
        <small class="text-white-50">TIX ID Clone v1.0.0</small>
    </div>
</div>
@endsection