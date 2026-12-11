@extends('layouts.app')

@section('title', 'Pendaftaran Anggota & Sponsor')

@php
    $isSuccess = request()->query('status') === 'sukses' || session('status') === 'sukses';
    $selectedKategori = old('kategori', 'anggota');
@endphp

@section('content')
<section class="page-section">
    <div class="container form-container">
        <div class="section-header">
            <h1>Register Anggota & Sponsor</h1>
            <p>Silakan pilih kategori pendaftaran dan lengkapi formulir di bawah ini.</p>
        </div>

        @if ($errors->any())
            <div style="margin-bottom:18px;padding:14px 18px;border-radius:12px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:13.5px;">
                <strong>Periksa kembali input kamu:</strong>
                <ul style="margin:6px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <form method="POST" action="{{ route('pendaftaran.store') }}" class="form-grid js-pendaftaran-form" id="regForm">
                @csrf

                <div class="form-group full-width">
                    <label for="kategori">Kategori Pendaftaran <span class="required">*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="anggota" {{ $selectedKategori === 'anggota' ? 'selected' : '' }}>Pendaftaran Anggota</option>
                        <option value="sponsor" {{ $selectedKategori === 'sponsor' ? 'selected' : '' }}>Pendaftaran Sponsor / Donatur</option>
                    </select>
                </div>

                <!-- FORM ANGGOTA -->
                <div class="form-group full-width js-anggota-field">
                    <label for="nama">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group js-anggota-field">
                    <label for="jenis_kelamin">Jenis Kelamin <span class="required">*</span></label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group js-anggota-field">
                    <label for="kegiatan">Kegiatan / Bidang yang Diminati <span class="required">*</span></label>
                    <select id="kegiatan" name="kegiatan" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        <option value="Olahraga" {{ old('kegiatan') === 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                        <option value="Sosial & Lingkungan" {{ old('kegiatan') === 'Sosial & Lingkungan' ? 'selected' : '' }}>Sosial & Lingkungan</option>
                        <option value="Seni & Kreativitas" {{ old('kegiatan') === 'Seni & Kreativitas' ? 'selected' : '' }}>Seni & Kreativitas</option>
                        <option value="Keagamaan" {{ old('kegiatan') === 'Keagamaan' ? 'selected' : '' }}>Keagamaan</option>
                    </select>
                </div>

                <!-- FORM SPONSOR -->
                <div class="form-group full-width js-sponsor-field" style="display: none;">
                    <label for="nama_sponsor">Nama Sponsor / Perusahaan / Instansi <span class="required">*</span></label>
                    <input type="text" id="nama_sponsor" name="nama_sponsor" value="{{ old('nama_sponsor') }}" placeholder="Contoh: PT Maju Jaya / Toko Berkah">
                </div>

                <div class="form-group js-sponsor-field" style="display: none;">
                    <label for="penanggung_jawab">Nama Penanggung Jawab (PIC) <span class="required">*</span></label>
                    <input type="text" id="penanggung_jawab" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" placeholder="Masukkan nama kontak PIC">
                </div>

                <div class="form-group js-sponsor-field" style="display: none;">
                    <label for="bentuk_dukungan">Bentuk Dukungan / Sponsorship <span class="required">*</span></label>
                    <select id="bentuk_dukungan" name="bentuk_dukungan">
                        <option value="">-- Pilih Bentuk Dukungan --</option>
                        <option value="Dana Kegiatan" {{ old('bentuk_dukungan') === 'Dana Kegiatan' ? 'selected' : '' }}>Dana Kegiatan</option>
                        <option value="Konsumsi & Logistik" {{ old('bentuk_dukungan') === 'Konsumsi & Logistik' ? 'selected' : '' }}>Konsumsi & Logistik</option>
                        <option value="Perlengkapan & Hadiah" {{ old('bentuk_dukungan') === 'Perlengkapan & Hadiah' ? 'selected' : '' }}>Perlengkapan & Hadiah</option>
                        <option value="Media Partner" {{ old('bentuk_dukungan') === 'Media Partner' ? 'selected' : '' }}>Media Partner</option>
                    </select>
                </div>

                <!-- FIELD BERSAMA (WA & ALAMAT) -->
                <div class="form-group full-width">
                    <label for="no_whatsapp">No. WhatsApp <span class="required">*</span></label>
                    <input type="tel" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="Contoh: 081234567890" required>
                </div>

                <div class="form-group full-width">
                    <label for="alamat">Alamat <span class="required">*</span></label>
                    <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap (RT/RW, jalan, dll.)" required>{{ old('alamat') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send-fill"></i> Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@if ($isSuccess)
<div class="reg-modal-backdrop is-open" id="successModal">
    <div class="reg-modal-card">
        <div class="reg-modal-icon"><i class="bi bi-check-lg"></i></div>
        <span class="reg-modal-badge">Berhasil</span>
        <h3>Data Terkirim!</h3>
        <p>Terima kasih, pendaftaran Anda telah berhasil dicatat ke sistem Karang Taruna Gardenia.</p>
        <div class="reg-modal-actions">
            <a href="{{ route('pendaftaran.index') }}" class="reg-modal-btn-primary">Tutup</a>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
    @vite('resources/js/pendaftaran.js')
@endpush