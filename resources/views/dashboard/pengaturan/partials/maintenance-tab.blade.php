{{-- 
    Partial tab Maintenance.
    Sisipkan isi partial ini menggantikan card placeholder pada #tab-maintenance
    di resources/views/dashboard/pengaturan/website.blade.php.
--}}
@php
    $maintenanceEnabled = \App\Models\SystemSetting::getValue('maintenance_enabled', false);
    $maintenanceMessage = \App\Models\SystemSetting::getValue(
        'maintenance_message',
        'SIMASHTER sedang menjalani pemeliharaan terjadwal.'
    );
    $maintenanceEndsAt = \App\Models\SystemSetting::getValue('maintenance_ends_at');
@endphp

<section class="cw-section" id="tab-maintenance">
    <div class="cw-section-heading">
        <h2>Maintenance Sistem</h2>
        <p>
            Kendalikan akses website ketika pemeliharaan berlangsung.
            Admin Cabang tetap dapat masuk untuk menonaktifkan mode ini.
        </p>
    </div>

    @if(session('success'))
        <div class="cw-feedback success" role="status">✓ {{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="cw-feedback error" role="alert">
            <strong>Pengaturan maintenance gagal disimpan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cw-info-card" style="margin-bottom:16px">
        <div class="cw-info-icon">⚒</div>
        <h3>Pengelolaan Maintenance</h3>
        <p>
            Ketika diaktifkan, pengunjung dan Admin Ranting akan diarahkan
            ke halaman Maintenance SIMASHTER. Admin Cabang tetap memperoleh
            akses dashboard untuk mematikan mode.
        </p>
        <span class="cw-status-label"
              style="{{ $maintenanceEnabled ? 'background:rgba(220,60,70,.16);color:#ff9ca3' : '' }}">
            {{ $maintenanceEnabled ? 'MAINTENANCE AKTIF' : 'WEBSITE BEROPERASI NORMAL' }}
        </span>
    </div>

    <form class="cw-form"
          method="POST"
          action="{{ route('dashboard.admin-cabang.website-settings.maintenance.update') }}">
        @csrf
        @method('PUT')

        <div class="cw-form-grid">
            <div class="cw-field full">
                <label for="maintenance_enabled">Status Maintenance</label>
                <select class="cw-select" id="maintenance_enabled" name="maintenance_enabled" required>
                    <option value="0" @selected(!old('maintenance_enabled', $maintenanceEnabled))>
                        Nonaktif — Website dapat diakses
                    </option>
                    <option value="1" @selected((bool) old('maintenance_enabled', $maintenanceEnabled))>
                        Aktif — Tampilkan halaman Maintenance
                    </option>
                </select>
                <div class="cw-hint">
                    Hanya Admin Cabang yang dapat mengubah pengaturan ini.
                </div>
            </div>

            <div class="cw-field full">
                <label for="maintenance_message">Pesan untuk Pengunjung</label>
                <textarea class="cw-input"
                          id="maintenance_message"
                          name="maintenance_message"
                          maxlength="500"
                          required
                          style="height:100px;padding:12px;resize:vertical">{{ old('maintenance_message', $maintenanceMessage) }}</textarea>
            </div>

            <div class="cw-field full">
                <label for="maintenance_ends_at">Perkiraan Selesai (opsional)</label>
                <input class="cw-input"
                       type="datetime-local"
                       id="maintenance_ends_at"
                       name="maintenance_ends_at"
                       value="{{ old('maintenance_ends_at', $maintenanceEndsAt ? \Illuminate\Support\Carbon::parse($maintenanceEndsAt)->format('Y-m-d\TH:i') : '') }}">
                <div class="cw-hint">
                    Informasi perkiraan untuk pengunjung; tidak otomatis mematikan maintenance.
                    Admin Cabang tetap menonaktifkannya secara manual.
                </div>
            </div>
        </div>

        <div class="cw-form-footer">
            <button class="cw-button cw-button-primary" type="submit"
                    onclick="return confirm('Simpan perubahan status Maintenance SIMASHTER?')">
                Simpan Pengaturan Maintenance
            </button>
        </div>
    </form>
</section>
