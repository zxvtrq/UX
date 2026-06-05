@extends('layouts.app')

@section('title', 'Pembayaran - TIX ID Clone')

@section('content')
<div class="container py-4" style="max-width: 500px;">
    <?php
    $movies = [
        1 => 'Suamiku Lukaku', 2 => 'Tumbal Proyek', 3 => 'Gudang Merica', 4 => 'Star Wars'
    ];
    ?>
    
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="/" class="text-white text-decoration-none"><i class="fas fa-arrow-left fa-2x"></i></a>
        <h2 class="fw-bold mb-0">Order Summary</h2>
    </div>
    
    <div class="glass-card p-4">
        <div class="text-center mb-3">
            <div class="alert alert-warning">
                <i class="fas fa-hourglass-half me-2"></i>
                Finish your transaction in <strong id="timer">06:00</strong>
            </div>
        </div>
        
        <div class="d-flex gap-3 mb-3 pb-3 border-bottom border-secondary">
            <i class="fas fa-film fa-2x text-primary"></i>
            <div>
                <h5 class="mb-0">TUMBAL PROYEK</h5>
                <small class="text-white-50">★ 8.4 D17+</small>
            </div>
        </div>
        
        <div class="mb-3 pb-3 border-bottom border-secondary">
            <div class="d-flex gap-3">
                <i class="fas fa-building fa-2x text-primary"></i>
                <div>
                    <p class="mb-0"><strong id="cinemaDisplay"></strong></p>
                    <small class="text-white-50">Cinepolis, Regular 2D, Cinema 03</small>
                    <p class="mb-0 mt-1" id="dateTimeDisplay"></p>
                </div>
            </div>
        </div>
        
        <h6 class="fw-bold mb-3">Transaction Details</h6>
        
        <div class="mb-2">
            <div class="d-flex justify-content-between">
                <span id="ticketCount">1 TICKETS</span>
                <span id="seatsDisplay"></span>
            </div>
            <div class="d-flex justify-content-between text-white-50 small">
                <span>REGULAR SEATS</span>
                <span id="subtotalDisplay">Rp 0</span>
            </div>
        </div>
        
        <div class="d-flex justify-content-between text-white-50 small">
            <span>CONVENIENCE FEE</span>
            <span>Rp 4.200</span>
        </div>
        
        <div class="mt-3 pt-3 border-top border-secondary">
            <div class="d-flex justify-content-between fw-bold">
                <span>ACTUAL PAY</span>
                <span id="totalPaymentDisplay" class="text-primary fs-5">Rp 0</span>
            </div>
        </div>
        
        <div class="mt-4">
            <small class="text-white-50">
                <i class="fas fa-info-circle me-1"></i>
                Purchased tickets cannot be changed/cancelled.
            </small>
        </div>
        
        <button class="btn btn-primary-custom w-100 mt-3" onclick="processPayment()">
            SELECT PAYMENT →
        </button>
    </div>
</div>

<script>
    let totalPrice = 0;
    let selectedSeats = [];
    
    window.onload = function() {
        // Ambil data dari localStorage
        selectedSeats = JSON.parse(localStorage.getItem('selectedSeats')) || ['G7'];
        totalPrice = parseInt(localStorage.getItem('totalPrice')) || 45000;
        let cinema = localStorage.getItem('cinema') || 'Java Supermall Semarang';
        let showTime = localStorage.getItem('showTime') || '23 May 12:20';
        
        document.getElementById('cinemaDisplay').innerHTML = cinema;
        document.getElementById('dateTimeDisplay').innerHTML = `Saturday, ${showTime}`;
        document.getElementById('seatsDisplay').innerHTML = selectedSeats.join(', ');
        document.getElementById('subtotalDisplay').innerHTML = `Rp ${totalPrice.toLocaleString('id-ID')}`;
        
        let totalPayment = totalPrice + 4200;
        document.getElementById('totalPaymentDisplay').innerHTML = `Rp ${totalPayment.toLocaleString('id-ID')}`;
        document.getElementById('ticketCount').innerHTML = `${selectedSeats.length} TICKETS`;
        
        // Timer 6 menit
        let timeLeft = 360;
        let timer = setInterval(function() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            document.getElementById('timer').innerHTML = `${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
            timeLeft--;
            if (timeLeft < 0) clearInterval(timer);
        }, 1000);
    };
    
    function processPayment() {
        alert('Pembayaran berhasil! Menuju halaman e-ticket.');
        window.location.href = '/ticket';
    }
</script>
@endsection