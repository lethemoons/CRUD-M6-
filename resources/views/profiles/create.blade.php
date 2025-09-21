@extends('layout')

@section('content')
<section class="contact">
    <h2 class="contact-title">Tambah Profile</h2>

    <div class="contact-form" style="max-width:600px; margin:auto;">
        <form action="{{ route('profiles.store') }}" method="POST">
            @csrf
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="telepon" placeholder="No Telepon">
            <textarea name="alamat" placeholder="Alamat"></textarea>
            <button type="submit">Simpan</button>
        </form>
    </div>
</section>
@endsection
