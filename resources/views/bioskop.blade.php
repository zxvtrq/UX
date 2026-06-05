@extends('layouts.app')

@section('title', 'Pilih Bioskop - TIX ID Clone')

@section('content')
<div class="container py-4">
    <?php
    $movies = [
        1 => 'Suamiku Lukaku', 2 => 'Tumbal Proyek', 3 => 'Gudang Merica', 4 => 'Star Wars'
    ];
    $movieName = $movies[$id] ?? 'Tumbal Proyek';
    
    $cinemas = [
        ['id' => 1, 'name' => 'Central City XXI', 'location' => 'Jl. Pemuda No. 1, Semarang', 'price' => 45000],
        ['id' => 2, 'name' => 'Citra XXI Semarang', 'location' => 'Jl. Gajah Mada No. 88, Semarang', 'price' => 40000],
        ['id' => 3, 'name' => 'DP Mall XXI', 'location' => 'DP Mall, Lantai 3, Semarang', 'price' => 50000],
        ['id' => 4, 'name' => 'Java Supermall Cinepolis', 'location' => 'Java Supermall, Lantai 2, Semarang', 'price' => 45000],
        ['id' => 5, 'name' => 'Cinema XXI Paragon', 'location' => 'Paragon Mall, Lantai 3, Semarang', 'price' => 48000],
    ];
    
    $times = ['10:30', '12:50', '14:55', '17:00', '19:05', '21:10', '22:30'];
    ?>
    
    <div class="glass-card p-4 mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-calendar-alt me-2 text-primary"></i>{{ $movieName }}
        </h2>
        <p class="text-white-50">Pilih bioskop dan jadwal tayang favoritmu</p>
    </div>
    
    <!-- Date Picker -->
    <div class="d-flex gap-2 overflow-auto pb-3 mb-4">
        @php
        $days = ['TODAY', 'SAT', 'SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI'];
        $dates = [22, 23, 24, 25, 26, 27, 28, 29];
        @endphp
        @foreach($days as $idx => $day)
        <button class="btn btn-outline-primary rounded-pill px-3 date-btn {{ $idx == 0 ? 'active' : '' }}" onclick="selectDate(this, {{ $dates[$idx] }})">
            <div><strong>{{ $day }}</strong></div>
            <small>{{ $dates[$idx] }} May</small>
        </button>
        @endforeach
    </div>
    
    <!-- Search Cinema -->
    <div class="search-bar mb-4">
        <i class="fas fa-search me-2 text-primary"></i>
        <input type="text" placeholder="Search cinema..." id="searchCinema">
        <button onclick="filterCinemas()"><i class="fas fa-search"></i></button>
    </div>
    
    <!-- Cinema List -->
    <div id="cinemaList">
        @foreach($cinemas as $cinema)
        <div class="glass-card mb-3 p-3 cinema-item" data-name="{{ strtolower($cinema['name']) }}">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-building fa-2x text-primary"></i>
                        <div>
                            <h5 class="mb-0">{{ $cinema['name'] }}</h5>
                            <small class="text-white-50"><i class="fas fa-map-marker-alt me-1"></i>{{ $cinema['location'] }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 mt-3 mt-md-0">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(array_slice($times, 0, 5) as $time)
                        <button class="btn btn-outline-light btn-sm time-btn" onclick="selectTime('{{ $cinema['name'] }}', '{{ $time }}', {{ $cinema['price'] }})">
                            {{ $time }} <span class="badge bg-primary ms-1">2D</span>
                        </button>
                        @endforeach
                    </div>
                    <small class="text-primary d-block mt-2">Mulai dari Rp {{ number_format($cinema['price']) }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    let selectedCinema = null;
    let selectedTime = null;
    let selectedPrice = 0;
    
    function selectDate(btn, date) {
        document.querySelectorAll('.date-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }
    
    function selectTime(cinema, time, price) {
        selectedCinema = cinema;
        selectedTime = time;
        selectedPrice = price;
        
        let msg = `Pilih kursi untuk ${cinema} pukul ${time}?`;
        if (confirm(msg)) {
            window.location.href = `/kursi/{{ $id }}/${encodeURIComponent(cinema)}/${encodeURIComponent(time)}`;
        }
    }
    
    function filterCinemas() {
        let searchTerm = document.getElementById('searchCinema').value.toLowerCase();
        let items = document.getElementsByClassName('cinema-item');
        
        for (let i = 0; i < items.length; i++) {
            let name = items[i].getAttribute('data-name');
            if (name.includes(searchTerm)) {
                items[i].style.display = '';
            } else {
                items[i].style.display = 'none';
            }
        }
    }
</script>
@endsection