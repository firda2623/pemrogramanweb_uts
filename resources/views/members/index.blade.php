@extends('layouts.app')

@section('title', 'Home - UTS Pemrograman Web')

@section('content')
    <div class="text-center mb-5">
        <h1 class="page-title h2">Profil Anggota Kelompok</h1>
        <p class="page-sub mb-0">Kenalan dulu sama tim kami, ya! 👋</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @foreach ($members as $member)
            <div class="col">
                <div class="card member-card h-100">
                    <img src="{{ $member->photo_url }}" class="member-photo" alt="Foto {{ $member->name }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-role rounded-pill align-self-start mb-2">{{ $member->position }}</span>
                        <h5 class="card-title mb-0">{{ $member->name }}</h5>
                        <div class="text-muted small mb-2">NIM: {{ $member->nim }}</div>
                        <p class="member-desc flex-grow-1">{{ $member->description }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('members.show', $member) }}" class="btn btn-pink btn-sm flex-fill">Profil</a>
                            <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-secondary btn-sm flex-fill">Edit</a>
                            <button type="button" class="btn btn-outline-danger btn-sm flex-fill"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('members.destroy', $member) }}"
                                    data-name="{{ $member->name }}">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col">
            <a href="{{ route('members.create') }}" class="add-card d-flex flex-column align-items-center justify-content-center text-center p-4 h-100" style="min-height: 320px;">
                <span class="add-circle mb-3">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                <span class="fw-semibold">Tambah Anggota</span>
                <small class="text-muted">Klik untuk menambah profil baru</small>
            </a>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="deleteForm" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Hapus anggota?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus <strong id="deleteName"></strong>? Tindakan ini tidak bisa dibatalkan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
        var btn = e.relatedTarget;
        document.getElementById('deleteForm').action = btn.dataset.action;
        document.getElementById('deleteName').textContent = btn.dataset.name;
    });
</script>
@endpush
