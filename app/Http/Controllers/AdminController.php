<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Event;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $filterKegiatan = trim((string) $request->query('kegiatan', ''));
        $sponsorSearch = trim((string) $request->query('sponsor_search', ''));
        $filterDukungan = trim((string) $request->query('sponsor_dukungan', ''));

        $pendaftar = Anggota::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%")
                        ->orWhere('no_whatsapp', 'like', "%{$search}%");
                });
            })
            ->when($filterKegiatan !== '', fn ($q) => $q->where('kegiatan', $filterKegiatan))
            ->orderByDesc('id')
            ->get();

        $daftarSponsor = Sponsor::query()
            ->when($sponsorSearch !== '', function ($q) use ($sponsorSearch) {
                $q->where(function ($sub) use ($sponsorSearch) {
                    $sub->where('nama_sponsor', 'like', "%{$sponsorSearch}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$sponsorSearch}%")
                        ->orWhere('alamat', 'like', "%{$sponsorSearch}%")
                        ->orWhere('no_whatsapp', 'like', "%{$sponsorSearch}%");
                });
            })
            ->when($filterDukungan !== '', fn ($q) => $q->where('bentuk_dukungan', $filterDukungan))
            ->orderByDesc('id')
            ->get();

        $daftarEvents = Event::orderBy('tanggal_event')
            ->orderBy('id')
            ->get();

        return view('admin.dashboard', [
            'totalAnggota' => Anggota::count(),
            'totalSponsor' => Sponsor::count(),
            'daftarKegiatan' => Anggota::whereNotNull('kegiatan')->where('kegiatan', '!=', '')->distinct()->orderBy('kegiatan')->pluck('kegiatan'),
            'daftarDukungan' => Sponsor::whereNotNull('bentuk_dukungan')->where('bentuk_dukungan', '!=', '')->distinct()->orderBy('bentuk_dukungan')->pluck('bentuk_dukungan'),
            'pendaftar' => $pendaftar,
            'daftarSponsor' => $daftarSponsor,
            'daftarEvents' => $daftarEvents,
            'search' => $search,
            'filterKegiatan' => $filterKegiatan,
            'sponsorSearch' => $sponsorSearch,
            'filterDukungan' => $filterDukungan,
        ]);
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_event' => ['required', 'date_format:Y-m-d'],
            'nama_event' => ['required', 'string', 'max:150'],
            'waktu_event' => ['required', 'string', 'max:100'],
            'lokasi_event' => ['required', 'string', 'max:200'],
        ]);

        Event::create($validated);

        return back()->with('success', 'Jadwal new event berhasil ditambahkan ke kalender.');
    }

    public function destroyEvent(int $id): RedirectResponse
    {
        $event = Event::find($id);
        if (!$event) {
            return back()->with('error', 'ID jadwal event tidak valid.');
        }

        $event->delete();

        return back()->with('success', 'Jadwal event berhasil dihapus.');
    }

    public function toggleStatus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_table' => ['required', Rule::in(['anggota', 'sponsor'])],
            'id' => ['required', 'integer', 'min:1'],
            'current_status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ]);

        $nextStatus = $validated['current_status'] === 'Aktif' ? 'Nonaktif' : 'Aktif';

        if ($validated['target_table'] === 'sponsor') {
            $sponsor = Sponsor::findOrFail($validated['id']);
            $sponsor->update(['status' => $nextStatus]);
            return back()->with('success', "Status sponsor diubah menjadi {$nextStatus}.");
        }

        $anggota = Anggota::findOrFail($validated['id']);
        $anggota->update(['status' => $nextStatus]);

        return back()->with('success', "Status anggota diubah menjadi {$nextStatus}.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target_table' => ['required', Rule::in(['anggota', 'sponsor'])],
            'id' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['target_table'] === 'sponsor') {
            Sponsor::findOrFail($validated['id'])->delete();
            return back()->with('success', 'Data sponsor berhasil dihapus.');
        }

        Anggota::findOrFail($validated['id'])->delete();

        return back()->with('success', 'Data anggota berhasil dihapus.');
    }
}