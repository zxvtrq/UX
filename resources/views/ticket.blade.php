@extends('layouts.app')

@section('title', 'E-Ticket - TIX ID Clone')

@section('content')
<div class="container py-4" style="max-width: 400px;">
    <div class="glass-card p-4 text-center">
        <div class="mb-3">
            <i class="fas fa-check-circle fa-4x text-success"></i>
            <h3 class="fw-bold mt-2">Pembayaran Berhasil!</h3>
            <p class="text-white-50">E-Ticket sudah tersedia</p>
        </div>
        
        <div class="qr-dummy mb-3">
            <i class="fas fa-qrcode"></i>
            <div class="mt-2">
                <div style="width: 150px; height: 150px; background: repeating-linear-gradient(45deg, #000, #000 10px, #fff 10px, #fff 20px); margin: 0 auto;"></div>
            </div>
        </div>
        
        <div class="text-start">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Film</span>
                <span class="fw-bold">TUMBAL PROYEK</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Bioskop</span>
                <span class="fw-bold" id="ticketCinema"></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Jadwal</span>
                <span class="fw-bold" id="ticketDateTime"></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Kursi</span>
                <span class="fw-bold" id="ticketSeats"></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Kode Booking</span>
                <span class="fw-bold">TIX#{{ rand(100000, 999999) }}</span>
            </div>
        </div>
        
        <div class="mt-4 pt-3 border-top border-secondary">
            <div style="height: 2px; background: repeating-linear-gradient(90deg, #fff, #fff 10px, transparent 10px, transparent 20px);"></div>
            <div class="mt-3">
                <i class="fas fa-barcode fa-2x"></i>
                <p class="small mt-1">Scan barcode di loket bioskop</p>
            </div>
        </div>
        
        <a href="/" class="btn btn-primary-custom w-100 mt-4">
            <i class="fas fa-home me-2"></i> Kembali ke Home
        </a>
    </div>
</div>

<script>
    window.onload = function() {
        let seats = JSON.parse(localStorage.getItem('selectedSeats')) || ['G7'];
        let cinema = localStorage.getItem('cinema') || 'Java Supermall Semarang';
        let showTime = localStorage.getItem('showTime') || '23 May 12:20';
        
        document.getElementById('ticketCinema').innerHTML = cinema;
        document.getElementById('ticketDateTime').innerHTML = `Saturday, ${showTime}`;
        document.getElementById('ticketSeats').innerHTML = seats.join(', ');
    };
</script>
@endsection