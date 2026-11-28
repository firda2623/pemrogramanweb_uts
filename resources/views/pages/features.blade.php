@extends('layouts.app')

@section('title', 'Features - UTS Pemrograman Web')

@section('content')
    <div class="text-center mb-5">
        <h1 class="page-title h2">Features</h1>
        <p class="page-sub mb-0">Fitur utama website profil kelompok kami.</p>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col"><div class="card detail-card h-100 p-4"><h5>CRUD Lengkap</h5><p class="page-sub mb-0">Tambah, lihat, ubah, dan hapus anggota dengan konfirmasi.</p></div></div>
        <div class="col"><div class="card detail-card h-100 p-4"><h5>Data Tersimpan</h5><p class="page-sub mb-0">Seluruh biodata dan foto tersimpan di database SQLite.</p></div></div>
        <div class="col"><div class="card detail-card h-100 p-4"><h5>Responsif</h5><p class="page-sub mb-0">Nyaman dibuka di desktop, tablet, maupun smartphone.</p></div></div>
    </div>
    <div class="text-center mt-5"><a href="{{ route('home') }}" class="btn btn-pink">Kembali ke Beranda</a></div>
@endsection
