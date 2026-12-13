@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h3 mb-1">Agenda Cabang</h1><p class="text-muted mb-0">Kelola seluruh agenda kegiatan PSHT Cabang Sleman.</p></div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard.admin-cabang.agenda.calendar') }}" class="btn btn-outline-secondary">Kalender Kegiatan</a>
            <a href="{{ route('dashboard.admin-cabang.agenda.create') }}" class="btn btn-primary">+ Tambah Agenda</a>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kegiatan, lokasi, penanggung jawab..."></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>
            @foreach(['draft'=>'Draft','terbit'=>'Terbit','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $value=>$label)
                <option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>
            @endforeach
        </select></div>
        <div class="col-auto"><button class="btn btn-dark">Filter</button><a class="btn btn-light" href="{{ route('dashboard.admin-cabang.agenda.index') }}">Reset</a></div>
    </form>

    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Kegiatan</th><th>Tanggal</th><th>Waktu</th><th>Lokasi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @forelse($agendas as $agenda)
            <tr>
                <td><strong>{{ $agenda->title }}</strong><div class="small text-muted">{{ $agenda->category }}</div></td>
                <td>{{ $agenda->start_date->format('d/m/Y') }}</td>
                <td>{{ substr($agenda->start_time,0,5) }}–{{ substr($agenda->end_time,0,5) }}</td>
                <td>{{ $agenda->location }}</td>
                <td><span class="badge text-bg-{{ ['draft'=>'secondary','terbit'=>'success','selesai'=>'primary','dibatalkan'=>'danger'][$agenda->status] }}">{{ ucfirst($agenda->status) }}</span></td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.admin-cabang.agenda.show',$agenda) }}">Detail</a>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard.admin-cabang.agenda.edit',$agenda) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('dashboard.admin-cabang.agenda.destroy',$agenda) }}" onsubmit="return confirm('Hapus agenda ini beserta dokumentasinya?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                </td>
            </tr>
        @empty <tr><td colspan="6" class="text-center text-muted py-5">Belum ada agenda.</td></tr> @endforelse
        </tbody>
    </table></div></div>
    <div class="mt-3">{{ $agendas->links() }}</div>
</div>
@endsection
