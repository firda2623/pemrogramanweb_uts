@extends('layouts.app')

@section('title', 'Edit ' . $member->name)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card detail-card p-4">
                <h4 class="mb-4">Edit Biodata</h4>
                <form method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('members._form', ['member' => $member])
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-pink">Simpan Perubahan</button>
                        <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
