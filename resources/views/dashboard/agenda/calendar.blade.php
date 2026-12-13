@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div><h1 class="h3 mb-1">Kalender Kegiatan PSHT</h1><p class="text-muted mb-0">Menampilkan agenda berstatus Terbit.</p></div>
        <a href="{{ route('dashboard.admin-cabang.agenda.index') }}" class="btn btn-outline-secondary">Kelola Agenda</a>
    </div>
    @php
        $start = $date->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $end = $date->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
        $prev = $date->copy()->subMonth()->format('Y-m');
        $next = $date->copy()->addMonth()->format('Y-m');
    @endphp
    <div class="card border-0 shadow-sm p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard.admin-cabang.agenda.calendar',['month'=>$prev]) }}">‹ Bulan sebelumnya</a>
            <h2 class="h5 mb-0">{{ $date->translatedFormat('F Y') }}</h2>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('dashboard.admin-cabang.agenda.calendar',['month'=>$next]) }}">Bulan berikutnya ›</a>
        </div>
        <div class="row row-cols-7 g-1 text-center fw-semibold small mb-1">@foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)<div class="col">{{ $day }}</div>@endforeach</div>
        <div class="row row-cols-7 g-1">
            @for($day=$start->copy(); $day->lte($end); $day->addDay())
                @php $key=$day->format('Y-m-d'); $items=$agendas->get($key,collect()); @endphp
                <div class="col">
                    <div class="border rounded p-2 h-100" style="min-height:112px;{{ $day->month !== $date->month ? 'opacity:.45;' : '' }}{{ $day->isToday() ? 'outline:2px solid #d6a328;' : '' }}">
                        <div class="small fw-bold">{{ $day->day }}</div>
                        @foreach($items as $item)
                            @php $color = ['Organisasi'=>'#64748b','Latihan Bersama'=>'#16a34a','Pengesahan'=>'#d6a328','Kejuaraan'=>'#dc2626','Rapat'=>'#2563eb','Bakti Sosial'=>'#0d9488','Pendidikan dan Pelatihan'=>'#9333ea'][$item->category] ?? '#475569'; @endphp
                            <button type="button" class="btn btn-sm w-100 text-start text-white mt-1 text-truncate" style="background:{{ $color }};font-size:11px" data-bs-toggle="modal" data-bs-target="#agenda{{ $item->id }}">{{ $item->title }}</button>
                            <div class="modal fade" id="agenda{{ $item->id }}" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content text-start"><div class="modal-header"><h5 class="modal-title">{{ $item->title }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p><strong>{{ $item->category }}</strong></p><p>{{ $item->start_date->format('d/m/Y') }} · {{ substr($item->start_time,0,5) }}–{{ substr($item->end_time,0,5) }}</p><p>{{ $item->location }}</p><p>{{ $item->description }}</p></div></div></div></div>
                        @endforeach
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
@endsection
