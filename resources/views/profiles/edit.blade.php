@extends('layout')

@section('content')
<section class="contact">
    <h2 class="contact-title">Edit Profile</h2>

    <div class="contact-form" style="max-width:600px; margin:auto;">
        <form action="{{ route('profiles.update', $profile->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="nama" value="{{ $profile->nama }}" required>
            <input type="email" name="email" value="{{ $profile->email }}" required>
            <input type="text" name="telepon" value="{{ $profile->telepon }}">
            <textarea name="alamat">{{ $profile->alamat }}</textarea>
            <button type="submit">Update</button>
        </form>
    </div>
</section>
@endsection
