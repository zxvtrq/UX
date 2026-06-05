@extends('layouts.app')

@section('title', 'Detail Film - TIX ID Clone')

@section('content')
<div class="container py-4">
    <?php
    // Data dummy film berdasarkan ID
    $movies = [
        1 => ['title' => 'SUAMIKU LUKAKU', 'genre' => 'Drama', 'age' => '17+', 'duration' => '2 jam 15 menit', 'rating' => 8.5, 'director' => 'Sharad Sharan & Viva Westi', 'synopsis' => 'Sebuah kisah tentang perjuangan seorang istri menghadapi trauma masa lalu dari pasangannya. Film ini mengangkat isu kesehatan mental dan hubungan toxic.', 'poster' => 'assets/images/poster1.jpg', 'trailer' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
        2 => ['title' => 'TUMBAL PROYEK', 'genre' => 'Horror', 'age' => 'D17+', 'duration' => '1 jam 46 menit', 'rating' => 8.4, 'director' => 'Jeropoinit', 'synopsis' => 'Sebuah proyek pembangunan mal baru berubah menjadi mimpi buruk ketika pekerja menemukan situs keramat kuno. Satu per satu pekerja mulai menghilang.', 'poster' => 'assets/images/poster2.jpg', 'trailer' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
        3 => ['title' => 'GUDANG MERICA', 'genre' => 'Action', 'age' => '13+', 'duration' => '2 jam 30 menit', 'rating' => 7.8, 'director' => 'Tiger Wong', 'synopsis' => 'Kisah petualangan sekelompok remaja yang menemukan gudang rempah kuno peninggalan Belanda dan harus melindunginya dari pemburu harta karun.', 'poster' => 'assets/images/poster3.jpg', 'trailer' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
        4 => ['title' => 'STAR WARS: THE MANDALORIAN AND GROGU', 'genre' => 'Sci-Fi', 'age' => '13+', 'duration' => '2 jam 15 menit', 'rating' => 9.0, 'director' => 'Jon Favreau', 'synopsis' => 'Petualangan Mando dan Grogu berlanjut di galaksi yang penuh bahaya. Mereka harus menyelamatkan galaksi dari ancaman baru.', 'poster' => 'assets/images/poster4.jpg', 'trailer' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
    ];
    
    $movie = $movies[$id] ?? $movies[2];
    ?>
    
    <div class="row g-4">
        <!-- Poster -->
        <div class="col-md-4">
            <div class="glass-card p-3 text-center">
                <img src="{{ asset($movie['poster']) }}" alt="{{ $movie['title'] }}" class="img-fluid rounded-3" style="max-height: 400px;" onerror="this.src='https://via.placeholder.com/300x450?text=Poster'">
                <div class="mt-3">
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i>{{ $movie['rating'] }}</span>
                        <span class="badge bg-danger"><i class="fas fa-user-shield me-1"></i>{{ $movie['age'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Info Film -->
        <div class="col-md-8">
            <div class="glass-card p-4">
                <h1 class="fw-bold mb-3">{{ $movie['title'] }}</h1>
                
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <span class="badge bg-primary p-2"><i class="fas fa-film me-1"></i> {{ $movie['genre'] }}</span>
                    <span class="badge bg-secondary p-2"><i class="fas fa-clock me-1"></i> {{ $movie['duration'] }}</span>
                    <span class="badge bg-info p-2"><i class="fas fa-video me-1"></i> 2D/IMAX</span>
                </div>
                
                <h5 class="text-primary mb-2"><i class="fas fa-user me-2"></i>Director</h5>
                <p>{{ $movie['director'] }}</p>
                
                <h5 class="text-primary mb-2 mt-3"><i class="fas fa-align-left me-2"></i>Sinopsis</h5>
                <p class="text-white-50">{{ $movie['synopsis'] }}</p>
                
                <h5 class="text-primary mb-2 mt-3"><i class="fas fa-video me-2"></i>Trailer</h5>
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden mb-4">
                    <iframe src="{{ $movie['trailer'] }}" title="Trailer" frameborder="0" allowfullscreen></iframe>
                </div>
                
                <a href="/bioskop/{{ $id }}" class="btn btn-primary-custom btn-lg w-100">
                    <i class="fas fa-chair me-2"></i> Pilih Bioskop & Jadwal
                </a>
            </div>
        </div>
    </div>
    
    <!-- Rekomendasi Film Lain -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3"><i class="fas fa-thumbs-up me-2 text-primary"></i>Film Lainnya</h4>
        <div class="row g-3">
            @foreach([2,3,4] as $recId)
            @if($recId != $id)
            <?php $recMovie = $movies[$recId]; ?>
            <div class="col-6 col-md-3">
                <div class="glass-card text-center p-2" onclick="window.location.href='/detail/{{ $recId }}'" style="cursor: pointer;">
                    <img src="{{ asset($recMovie['poster']) }}" class="img-fluid rounded-3 mb-2" style="height: 150px; width: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/150x200?text=Poster'">
                    <h6 class="mb-0 small">{{ $recMovie['title'] }}</h6>
                    <small class="text-white-50">{{ $recMovie['genre'] }}</small>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</div>
@endsection