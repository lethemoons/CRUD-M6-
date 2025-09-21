@extends('layout')

@section('content')
<section class="profile-section">
    <h2>Daftar Profile</h2>

    <a href="{{ route('profiles.create') }}" class="btn-primary">+ Tambah Profile</a>

    <table class="profile-table">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        @foreach($profiles as $profile)
        <tr>
            <td>{{ $profile->nama }}</td>
            <td>{{ $profile->email }}</td>
            <td>{{ $profile->telepon }}</td>
            <td>{{ $profile->alamat }}</td>
            <td>
                <a href="{{ route('profiles.edit', $profile->id) }}" class="btn-primary">Edit</a>
                <form action="{{ route('profiles.destroy', $profile->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</section>
@endsection
