<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\OrganisasiComment;
use App\Models\OrganisasiLike;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrganisasiController extends Controller
{
    private const VISITOR_COOKIE = 'kt_visitor_key';
    private const OWNER_COOKIE = 'kt_owner_token';

    public function index(Request $request)
    {
        [$visitorKey, $isNewVisitor] = $this->resolveKey($request, self::VISITOR_COOKIE);
        [$ownerToken, $isNewOwner] = $this->resolveKey($request, self::OWNER_COOKIE);

        $events = Event::orderBy('tanggal_event', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $jadwal_events = $events->map(function (Event $event) {
            $tgl = $event->tanggal_event ? Carbon::parse($event->tanggal_event) : null;

            return [
                'tanggal_kotak' => $tgl ? $tgl->locale('id')->translatedFormat("d\nM") : 'EVENT',
                'nama_event' => (string) $event->nama_event,
                'hari' => $tgl ? $tgl->locale('id')->translatedFormat('l, d F Y') : '-',
                'waktu' => (string) ($event->waktu_event ?: 'Menyesuaikan'),
                'lokasi_event' => (string) ($event->lokasi_event ?: 'Cluster Gardenia'),
            ];
        })->all();

        $galeri_kegiatan = [
            [
                'id' => 'creative-idea',
                'tag' => 'Creative Idea',
                'tag_icon' => 'resources/images/icon-creative-idea.png',
                'tag_bi_icon' => 'bi-lightbulb-fill',
                'show_photo' => true,
                'is_next_event' => false,
                'slides' => [
                    [
                        'src' => 'resources/images/Creative-Idea 1.jpeg',
                        'alt' => 'Dokumentasi Creative Idea 1 Karang Taruna Gardenia',
                    ],
                    [
                        'src' => 'resources/images/Creative-Idea 2.jpeg',
                        'alt' => 'Dokumentasi Creative Idea 2 Karang Taruna Gardenia',
                    ],
                    [
                        'src' => 'resources/images/Creative-Idea 3.jpeg',
                        'alt' => 'Dokumentasi Creative Idea 3 Karang Taruna Gardenia',
                    ],
                    [
                        'src' => 'resources/images/Creative Idea 4.jpeg',
                        'alt' => 'Dokumentasi Creative Idea 4 Karang Taruna Gardenia',
                    ],
                ],
            ],
            [
                'id' => 'sosial-public',
                'tag' => 'Sosial & Public',
                'tag_icon' => 'resources/images/icon-sosial-public.png',
                'tag_bi_icon' => 'bi-people-fill',
                'show_photo' => true,
                'is_next_event' => false,
                'gambar' => 'resources/images/Sosial-Public 1.jpeg',
                'alt' => 'Dokumentasi Sosial & Public Karang Taruna Gardenia',
            ],
            [
                'id' => 'next-event',
                'tag' => '',
                'show_photo' => false,
                'is_next_event' => true,
                'event_icon' => 'resources/images/icon-calender.png',
                'location_icon' => 'resources/images/icon-location.png',
                'judul' => 'Next Event & Agenda',
                'deskripsi' => 'Jadwal kegiatan dan agenda mendatang Karang Taruna Gardenia.',
            ],
        ];

        $sosial_media_resmi = [
            [
                'key' => 'instagram',
                'nama' => 'Instagram',
                'handle' => '@nextgardamuda',
                'icon' => 'bi-instagram',
                'url' => '#',
            ],
            [
                'key' => 'tiktok',
                'nama' => 'TikTok',
                'handle' => '@nextgardamuda',
                'icon' => 'bi-tiktok',
                'url' => '#',
            ],
            [
                'key' => 'youtube',
                'nama' => 'YouTube',
                'handle' => 'NEXT Garda Muda',
                'icon' => 'bi-youtube',
                'url' => '#',
            ],
            [
                'key' => 'whatsapp',
                'nama' => 'WhatsApp',
                'handle' => 'Garda Muda Gardenia',
                'icon' => 'bi-whatsapp',
                'url' => '#',
            ],
        ];

        $initial_social_states = [];
        foreach ($galeri_kegiatan as $item) {
            if (!empty($item['show_photo']) && empty($item['is_next_event'])) {
                $pid = (string) $item['id'];
                $payload = $this->buildPostPayload($pid, $visitorKey, $ownerToken);
                $initial_social_states[$pid] = [
                    'likes' => $payload['likes_count'],
                    'liked' => $payload['liked'],
                    'comments' => $payload['comments'],
                    'db_ok' => true,
                ];
            }
        }

        $response = response()->view('organisasi.index', compact(
            'galeri_kegiatan',
            'jadwal_events',
            'sosial_media_resmi',
            'initial_social_states'
        ));

        if ($isNewVisitor) {
            $response->cookie(self::VISITOR_COOKIE, $visitorKey, 60 * 24 * 365);
        }

        if ($isNewOwner) {
            $response->cookie(self::OWNER_COOKIE, $ownerToken, 60 * 24 * 365);
        }

        return $response;
    }

    public function events(): JsonResponse
    {
        $events = Event::orderBy('tanggal_event', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (Event $event) {
                return [
                    'id' => $event->id,
                    'tanggal_event' => optional($event->tanggal_event)->format('Y-m-d'),
                    'nama_event' => $event->nama_event,
                    'waktu_event' => $event->waktu_event,
                    'lokasi_event' => $event->lokasi_event,
                ];
            });

        return response()->json([
            'ok' => true,
            'events' => $events,
        ]);
    }

    public function handleAction(Request $request): JsonResponse
    {
        $action = (string) ($request->input('action') ?: $request->query('action', 'fetch'));

        [$visitorKey, $isNewVisitor] = $this->resolveKey($request, self::VISITOR_COOKIE);
        [$ownerToken, $isNewOwner] = $this->resolveKey($request, self::OWNER_COOKIE);

        $response = match ($action) {
            'fetch' => $this->fetchPostState($request, $visitorKey, $ownerToken),
            'toggle_like' => $this->toggleLike($request, $visitorKey, $ownerToken),
            'add_comment' => $this->addComment($request, $visitorKey, $ownerToken),
            'delete_comment' => $this->deleteComment($request, $visitorKey, $ownerToken),
            default => response()->json([
                'ok' => false,
                'message' => 'Aksi tidak dikenali.',
            ], 400),
        };

        if ($isNewVisitor) {
            $response->cookie(self::VISITOR_COOKIE, $visitorKey, 60 * 24 * 365);
        }

        if ($isNewOwner) {
            $response->cookie(self::OWNER_COOKIE, $ownerToken, 60 * 24 * 365);
        }

        return $response;
    }

    private function resolveKey(Request $request, string $cookieName): array
    {
        $existing = (string) $request->cookie($cookieName, '');
        if ($existing !== '' && preg_match('/^[a-zA-Z0-9_-]{16,64}$/', $existing)) {
            return [$existing, false];
        }

        $generated = Str::random(32);
        return [$generated, true];
    }

    private function sanitizePostId(Request $request): string
    {
        $raw = (string) ($request->input('post_id') ?: $request->query('post_id', ''));
        $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', $raw);
        return substr((string) $clean, 0, 64);
    }

    private function buildPostPayload(string $postId, string $visitorKey, string $ownerToken): array
    {
        $likesCount = OrganisasiLike::where('post_id', $postId)->count();
        $liked = OrganisasiLike::where('post_id', $postId)
            ->where('visitor_key', $visitorKey)
            ->exists();

        $comments = OrganisasiComment::where('post_id', $postId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (OrganisasiComment $comment) use ($ownerToken) {
                return [
                    'id' => $comment->id,
                    'author_name' => $comment->author_name ?: 'Warga Gardenia',
                    'comment_text' => $comment->comment_text,
                    'created_at' => $comment->created_at
                        ? Carbon::parse($comment->created_at)->locale('id')->diffForHumans()
                        : 'Baru saja',
                    'can_delete' => $ownerToken !== '' && hash_equals((string) $comment->owner_token, $ownerToken),
                ];
            })
            ->values();

        return [
            'ok' => true,
            'post_id' => $postId,
            'likes_count' => $likesCount,
            'liked' => $liked,
            'comments' => $comments,
        ];
    }

    private function fetchPostState(Request $request, string $visitorKey, string $ownerToken): JsonResponse
    {
        $postId = $this->sanitizePostId($request);
        if ($postId === '') {
            return response()->json([
                'ok' => false,
                'message' => 'post_id wajib diisi.',
            ], 422);
        }

        return response()->json($this->buildPostPayload($postId, $visitorKey, $ownerToken));
    }

    private function toggleLike(Request $request, string $visitorKey, string $ownerToken): JsonResponse
    {
        $postId = $this->sanitizePostId($request);
        if ($postId === '') {
            return response()->json([
                'ok' => false,
                'message' => 'post_id wajib diisi.',
            ], 422);
        }

        $existing = OrganisasiLike::where('post_id', $postId)
            ->where('visitor_key', $visitorKey)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            OrganisasiLike::firstOrCreate(
                [
                    'post_id' => $postId,
                    'visitor_key' => $visitorKey,
                ],
                [
                    'created_at' => now(),
                ]
            );
        }

        return response()->json($this->buildPostPayload($postId, $visitorKey, $ownerToken));
    }

    private function addComment(Request $request, string $visitorKey, string $ownerToken): JsonResponse
    {
        $postId = $this->sanitizePostId($request);
        $authorName = trim((string) $request->input('author_name', ''));
        $commentText = trim((string) $request->input('comment_text', ''));

        if ($postId === '') {
            return response()->json([
                'ok' => false,
                'message' => 'post_id wajib diisi.',
            ], 422);
        }

        if ($commentText === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Komentar tidak boleh kosong.',
            ], 422);
        }

        if (mb_strlen($commentText) > 500) {
            return response()->json([
                'ok' => false,
                'message' => 'Komentar maksimal 500 karakter.',
            ], 422);
        }

        $finalAuthor = $authorName !== ''
            ? mb_substr($authorName, 0, 80)
            : 'Warga Gardenia';

        OrganisasiComment::create([
            'post_id' => $postId,
            'owner_token' => $ownerToken,
            'author_name' => $finalAuthor,
            'comment_text' => $commentText,
            'created_at' => now(),
        ]);

        return response()->json($this->buildPostPayload($postId, $visitorKey, $ownerToken));
    }

    private function deleteComment(Request $request, string $visitorKey, string $ownerToken): JsonResponse
    {
        $postId = $this->sanitizePostId($request);
        $commentId = (int) $request->input('comment_id', 0);

        if ($postId === '' || $commentId <= 0) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter tidak valid.',
            ], 422);
        }

        $comment = OrganisasiComment::where('id', $commentId)
            ->where('post_id', $postId)
            ->first();

        if (!$comment) {
            return response()->json([
                'ok' => false,
                'message' => 'Komentar tidak ditemukan.',
            ], 404);
        }

        if ($ownerToken === '' || !hash_equals((string) $comment->owner_token, $ownerToken)) {
            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak berhak menghapus komentar ini.',
            ], 403);
        }

        $comment->delete();

        return response()->json($this->buildPostPayload($postId, $visitorKey, $ownerToken));
    }
}