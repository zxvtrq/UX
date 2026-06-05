@extends('layouts.app')

@section('title', 'Home - TIX ID Clone')

@section('content')
<div class="container py-4">
    <!-- Banner Promo -->
    <div class="hero-banner text-center">
        <h1 class="display-4 fw-bold">SUAMIKU LUKAKU</h1>
        <p class="lead">A FILM BY SHARAD SHARAN & VIVA WESHI</p>         
        <div class="alert alert-dark bg-opacity-50 border-0 d-inline-block mx-auto">
            <i class="fas fa-ticket-alt me-2"></i>
            UNTUK KALIAN YANG PERNAH TRAUMA KARENA PASANGAN, HARI INI CUKUP BAYAR 10.000
        </div>
        <div class="mt-3">
            <span class="badge bg-warning text-dark me-2">PERIODE: 22-26 MEI 2026</span>
            <span class="badge bg-info">PENAYANGAN: 27 MEI 2026</span>
        </div>
        <a href="/detail/1" class="btn btn-primary-custom mt-4">
            <i class="fas fa-ticket-alt me-2"></i>Beli Tiket Sekarang
        </a>
    </div>

    <!-- Search Bar -->
    <div class="search-bar my-4">
        <i class="fas fa-search me-2 text-primary"></i>
        <input type="text" placeholder="Cari film, bioskop, atau lokasi..." id="searchInput">
        <button onclick="searchMovie()">
            <i class="fas fa-arrow-right"></i>
        </button>
    </div>

    <!-- Now Showing Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="fas fa-play-circle me-2 text-primary"></i>NOW SHOWING IN CINEMAS
        </h2>
        <a href="#" class="text-primary text-decoration-none">Lihat Semua →</a>
    </div>

    <!-- Movie Grid -->
    <div class="row g-4" id="movieGrid">
        <?php
        $movies = [
            ['id' => 1, 'title' => 'SUAMIKU LUKAKU', 'year' => '2026', 'genre' => 'Drama', 'age' => '17+', 'duration' => '2h 15m', 'rating' => 8.5, 'poster' => 'assets/images/poster1.jpg'],
            ['id' => 2, 'title' => 'TUMBAL PROYEK', 'year' => '2026', 'genre' => 'Horror', 'age' => 'D17+', 'duration' => '1h 46m', 'rating' => 8.4, 'poster' => 'assets/images/poster2.jpg'],
            ['id' => 3, 'title' => 'GUDANG MERICA', 'year' => '2026', 'genre' => 'Action', 'age' => '13+', 'duration' => '2h 30m', 'rating' => 7.8, 'poster' => 'assets/images/poster3.jpg'],
            ['id' => 4, 'title' => 'STAR WARS: THE MANDALORIAN AND GROGU', 'year' => '2026', 'genre' => 'Sci-Fi', 'age' => '13+', 'duration' => '2h 15m', 'rating' => 9.0, 'poster' => 'assets/images/poster4.jpg'],
            ['id' => 5, 'title' => 'KHODA', 'year' => '2026', 'genre' => 'Thriller', 'age' => '17+', 'duration' => '2h', 'rating' => 8.2, 'poster' => 'assets/images/poster5.jpg'],
            ['id' => 6, 'title' => 'KUCING HITAM', 'year' => '2026', 'genre' => 'Horror', 'age' => '17+', 'duration' => '1h 50m', 'rating' => 7.5, 'poster' => 'assets/images/poster6.jpg'],
        ];
        ?>
        @foreach($movies as $movie)
        <div class="col-md-4 col-lg-3 movie-item" data-title="{{ strtolower($movie['title']) }}">
            <div class="movie-card glass-card" onclick="goToDetail({{ $movie['id'] }})">
                <img src="{{ asset($movie['poster']) }}" alt="{{ $movie['title'] }}" onerror="this.src='https://via.placeholder.com/300x400?text=Poster'">
                <div class="movie-info">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="movie-title">{{ $movie['title'] }}</h5>
                        <span class="badge bg-primary">{{ $movie['age'] }}</span>
                    </div>
                    <p class="movie-year mb-2">
                        <i class="far fa-calendar-alt me-1"></i>{{ $movie['year'] }} 
                        | <i class="fas fa-star text-warning"></i> {{ $movie['rating'] }}
                    </p>
                    <p class="small text-white-50">
                        <i class="fas fa-film me-1"></i>{{ $movie['genre'] }} 
                        | <i class="fas fa-clock me-1"></i>{{ $movie['duration'] }}
                    </p>
                    <button class="btn btn-primary-custom btn-sm w-100 mt-2" onclick="event.stopPropagation(); goToDetail({{ $movie['id'] }})">
                        <i class="fas fa-ticket-alt me-1"></i>Beli Tiket
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- TIX EVENTS Section -->
    <div class="mt-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-calendar-star me-2 text-primary"></i>TIX EVENTS
        </h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="glass-card p-3">
                    <div class="row g-3 align-items-center">
                        <div class="col-4">
                            <img src="{{ asset('assets/images/balinale.jpg') }}" class="img-fluid rounded-3" alt="Balinale" onerror="this.src='https://via.placeholder.com/200x200?text=Event'">
                        </div>
                        <div class="col-8">
                            <h5>Balinale - Bali International Film Festival</h5>
                            <p class="text-white-50 small">Icon Bali Mall & Cinema...</p>
                            <p class="fw-bold text-primary">Start From Rp 50.000</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Beli Tiket →</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-3">
                    <div class="row g-3 align-items-center">
                        <div class="col-4">
                            <img src="{{ asset('assets/images/gaiafest.jpg') }}" class="img-fluid rounded-3" alt="Gaia Music Festival" onerror="this.src='https://via.placeholder.com/200x200?text=Event'">
                        </div>
                        <div class="col-8">
                            <h5>Gaia Music Festival 2026</h5>
                            <p class="text-white-50 small">The Gaia Hotel Bandung</p>
                            <p class="fw-bold text-primary">Start From Rp 400.000</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Beli Tiket →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- News Section -->
    <div class="mt-5">
        <h2 class="fw-bold mb-4">
            <i class="fas fa-newspaper me-2 text-primary"></i>NEWS & UPDATES
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-3">
                    <h6>Yang Lain Boleh Hilang Asal Kau Jangan</h6>
                    <p class="text-white-50 small"><i class="far fa-calendar me-1"></i>Friday, 22 May 2026</p>
                    <p class="small">Kesha (Yasmin Napper) mahasiswi tingkat akhir sekolah film punya seorang ibu...</p>
                    <a href="#" class="text-primary small">Baca Selengkapnya →</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-3">
                    <h6>Viral, Kisah 'Keluarga Suami Adalah Hama'</h6>
                    <p class="text-white-50 small"><i class="far fa-calendar me-1"></i>Thursday, 21 May 2026</p>
                    <p class="small">Disutradarai oleh sutradara Anggy Umbara, film 'Keluarga Suami Adalah Hama'...</p>
                    <a href="#" class="text-primary small">Baca Selengkapnya →</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-3">
                    <h6>Penikmat Horor? Film 402 Rumah Sakit Angker Korea</h6>
                    <p class="text-white-50 small"><i class="far fa-calendar me-1"></i>Tuesday, 19 May 2026</p>
                    <p class="small">Apa jadinya kalau ambisi berburu konten mistis justru menjadi petaka...</p>
                    <a href="#" class="text-primary small">Baca Selengkapnya →</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function goToDetail(movieId) {
        window.location.href = '/detail/' + movieId;
    }
    
    function searchMovie() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let items = document.getElementsByClassName('movie-item');
        
        for (let i = 0; i < items.length; i++) {
            let title = items[i].getAttribute('data-title');
            if (title.includes(input)) {
                items[i].style.display = '';
            } else {
                items[i].style.display = 'none';
            }
        }
    }
</script>
@endsection