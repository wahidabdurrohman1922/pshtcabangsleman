@extends('layouts.app')
@section('content')
<div class="container py-4">
    <a href="{{ route('dashboard.admin-cabang.agenda.index') }}">← Kembali</a>
    <div class="d-flex justify-content-between align-items-start mt-3 mb-3"><div><h1 class="h3">{{ $agenda->title }}</h1><p class="text-muted">{{ $agenda->category }} · {{ $agenda->start_date->format('d F Y') }}</p></div><a class="btn btn-outline-primary" href="{{ route('dashboard.admin-cabang.agenda.edit',$agenda) }}">Edit Agenda</a></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($agenda->poster_path)<img src="{{ Storage::disk('public')->url($agenda->poster_path) }}" alt="Poster {{ $agenda->title }}" class="img-fluid rounded mb-4" style="max-height:360px">@endif
    <div class="card p-4 border-0 shadow-sm">
        <p><strong>Status:</strong> {{ ucfirst($agenda->status) }}</p>
        <p><strong>Waktu:</strong> {{ $agenda->start_date->format('d/m/Y') }}, {{ substr($agenda->start_time,0,5) }}–{{ substr($agenda->end_time,0,5) }}</p>
        <p><strong>Lokasi:</strong> {{ $agenda->location }}</p><p><strong>Penanggung jawab:</strong> {{ $agenda->person_in_charge }}</p>
        <p><strong>Deskripsi:</strong><br>{{ $agenda->description ?: '—' }}</p>
        <hr><h2 class="h5">Dokumentasi</h2>
        @forelse($agenda->documentations as $doc)
            <p><a target="_blank" rel="noopener" href="{{ Storage::disk('public')->url($doc->file_path) }}">{{ basename($doc->file_path) }}</a></p>
        @empty <p class="text-muted">Belum ada dokumentasi.</p>@endforelse
    </div>
</div>
@endsection
