@extends('layouts.app')

@section('title', $member->name . ' - Profil')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card detail-card p-3 text-center">
                <img src="{{ $member->photo_url }}" class="detail-photo mb-3" alt="Foto {{ $member->name }}">
                <h4 class="mb-1">{{ $member->name }}</h4>
                <div class="text-muted mb-2">{{ $member->nim }}</div>
                <div><span class="badge badge-role rounded-pill px-3 py-2">{{ $member->position }}</span></div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card detail-card p-4">
                <h5 class="mb-4">Biodata</h5>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6"><p class="detail-label">Nama Lengkap</p><div class="fw-semibold">{{ $member->name }}</div></div>
                    <div class="col-sm-6"><p class="detail-label">NIM</p><div class="fw-semibold">{{ $member->nim }}</div></div>
                    <div class="col-sm-6"><p class="detail-label">Program Studi</p><div class="fw-semibold">{{ $member->study_program }}</div></div>
                    <div class="col-sm-6"><p class="detail-label">Kelas</p><div class="fw-semibold">{{ $member->class_name }}</div></div>
                    <div class="col-sm-6"><p class="detail-label">Jabatan dalam Kelompok</p><div class="fw-semibold">{{ $member->position }}</div></div>
                    @if ($member->hobby)
                        <div class="col-sm-6"><p class="detail-label">Hobi</p><div class="fw-semibold">{{ $member->hobby }}</div></div>
                    @endif
                </div>

                <p class="detail-label">Deskripsi Diri</p>
                <p>{{ $member->about ?: $member->description }}</p>

                <p class="detail-label">Tugas dan Tanggung Jawab</p>
                @if (count($member->task_list))
                    <ul class="mb-4">
                        @foreach ($member->task_list as $task)
                            <li>{{ $task }}</li>
                        @endforeach
                    </ul>
                @else
                    <p>{{ $member->description }}</p>
                @endif

                @if ($member->motto)
                    <div class="quote-box mb-3"><strong>Motto:</strong> “{{ $member->motto }}”</div>
                @endif
                @if ($member->fun_fact)
                    <div class="quote-box mb-4"><strong>Fakta lucu:</strong> {{ $member->fun_fact }}</div>
                @endif

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home') }}" class="btn btn-pink">Kembali ke Beranda</a>
                    <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-secondary">Edit</a>
                </div>
            </div>
        </div>
    </div>
@endsection
