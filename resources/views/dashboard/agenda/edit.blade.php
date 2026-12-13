@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4"><a href="{{ route('dashboard.admin-cabang.agenda.index') }}" class="text-decoration-none">← Kembali ke Agenda</a><h1 class="h3 mt-2">{{ $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda' }}</h1></div>
    <form method="POST" enctype="multipart/form-data" action="{{ $agenda->exists ? route('dashboard.admin-cabang.agenda.update',$agenda) : route('dashboard.admin-cabang.agenda.store') }}" class="card border-0 shadow-sm p-4">
        @csrf @if($agenda->exists) @method('PUT') @endif
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama Kegiatan *</label><input name="title" required maxlength="200" class="form-control" value="{{ old('title',$agenda->title) }}"></div>
            <div class="col-md-4"><label class="form-label">Kategori *</label><select name="category" required class="form-select">@foreach($categories as $category)<option @selected(old('category',$agenda->category)===$category)>{{ $category }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Poster (opsional)</label><input type="file" name="poster" accept="image/*" class="form-control"><small class="text-muted">JPG, PNG, WEBP maksimal 5 MB.</small></div>
            <div class="col-md-3"><label class="form-label">Tanggal *</label><input type="date" name="start_date" required class="form-control" value="{{ old('start_date',$agenda->start_date?->format('Y-m-d')) }}"></div>
            <div class="col-md-3"><label class="form-label">Status *</label><select name="status" class="form-select">@foreach(['draft'=>'Draft','terbit'=>'Terbit','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $v=>$label)<option value="{{ $v }}" @selected(old('status',$agenda->status ?: 'draft')===$v)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Jam Mulai *</label><input type="time" name="start_time" required class="form-control" value="{{ old('start_time', $agenda->start_time ? substr($agenda->start_time,0,5) : '') }}"></div>
            <div class="col-md-3"><label class="form-label">Jam Selesai *</label><input type="time" name="end_time" required class="form-control" value="{{ old('end_time', $agenda->end_time ? substr($agenda->end_time,0,5) : '') }}"></div>
            <div class="col-md-6"><label class="form-label">Lokasi *</label><input name="location" required class="form-control" value="{{ old('location',$agenda->location) }}"></div>
            <div class="col-md-6"><label class="form-label">Penanggung Jawab *</label><input name="person_in_charge" required class="form-control" value="{{ old('person_in_charge',$agenda->person_in_charge) }}"></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control">{{ old('description',$agenda->description) }}</textarea></div>
            <div class="col-12"><label class="form-label">Dokumentasi kegiatan</label><input type="file" name="documentations[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control"><small class="text-muted">Maksimal 10 file, masing-masing 10 MB. File lama tetap disimpan saat edit.</small></div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('dashboard.admin-cabang.agenda.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan Agenda</button></div>
    </form>
</div>
@endsection
