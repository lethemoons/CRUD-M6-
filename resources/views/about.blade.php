@extends('layout')

@section('title', 'About')

@section('content')
<section class="about">
    <h2 class="about-title">About Me</h2>
    <div class="about-content">
        <!-- Foto Profil -->
        <img src="{{ asset('images/profile.JPG') }}" alt="Profile Picture">

        <!-- Teks About -->
        <div class="about-text">
            <p>
                <span class="hello">Hello!</span> my name is Adinda Syarifatul Muna, 3nd year student of Data Science
                Technology at Airlangga University. I am deeply passionate about leveraging
                data to solve real world problems through data driven approaches. With
                hands-on experience in Python, R,SQL, and machine learning, I enjoy exploring
                innovative projects and deriving actionable insights from complex datasets.
            </p>
            <p>
                Actively involved in various organizations and competitions, I have honed my
                skills in teamwork, leadership, and analytical thinking. I aspire to continue
                conducting research, developing my abilities in data exploration, machine
                learning, and data visualization, and collaborating to develop impactful
                solutions through data science.
            </p>
        </div>
    </div>
</section>
@endsection
