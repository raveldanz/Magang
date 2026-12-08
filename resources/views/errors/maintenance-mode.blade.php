@extends('errors.minimal')

@section('code', '503')
@section('title', 'Sistem Sedang Dalam Pemeliharaan')
@section('message')
{!! nl2br(e($message)) !!}
@endsection

@section('actions')
    <button type="button" class="tombol utama" onclick="location.reload()">Muat Ulang Halaman</button>
    @if ($guest)
        <a href="{{ route('login') }}" class="tombol kedua">Masuk sebagai Super Admin</a>
    @else
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="tombol kedua">Keluar</button>
        </form>
    @endif
@endsection
