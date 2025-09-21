@extends('layout')

@section('title', 'CV')

@section('content')
<div class="header text-center">
    <!-- CV Section -->
    <section class="cv">
        <h2>My Curriculum Vitae</h2>

        <!-- Menampilkan PDF -->
        <div style="display: flex; justify-content: center;">
            <iframe 
                src="{{ asset('cv/cv.pdf') }}#toolbar=0&navpanes=0&scrollbar=1&zoom=100" 
                class="cv-frame">
            </iframe>

        </div>
    </section>
</div>
@endsection
