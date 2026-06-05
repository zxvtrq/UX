@extends('layouts.app')

@section('title', 'Pilih Kursi - TIX ID Clone')

@section('content')
<div class="container py-4">
    <?php
    // Simulasi kursi yang sudah terisi (array nomor kursi)
    $occupiedSeats = ['D4', 'D5', 'E3', 'E4', 'F5', 'F6', 'G2', 'G3'];
    ?>
    
    <!-- Info Bioskop -->
    <div class="glass-card p-3 mb-4 text-center">
        <h5 class="mb-1">{{ $bioskop }}</h5>
        <p class="mb-0 text-white-50">{{ $jam }} | Regular 2D</p>
        <small class="text-primary">Film ID: {{ $filmId }}</small>
    </div>
    
    <!-- Layar -->
    <div class="screen text-center mb-4">
        <i class="fas fa-tv me-2"></i> CINEMA SCREEN HERE
    </div>
    
    <!-- Pilihan Kursi -->
    <div class="seat-grid">
        <?php
        $rows = ['D', 'E', 'F', 'G', 'H'];
        $numbers = [1,2,3,4,5,6,7,8,9];
        
        foreach($rows as $row) {
            foreach($numbers as $num) {
                $seat = $row . $num;
                $isOccupied = in_array($seat, $occupiedSeats);
                $seatClass = $isOccupied ? 'unavailable' : 'available';
                $seatStatus = $isOccupied ? 'Terisi' : 'Tersedia';
                ?>
                <div class="seat <?php echo $seatClass; ?>" data-seat="<?php echo $seat; ?>" data-price="45000" onclick="selectSeat(this)">
                    <?php echo $seat; ?>
                </div>
                <?php
            }
        }
        ?>
    </div>
    
    <!-- Legend -->
    <div class="d-flex justify-content-center gap-4 mt-4">
        <div class="d-flex align-items-center gap-2">
            <div class="seat available" style="width: 25px; height: 25px;"></div>
            <span>Tersedia</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="seat selected" style="width: 25px; height: 25px;"></div>
            <span>Dipilih</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="seat unavailable" style="width: 25px; height: 25px;"></div>
            <span>Terisi</span>
        </div>
    </div>
    
    <!-- Summary -->
    <div class="glass-card p-3 mt-4">
        <div class="row align-items-center">
            <div class="col-6">
                <p class="mb-0 text-white-50">TOTAL PRICE</p>
                <h3 class="fw-bold text-primary" id="totalPrice">Rp 0</h3>
            </div>
            <div class="col-6">
                <p class="mb-0 text-white-50">SEATS</p>
                <p id="selectedSeats" class="mb-0">No seat selected</p>
            </div>
            <div class="col-12 mt-3">
                <button class="btn btn-primary-custom w-100" id="continueBtn" onclick="proceedToPayment()" disabled>
                    CONTINUE →
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let selectedSeatsList = [];
    const seatPrice = 45000;
    
    function selectSeat(element) {
        if (element.classList.contains('unavailable')) return;
        
        let seat = element.getAttribute('data-seat');
        
        if (element.classList.contains('selected')) {
            element.classList.remove('selected');
            element.classList.add('available');
            selectedSeatsList = selectedSeatsList.filter(s => s !== seat);
        } else {
            element.classList.remove('available');
            element.classList.add('selected');
            selectedSeatsList.push(seat);
        }
        
        updateSummary();
    }
    
    function updateSummary() {
        let total = selectedSeatsList.length * seatPrice;
        document.getElementById('totalPrice').innerHTML = `Rp ${total.toLocaleString('id-ID')}`;
        
        let seatsDisplay = selectedSeatsList.length > 0 ? selectedSeatsList.join(', ') : 'No seat selected';
        document.getElementById('selectedSeats').innerHTML = seatsDisplay;
        
        let continueBtn = document.getElementById('continueBtn');
        continueBtn.disabled = selectedSeatsList.length === 0;
    }
    
    function proceedToPayment() {
        if (selectedSeatsList.length === 0) {
            alert('Silakan pilih kursi terlebih dahulu!');
            return;
        }
        
        // Simpan data ke localStorage untuk digunakan di halaman pembayaran
        localStorage.setItem('selectedSeats', JSON.stringify(selectedSeatsList));
        localStorage.setItem('totalPrice', selectedSeatsList.length * seatPrice);
        localStorage.setItem('cinema', '{{ $bioskop }}');
        localStorage.setItem('showTime', '{{ $jam }}');
        localStorage.setItem('filmId', '{{ $filmId }}');
        
        window.location.href = '/pembayaran-simulasi';
    }
</script>
@endsection