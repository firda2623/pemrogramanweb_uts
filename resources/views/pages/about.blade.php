@extends('layouts.app')

@section('title', 'About - UTS Pemrograman Web')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
            <h1 class="page-title h2 mb-3">About</h1>
            <p class="page-sub">Website ini dibuat sebagai tugas UTS Pemrograman Web menggunakan Laravel, SQLite, dan Bootstrap 5. Berisi profil anggota kelompok lengkap dengan fitur tambah, lihat, ubah, dan hapus data.</p>
            <a href="{{ route('home') }}" class="btn btn-pink mt-2">Kembali ke Beranda</a>
        </div>
    </div>
@endsection
