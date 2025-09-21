@extends('layout')

@section('title', 'Home')

@section('content')
<section class="hero">
    <div class="hero-text">
        <h1>Hello!</h1>
        <h2>I'm Adinda Syarifatul Muna</h2>
        <p>Data Science Student</p>
        <p>
            A Data Science student passionate about uncovering insights from data 
            to drive informed decision-making.
        </p>
        <a class="btn" href="{{ route('portfolio') }}">My Portfolio</a>
    </div>
    <div class="hero-img">
        <img src="{{ asset('images/profile.JPG') }}" alt="Profile">
    </div>
</section>
@endsection
