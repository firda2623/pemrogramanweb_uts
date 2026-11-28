@php $m = $member ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger">Mohon periksa kembali isian yang bertanda merah.</div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $m->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" value="{{ old('nim', $m->nim ?? '') }}" class="form-control @error('nim') is-invalid @enderror" required>
        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Jabatan</label>
        @php $pos = old('position', $m->position ?? 'Anggota'); @endphp
        <select name="position" class="form-select @error('position') is-invalid @enderror">
            @foreach (['Master', 'Collaborator', 'Anggota'] as $opt)
                <option value="{{ $opt }}" @selected($pos === $opt)>{{ $opt }}</option>
            @endforeach
        </select>
        @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Program Studi</label>
        <input type="text" name="study_program" value="{{ old('study_program', $m->study_program ?? 'S1 Teknik Informatika') }}" class="form-control @error('study_program') is-invalid @enderror" required>
        @error('study_program')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kelas</label>
        <input type="text" name="class_name" value="{{ old('class_name', $m->class_name ?? 'Kelas A') }}" class="form-control @error('class_name') is-invalid @enderror" required>
        @error('class_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi Singkat (tampil di card)</label>
        <textarea name="description" rows="2" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $m->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi Diri</label>
        <textarea name="about" rows="3" class="form-control @error('about') is-invalid @enderror">{{ old('about', $m->about ?? '') }}</textarea>
        @error('about')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Tugas dan Tanggung Jawab</label>
        <textarea name="tasks" rows="4" class="form-control @error('tasks') is-invalid @enderror">{{ old('tasks', $m->tasks ?? '') }}</textarea>
        <div class="form-text">Tulis satu tugas per baris.</div>
        @error('tasks')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Hobi</label>
        <input type="text" name="hobby" value="{{ old('hobby', $m->hobby ?? '') }}" class="form-control @error('hobby') is-invalid @enderror">
        @error('hobby')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Motto</label>
        <input type="text" name="motto" value="{{ old('motto', $m->motto ?? '') }}" class="form-control @error('motto') is-invalid @enderror">
        @error('motto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Fakta Lucu</label>
        <input type="text" name="fun_fact" value="{{ old('fun_fact', $m->fun_fact ?? '') }}" class="form-control @error('fun_fact') is-invalid @enderror">
        @error('fun_fact')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Foto Profil</label>
        @if ($m)
            <div class="mb-2"><img src="{{ $m->photo_url }}" alt="Foto saat ini" width="90" height="90" class="rounded-3" style="object-fit:cover"></div>
        @endif
        <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
        <div class="form-text">JPG/PNG/WEBP, maks 2 MB. Kosongkan untuk memakai placeholder{{ $m ? ' / foto lama' : '' }}.</div>
        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
