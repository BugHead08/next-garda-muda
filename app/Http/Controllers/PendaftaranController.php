<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    public function index()
    {
        return view('pendaftaran.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $kategori = (string) $request->input('kategori', 'anggota');

        $commonRules = [
            'kategori' => ['required', Rule::in(['anggota', 'sponsor'])],
            'no_whatsapp' => ['required', 'regex:/^(08|62)\d{8,13}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ];

        $messages = [
            'no_whatsapp.regex' => 'Nomor WhatsApp harus diawali 08 atau 62 dan terdiri dari 10–15 digit angka.',
        ];

        if ($kategori === 'sponsor') {
            $validated = $request->validate(array_merge($commonRules, [
                'nama_sponsor' => ['required', 'string', 'max:150'],
                'penanggung_jawab' => ['required', 'string', 'max:120'],
                'bentuk_dukungan' => ['required', Rule::in([
                    'Dana Kegiatan',
                    'Konsumsi & Logistik',
                    'Perlengkapan & Hadiah',
                    'Media Partner',
                ])],
            ]), $messages);

            Sponsor::create([
                'nama_sponsor' => trim($validated['nama_sponsor']),
                'penanggung_jawab' => trim($validated['penanggung_jawab']),
                'bentuk_dukungan' => $validated['bentuk_dukungan'],
                'no_whatsapp' => trim($validated['no_whatsapp']),
                'alamat' => trim($validated['alamat']),
            ]);
        } else {
            $validated = $request->validate(array_merge($commonRules, [
                'nama' => ['required', 'string', 'max:120'],
                'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'kegiatan' => ['required', 'string', 'max:80'],
            ]), $messages);

            Anggota::create([
                'nama' => trim($validated['nama']),
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'kegiatan' => $validated['kegiatan'],
                'no_whatsapp' => trim($validated['no_whatsapp']),
                'alamat' => trim($validated['alamat']),
            ]);
        }

        return redirect()
            ->route('pendaftaran.index', ['status' => 'sukses'])
            ->with('success', 'Data terkirim!');
    }
}