@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="section about-section">
    <div class="container about-content">
        <div class="about-text">
            <h1>NEXT <span class="highlight">GARDA MUDA</span></h1>

            <div class="about-paragraphs">
                <div class="about-block about-block--lead">
                    <p>
                        <strong>NEXT <span class="highlight">GARDA MUDA</span></strong> merupakan wadah para pemuda/i berbentuk organisasi yang mengutamakan kepentingan sosial kemasyarakatan dan budaya di lingkungan Cluster Gardenia - Perumahan Legok Permai.
                    </p>
                </div>

                <div class="about-block">
                    <p>
                        <strong>NEXT <span class="highlight">GARDA MUDA</span></strong> memiliki visi untuk berkembang dengan semangat kebersamaan, peduli terhadap lingkungan, serta mengedepankan kreativitas dan inteligensi berkualitas dari pemuda/i di lingkungan Cluster Gardenia - Perumahan Legok Permai.
                    </p>
                </div>

                <div class="about-block">
                    <p>
                        <strong>NEXT <span class="highlight">GARDA MUDA</span></strong> memiliki misi untuk membawa pemuda/i di lingkungan Cluster Gardenia - Perumahan Legok Permai agar memiliki pengalaman dan wawasan berkehidupan sosial yang positif serta bermanfaat untuk masa depan.
                    </p>
                </div>
            </div>

            <div class="about-actions">
                <a href="{{ route('organisasi.index') }}" class="btn">
                    Lihat Kegiatan Kami <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="about-image">
            <img
                src="{{ Vite::asset('resources/images/karang-taruna.jpg') }}"
                alt="Dokumentasi Karang Taruna Gardenia"
                class="profile-photo"
            >
        </div>
    </div>
</section>
@endsection