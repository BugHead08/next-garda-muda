<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Anggota & Sponsor | Karang Taruna Gardenia</title>
    @vite('resources/css/admin.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="admin-body">
    <header class="admin-topbar">
        <div class="container admin-topbar-inner">
            <div class="admin-brand">
                <i class="bi bi-shield-lock-fill"></i>
                <span>Karang Taruna Gardenia</span>
                <span class="admin-role-badge">Admin</span>
            </div>
            <div class="admin-topbar-actions">
                <form method="POST" action="{{ route('admin.logout') }}" class="admin-inline-form">
                    @csrf
                    <button type="submit" class="admin-back-link admin-logout-btn">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <section class="admin-banner">
        <div class="container">
            <span class="admin-kicker">
                <i class="bi bi-table"></i> Manajemen Pendaftaran
            </span>
            <h1>Data Anggota & Sponsor Terdaftar</h1>
            <p>Lihat seluruh data anggota dan sponsor yang telah mendaftar beserta kontak, alamat, dan detail pendaftaran.</p>
        </div>
    </section>

    <main class="admin-main">
        <div class="container">
            @if (session('success'))
                <div class="admin-alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="admin-alert-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') ?: $errors->first() }}
                </div>
            @endif

            @php
                $jumlahEventTampil = isset($totalEvents)
                    ? (int) $totalEvents
                    : count($daftarEvents ?? []);

                $anggotaResetParams = array_filter([
                    'sponsor_search' => $sponsorSearch ?? '',
                    'sponsor_dukungan' => $filterDukungan ?? '',
                ], static fn ($v) => $v !== '');
                $anggotaResetUrl = route('admin.index', $anggotaResetParams);

                $sponsorResetParams = array_filter([
                    'search' => $search ?? '',
                    'kegiatan' => $filterKegiatan ?? '',
                ], static fn ($v) => $v !== '');
                $sponsorResetUrl = route('admin.index', $sponsorResetParams);
            @endphp

            <div class="admin-stats">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">Pendaftaran Anggota</div>
                    <div class="admin-stat-value">{{ (int) ($totalAnggota ?? 0) }}</div>
                    <div class="admin-stat-sub">Jumlah data anggota terdaftar</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-label">Pendaftaran Sponsor</div>
                    <div class="admin-stat-value">{{ (int) ($totalSponsor ?? 0) }}</div>
                    <div class="admin-stat-sub">Jumlah data sponsor terdaftar</div>
                </div>
                <div class="admin-stat-card">
                    <div class="admin-stat-label">Jumlah Event</div>
                    <div class="admin-stat-value">{{ $jumlahEventTampil }}</div>
                    <div class="admin-stat-sub">Jumlah jadwal event terdaftar</div>
                </div>
            </div>

            <div class="admin-toolbar">
                <h2>Daftar Anggota ({{ count($pendaftar ?? []) }} tampil)</h2>

                <form method="GET" action="{{ route('admin.index') }}" class="admin-filter-form">
                    @if (($sponsorSearch ?? '') !== '')
                        <input type="hidden" name="sponsor_search" value="{{ $sponsorSearch }}">
                    @endif
                    @if (($filterDukungan ?? '') !== '')
                        <input type="hidden" name="sponsor_dukungan" value="{{ $filterDukungan }}">
                    @endif

                    <input
                        type="text"
                        name="search"
                        class="admin-input"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama, alamat, atau WA..."
                    >

                    <select name="kegiatan" class="admin-select">
                        <option value="">Semua Kegiatan</option>
                        @foreach ($daftarKegiatan ?? [] as $keg)
                            <option value="{{ $keg }}" {{ ($filterKegiatan ?? '') === $keg ? 'selected' : '' }}>
                                {{ $keg }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="admin-btn-filter">
                        <i class="bi bi-search"></i> Filter
                    </button>

                    @if (($search ?? '') !== '' || ($filterKegiatan ?? '') !== '')
                        <a href="{{ $anggotaResetUrl }}" class="admin-btn-reset">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="admin-table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>No. WhatsApp</th>
                            <th>Alamat</th>
                            <th>Kegiatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (empty($pendaftar) || count($pendaftar) === 0)
                            <tr>
                                <td colspan="8" class="admin-empty">
                                    Belum ada data anggota yang sesuai atau terdaftar.
                                </td>
                            </tr>
                        @else
                            @foreach ($pendaftar as $idx => $row)
                                @php
                                    $namaTampil = (string) ($row->nama ?? $row['nama'] ?? '');
                                    $statusRaw = (string) ($row->status ?? $row['status'] ?? 'Aktif');
                                    $statusTampil = $statusRaw === 'Nonaktif' ? 'Nonaktif' : 'Aktif';
                                    $isAktif = $statusTampil === 'Aktif';
                                    $rowId = (int) ($row->id ?? $row['id'] ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="admin-nama">{{ $namaTampil }}</td>
                                    <td>{{ (string) ($row->jenis_kelamin ?? $row['jenis_kelamin'] ?? '') }}</td>
                                    <td>{{ (string) ($row->no_whatsapp ?? $row['no_whatsapp'] ?? '') }}</td>
                                    <td>{{ (string) ($row->alamat ?? $row['alamat'] ?? '') }}</td>
                                    <td>
                                        <span class="admin-kegiatan-pill">
                                            {{ (string) ($row->kegiatan ?? $row['kegiatan'] ?? '') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="{{ $isAktif ? 'admin-status-active' : 'admin-status-inactive' }}">
                                            {{ $statusTampil }}
                                        </span>
                                    </td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.status.toggle') }}"
                                            class="admin-inline-form"
                                        >
                                            @csrf
                                            <input type="hidden" name="target_table" value="anggota">
                                            <input type="hidden" name="id" value="{{ $rowId }}">
                                            <input type="hidden" name="current_status" value="{{ $statusTampil }}">
                                            <button type="submit" class="admin-btn-status">
                                                <i class="bi bi-arrow-repeat"></i> {{ $isAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.destroy') }}"
                                            class="js-delete-form admin-inline-form"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="target_table" value="anggota">
                                            <input type="hidden" name="id" value="{{ $rowId }}">
                                            <button
                                                type="button"
                                                class="admin-btn-delete js-open-delete-modal"
                                                data-nama="{{ $namaTampil }}"
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="admin-toolbar admin-toolbar--spaced">
                <h2>Daftar Sponsor ({{ count($daftarSponsor ?? []) }} tampil)</h2>

                <form method="GET" action="{{ route('admin.index') }}" class="admin-filter-form">
                    @if (($search ?? '') !== '')
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    @if (($filterKegiatan ?? '') !== '')
                        <input type="hidden" name="kegiatan" value="{{ $filterKegiatan }}">
                    @endif

                    <input
                        type="text"
                        name="sponsor_search"
                        class="admin-input"
                        value="{{ $sponsorSearch ?? '' }}"
                        placeholder="Cari sponsor, PIC, alamat, atau WA..."
                    >

                    <select name="sponsor_dukungan" class="admin-select">
                        <option value="">Semua Dukungan</option>
                        @foreach ($daftarDukungan ?? [] as $duk)
                            <option value="{{ $duk }}" {{ ($filterDukungan ?? '') === $duk ? 'selected' : '' }}>
                                {{ $duk }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="admin-btn-filter">
                        <i class="bi bi-search"></i> Filter
                    </button>

                    @if (($sponsorSearch ?? '') !== '' || ($filterDukungan ?? '') !== '')
                        <a href="{{ $sponsorResetUrl }}" class="admin-btn-reset">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="admin-table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Sponsor</th>
                            <th>Penanggung Jawab</th>
                            <th>No. WhatsApp</th>
                            <th>Alamat</th>
                            <th>Bentuk Dukungan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (empty($daftarSponsor) || count($daftarSponsor) === 0)
                            <tr>
                                <td colspan="8" class="admin-empty">
                                    Belum ada data sponsor yang sesuai atau terdaftar.
                                </td>
                            </tr>
                        @else
                            @foreach ($daftarSponsor as $idx => $sp)
                                @php
                                    $spNama = (string) ($sp->nama_sponsor ?? $sp['nama_sponsor'] ?? '');
                                    $spStatusRaw = (string) ($sp->status ?? $sp['status'] ?? 'Aktif');
                                    $spStatus = $spStatusRaw === 'Nonaktif' ? 'Nonaktif' : 'Aktif';
                                    $spAktif = $spStatus === 'Aktif';
                                    $spId = (int) ($sp->id ?? $sp['id'] ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="admin-nama">{{ $spNama }}</td>
                                    <td>{{ (string) ($sp->penanggung_jawab ?? $sp['penanggung_jawab'] ?? '') }}</td>
                                    <td>{{ (string) ($sp->no_whatsapp ?? $sp['no_whatsapp'] ?? '') }}</td>
                                    <td>{{ (string) ($sp->alamat ?? $sp['alamat'] ?? '') }}</td>
                                    <td>
                                        <span class="admin-kegiatan-pill">
                                            {{ (string) ($sp->bentuk_dukungan ?? $sp['bentuk_dukungan'] ?? '') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="{{ $spAktif ? 'admin-status-active' : 'admin-status-inactive' }}">
                                            {{ $spStatus }}
                                        </span>
                                    </td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.status.toggle') }}"
                                            class="admin-inline-form"
                                        >
                                            @csrf
                                            <input type="hidden" name="target_table" value="sponsor">
                                            <input type="hidden" name="id" value="{{ $spId }}">
                                            <input type="hidden" name="current_status" value="{{ $spStatus }}">
                                            <button type="submit" class="admin-btn-status">
                                                <i class="bi bi-arrow-repeat"></i> {{ $spAktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.destroy') }}"
                                            class="js-delete-form admin-inline-form"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="target_table" value="sponsor">
                                            <input type="hidden" name="id" value="{{ $spId }}">
                                            <button
                                                type="button"
                                                class="admin-btn-delete js-open-delete-modal"
                                                data-nama="{{ $spNama }}"
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="admin-toolbar admin-toolbar--spaced">
                <h2>Kalender New Event ({{ count($daftarEvents ?? []) }} jadwal)</h2>
            </div>

            <div class="admin-table-card admin-event-form-card">
                <form method="POST" action="{{ route('admin.events.store') }}" class="admin-filter-form admin-event-form">
                    @csrf

                    <input
                        type="date"
                        name="tanggal_event"
                        class="admin-input"
                        value="{{ old('tanggal_event') }}"
                        required
                    >

                    <input
                        type="text"
                        name="nama_event"
                        class="admin-input"
                        value="{{ old('nama_event') }}"
                        placeholder="Nama event..."
                        required
                    >

                    <input
                        type="text"
                        name="waktu_event"
                        class="admin-input"
                        value="{{ old('waktu_event') }}"
                        placeholder="Waktu (misal: 08.00 WIB - Selesai)"
                        required
                    >

                    <input
                        type="text"
                        name="lokasi_event"
                        class="admin-input"
                        value="{{ old('lokasi_event') }}"
                        placeholder="Lokasi event..."
                        required
                    >

                    <button type="submit" class="admin-btn-filter">
                        <i class="bi bi-calendar-plus"></i> Tambah Jadwal
                    </button>
                </form>
            </div>

            <div class="admin-table-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Event</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (empty($daftarEvents) || count($daftarEvents) === 0)
                            <tr>
                                <td colspan="6" class="admin-empty">
                                    Belum ada jadwal new event yang ditambahkan.
                                </td>
                            </tr>
                        @else
                            @foreach ($daftarEvents as $idx => $ev)
                                @php
                                    $evNama = (string) ($ev->nama_event ?? $ev['nama_event'] ?? '');
                                    $evId = (int) ($ev->id ?? $ev['id'] ?? 0);
                                    $evTanggal = $ev->tanggal_event ?? $ev['tanggal_event'] ?? '';
                                    $evTanggalFormatted = is_object($evTanggal) ? $evTanggal->format('Y-m-d') : (string) $evTanggal;
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $evTanggalFormatted }}</td>
                                    <td class="admin-nama">{{ $evNama }}</td>
                                    <td>{{ (string) ($ev->waktu_event ?? $ev['waktu_event'] ?? '') }}</td>
                                    <td>{{ (string) ($ev->lokasi_event ?? $ev['lokasi_event'] ?? '') }}</td>
                                    <td>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.events.destroy', ['id' => $evId]) }}"
                                            class="js-delete-form admin-inline-form"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="button"
                                                class="admin-btn-delete js-open-delete-modal"
                                                data-nama="{{ $evNama }}"
                                            >
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="admin-modal-backdrop" id="deleteModal" aria-hidden="true">
        <div class="admin-modal-card" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
            <div class="admin-modal-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h3 id="deleteModalTitle">Konfirmasi Hapus Data</h3>
            <p id="deleteModalMessage">Yakin ingin menghapus data ini?</p>
            <div class="admin-modal-actions">
                <button type="button" class="admin-btn-cancel" id="cancelDeleteBtn">Batal</button>
                <button type="button" class="admin-btn-confirm-delete" id="confirmDeleteBtn">
                    <i class="bi bi-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('deleteModal');
            const messageEl = document.getElementById('deleteModalMessage');
            const cancelBtn = document.getElementById('cancelDeleteBtn');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            let targetForm = null;

            if (!modal || !messageEl || !cancelBtn || !confirmBtn) {
                return;
            }

            function openModal(nama, form) {
                targetForm = form;
                messageEl.textContent = nama
                    ? 'Yakin ingin menghapus data ' + nama + '? Tindakan ini tidak dapat dibatalkan.'
                    : 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                confirmBtn.focus();
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                targetForm = null;
            }

            document.querySelectorAll('.js-open-delete-modal').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const form = btn.closest('.js-delete-form');
                    const nama = btn.getAttribute('data-nama') || '';
                    if (form) {
                        openModal(nama, form);
                    }
                });
            });

            cancelBtn.addEventListener('click', closeModal);

            confirmBtn.addEventListener('click', function () {
                if (targetForm) {
                    targetForm.submit();
                }
            });

            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });
        })();
    </script>
</body>
</html>