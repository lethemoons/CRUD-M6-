@extends('layout')

@section('title', 'Portfolio')

@section('content')
<section class="portfolio">
    <h2 class="portfolio-title">My Portfolio</h2>
    <p class="portfolio-subtitle">Documentation of my academic and project journey.</p>

    <div class="portfolio-list">
        <!-- Project 1 -->
        <div class="portfolio-row">
            <div class="portfolio-img-wrapper">
                <img src="{{ asset('images/SIC_Poster.jpg') }}" alt="Project 1">
            </div>
            <div class="portfolio-desc">
                <h3>Infografis SIC 2024</h3>
                <p>
                    Infografis tentang polusi kendaraan listrik dan transportasi di Indonesia,
                    dibuat untuk ajang kompetisi Satria Data 2024.
                </p>
            </div>
        </div>

        <!-- Project 2 -->
        <div class="portfolio-row">
            <div class="portfolio-img-wrapper">
                <img src="{{ asset('images/COMPFEST.jpg') }}" alt="Project 2">
            </div>
            <div class="portfolio-desc">
                <h3>XGBoost Classification</h3>
                <p>
                    Proyek machine learning dengan algoritma XGBoost untuk klasifikasi,
                    difokuskan pada peningkatan akurasi model.
                </p>
            </div>
        </div>

        <!-- Project 3 -->
        <div class="portfolio-row">
            <div class="portfolio-img-wrapper">
                <img src="{{ asset('images/bodymap.png') }}" alt="Project 3">
            </div>
            <div class="portfolio-desc">
                <h3>BodyMap: Healthy Lifestyle Recommender</h3>
                <p>
                    Aplikasi rekomendasi gaya hidup sehat yang mengintegrasikan
                    analisis data kesehatan pengguna untuk memberikan saran personal.
                </p>
            </div>
        </div>

        <!-- Project 4 -->
        <div class="portfolio-row">
            <div class="portfolio-img-wrapper">
                <img src="{{ asset('images/AMANJIWA.jpg') }}" alt="Project 4">
            </div>
            <div class="portfolio-desc">
                <h3>Aman Jiwa</h3>
                <p>
                    Pitch deck aplikasi kesehatan mental, dikembangkan sebagai inovasi
                    untuk menjaga kesejahteraan masyarakat pada ajang COMPFEST 16.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
