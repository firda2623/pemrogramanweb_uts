@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card detail-card p-4">
                <h4 class="mb-4">Tambah Anggota Baru</h4>
                <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('members._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-pink">Simpan</button>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
