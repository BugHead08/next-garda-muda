@extends('layouts.app')

@section('title', 'Kegiatan Kami')

@section('content')
<section class="organization-hero">
    <div class="container">
        <h1>Momen Kebersamaan <span class="highlight">Karang Taruna</span></h1>
        <p>Dokumentasi berbagai aktivitas, program kerja, dan kebersamaan pemuda Karang Taruna Gardenia.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="gallery-grid gallery-grid--top">
            @foreach ($galeri_kegiatan as $item)
                @php
                    $slides = is_array($item['slides'] ?? null) ? $item['slides'] : [];
                    $hasSlideshow = count($slides) > 0;
                    $showExternalLabel = !empty($item['show_photo']) && !empty($item['tag']);
                    $showFbComments = !empty($item['show_photo']) && empty($item['is_next_event']);
                    $postId = (string) ($item['id'] ?? 'post');
                    $postState = $initial_social_states[$postId] ?? [
                        'likes' => 0,
                        'liked' => false,
                        'comments' => [],
                        'db_ok' => false,
                    ];

                    $tagText = trim((string) ($item['tag'] ?? ''));
                    $tagLower = strtolower($tagText);
                    $isCreativeTag = str_contains($tagLower, 'creative');

                    $defaultImgAsset = $isCreativeTag
                        ? 'resources/images/icon-creative-idea.png'
                        : 'resources/images/icon-sosial-public.png';
                    $tagImgSrc = !empty($item['tag_icon'])
                        ? Vite::asset((string) $item['tag_icon'])
                        : Vite::asset($defaultImgAsset);

                    $defaultBiIcon = $isCreativeTag ? 'bi-lightbulb-fill' : 'bi-people-fill';
                    $tagBiIcon = trim((string) ($item['tag_bi_icon'] ?? '')) ?: $defaultBiIcon;

                    $eventIconSrc = !empty($item['event_icon'])
                        ? Vite::asset((string) $item['event_icon'])
                        : Vite::asset('resources/images/icon-calender.png');

                    $locationIconSrc = !empty($item['location_icon'])
                        ? Vite::asset((string) $item['location_icon'])
                        : Vite::asset('resources/images/icon-location.png');
                @endphp

                <div class="gallery-column">
                    @if ($showExternalLabel)
                        <div class="gallery-outside-label">
                            <span class="gallery-tag gallery-tag--outside {{ $isCreativeTag ? 'gallery-tag--creative' : 'gallery-tag--sosial' }}">
                                <span class="gallery-outside-icon" aria-hidden="true">
                                    <img
                                        src="{{ $tagImgSrc }}"
                                        alt="{{ $tagText }}"
                                        onerror="this.style.display='none';if(this.nextElementSibling){this.nextElementSibling.style.display='inline-flex';}"
                                    >
                                    <i class="bi {{ $tagBiIcon }}" style="display:none;"></i>
                                </span>
                                <span>{{ $tagText }}</span>
                            </span>
                        </div>
                    @endif

                    <article class="gallery-card {{ !empty($item['is_next_event']) ? 'gallery-card--event' : '' }}">
                        @if (!empty($item['show_photo']))
                            @if ($hasSlideshow)
                                <div class="gallery-thumb js-slideshow" data-slideshow data-slide-count="{{ count($slides) }}">
                                    <div class="js-slides-track slideshow-track">
                                        @foreach ($slides as $sIdx => $slide)
                                            @php
                                                $slideSrc = !empty($slide['src'])
                                                    ? Vite::asset((string) $slide['src'])
                                                    : '';
                                                $slideFallback = !empty($slide['fallback_src'])
                                                    ? Vite::asset((string) $slide['fallback_src'])
                                                    : '';
                                            @endphp
                                            <div class="slideshow-slide js-slide {{ $sIdx === 0 ? 'is-active' : '' }}">
                                                <img
                                                    src="{{ $slideSrc }}"
                                                    data-fallback-src="{{ $slideFallback }}"
                                                    alt="{{ (string) ($slide['alt'] ?? '') }}"
                                                    onerror="if(this.dataset.fallbackSrc && !this.dataset.triedFallback){this.dataset.triedFallback='1';this.src=this.dataset.fallbackSrc;}"
                                                >
                                            </div>
                                        @endforeach
                                    </div>

                                    @if (count($slides) > 1)
                                        <div class="js-slide-dots slideshow-dots">
                                            @foreach ($slides as $sIdx => $_)
                                                <span
                                                    class="js-slide-dot js-dot slideshow-dot {{ $sIdx === 0 ? 'is-active' : '' }}"
                                                    data-index="{{ $sIdx }}"
                                                ></span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @else
                                @php
                                    $itemImgSrc = !empty($item['gambar'])
                                        ? Vite::asset((string) $item['gambar'])
                                        : '';
                                    $itemFallback = !empty($item['fallback_gambar'])
                                        ? Vite::asset((string) $item['fallback_gambar'])
                                        : '';
                                @endphp
                                <div class="gallery-thumb">
                                    <img
                                        src="{{ $itemImgSrc }}"
                                        data-fallback-src="{{ $itemFallback }}"
                                        alt="{{ (string) ($item['alt'] ?? '') }}"
                                        onerror="if(this.dataset.fallbackSrc && !this.dataset.triedFallback){this.dataset.triedFallback='1';this.src=this.dataset.fallbackSrc;}"
                                    >
                                </div>
                            @endif
                        @endif

                        <div class="gallery-body">
                            @if ($showFbComments)
                                <div class="fb-box fb-box--embedded js-fb-post" data-post-id="{{ $postId }}">
                                    <div class="fb-stats-bar">
                                        <span class="fb-likes-info">
                                            <span class="fb-like-badge"><i class="bi bi-hand-thumbs-up-fill"></i></span>
                                            <span class="js-like-count">{{ (int) ($postState['likes'] ?? 0) }}</span> Suka
                                        </span>
                                        <span><span class="js-comment-count">{{ count($postState['comments'] ?? []) }}</span> Komentar</span>
                                    </div>

                                    <div class="fb-action-bar">
                                        <button type="button" class="fb-action-btn js-like-btn {{ !empty($postState['liked']) ? 'is-liked' : '' }}">
                                            <i class="bi {{ !empty($postState['liked']) ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }}"></i> Suka
                                        </button>
                                        <button type="button" class="fb-action-btn js-focus-comment-btn">
                                            <i class="bi bi-chat-left"></i> Komentar
                                        </button>
                                    </div>

                                    <form class="fb-write-form js-comment-form">
                                        <span class="fb-avatar fb-avatar-user">
                                            <i class="bi bi-person-fill"></i>
                                        </span>
                                        <div class="fb-write-inputs">
                                            <input
                                                type="text"
                                                class="fb-name-input js-comment-name"
                                                placeholder="Nama kamu (opsional)"
                                                maxlength="60"
                                            >
                                            <div class="fb-composer">
                                                <input
                                                    type="text"
                                                    class="fb-text-input js-comment-input"
                                                    placeholder="Tulis komentar..."
                                                    required
                                                >
                                                <button type="submit" class="fb-send-btn" title="Kirim komentar" aria-label="Kirim komentar">
                                                    <i class="bi bi-send-fill"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="fb-comment-list js-comment-list">
                                        @foreach ($postState['comments'] ?? [] as $cIdx => $c)
                                            @php
                                                $cId = (int) ($c['id'] ?? 0);
                                                $cAuthor = (string) ($c['author_name'] ?? $c['author'] ?? 'Warga Gardenia');
                                                $cText = (string) ($c['comment_text'] ?? $c['text'] ?? '');
                                                $cTime = (string) ($c['created_at'] ?? $c['time'] ?? 'Baru saja');
                                                $canDelete = !empty($c['can_delete']);
                                                $parts = preg_split('/\s+/', trim($cAuthor)) ?: [];
                                                $initials = '';
                                                foreach (array_slice($parts, 0, 2) as $pt) {
                                                    if ($pt !== '') {
                                                        $initials .= strtoupper(mb_substr($pt, 0, 1));
                                                    }
                                                }
                                                if ($initials === '') {
                                                    $initials = 'WG';
                                                }
                                            @endphp
                                            <div class="fb-comment-item" data-comment-id="{{ $cId }}" data-comment-index="{{ (int) $cIdx }}">
                                                <span class="fb-avatar fb-comment-avatar">{{ $initials }}</span>
                                                <div class="fb-comment-body">
                                                    <div class="fb-bubble">
                                                        <div class="fb-comment-author">{{ $cAuthor }}</div>
                                                        <p>{{ $cText }}</p>
                                                    </div>
                                                    <div class="fb-comment-meta">
                                                        <span>{{ $cTime }}</span>
                                                        @if ($canDelete)
                                                            <button
                                                                type="button"
                                                                class="fb-mini-like js-delete-comment-btn"
                                                                data-comment-id="{{ $cId }}"
                                                                data-comment-index="{{ (int) $cIdx }}"
                                                                style="color:#dc2626;"
                                                            >
                                                                Hapus
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (!empty($item['is_next_event']))
                                <div class="event-card-header">
                                    <span class="event-header-icon" aria-hidden="true">
                                        <img
                                            src="{{ $eventIconSrc }}"
                                            alt="Next Event"
                                            onerror="this.style.display='none';if(this.nextElementSibling){this.nextElementSibling.style.display='inline-flex';}"
                                        >
                                        <i class="bi bi-calendar-event-fill" style="display:none;"></i>
                                    </span>
                                    <div class="event-header-copy">
                                        <h3>Next Event</h3>
                                        <p>Jadwal Kegiatan Next Garda Muda mendatang.</p>
                                    </div>
                                </div>

                                <div class="event-schedule-wrap">
                                    @if (empty($jadwal_events))
                                        <div class="event-empty-box">
                                            <span class="event-empty-icon" aria-hidden="true">
                                                <i class="bi bi-calendar2-check"></i>
                                            </span>
                                            <span>Belum ada jadwal event baru.</span>
                                        </div>
                                    @else
                                        <div class="event-schedule-list">
                                            @foreach ($jadwal_events as $ev)
                                                <div class="event-schedule-item">
                                                    <div class="event-date-box">
                                                        {{ (string) ($ev['tanggal_kotak'] ?? '') }}
                                                    </div>
                                                    <div class="event-detail-box">
                                                        <div class="event-title">{{ (string) ($ev['nama_event'] ?? '') }}</div>
                                                        <div class="event-submeta">
                                                            {{ (string) ($ev['hari'] ?? '') }} · {{ (string) ($ev['waktu'] ?? '') }}
                                                        </div>
                                                        <div class="event-location">
                                                            <span class="event-location-icon" aria-hidden="true">
                                                                <img
                                                                    src="{{ $locationIconSrc }}"
                                                                    alt=""
                                                                    onerror="this.style.display='none';if(this.nextElementSibling){this.nextElementSibling.style.display='inline-flex';}"
                                                                >
                                                                <i class="bi bi-geo-alt-fill" style="display:none;"></i>
                                                            </span>
                                                            <span>{{ (string) ($ev['lokasi_event'] ?? '') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </article>

                    @if (!empty($item['is_next_event']) && !empty($sosial_media_resmi))
                        @php
                            $filteredSocials = collect($sosial_media_resmi)->reject(function ($soc) {
                                $key = strtolower((string) ($soc['key'] ?? ''));
                                $nama = strtolower((string) ($soc['nama'] ?? ''));
                                $icon = strtolower((string) ($soc['icon'] ?? ''));

                                return str_contains($key, 'whatsapp')
                                    || $key === 'wa'
                                    || str_contains($nama, 'whatsapp')
                                    || str_contains($icon, 'whatsapp');
                            })->values();
                        @endphp

                        @if ($filteredSocials->isNotEmpty())
                            <aside class="social-card" aria-label="Follow Our Social Media">
                                <span class="social-kicker">WE ARE SOCIAL</span>
                                <h3 class="social-heading">Follow us on social media</h3>
                                <p class="social-subheading">Ikuti update kegiatan, dokumentasi, dan agenda terbaru Karang Taruna Gardenia.</p>

                                <div class="social-tiles">
                                    @foreach ($filteredSocials as $soc)
                                        <a
                                            href="{{ (string) ($soc['url'] ?? '#') }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="{{ (string) (($soc['nama'] ?? '') . ' - ' . ($soc['handle'] ?? '')) }}"
                                            aria-label="{{ (string) (($soc['nama'] ?? '') . ' - ' . ($soc['handle'] ?? '')) }}"
                                            class="social-tile social-tile--{{ (string) ($soc['key'] ?? '') }}"
                                        >
                                            <span class="social-tile-box">
                                                <i class="bi {{ (string) ($soc['icon'] ?? 'bi-share') }}"></i>
                                            </span>
                                            <span class="social-tile-label">{{ (string) ($soc['nama'] ?? '') }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </aside>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<div id="orgDeleteModal" class="reg-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="orgDeleteModalTitle">
    <div class="reg-modal-card" style="max-width:390px;padding:28px 24px 24px;">
        <div class="reg-modal-icon" style="width:56px;height:56px;margin-bottom:14px;background:linear-gradient(135deg,#fee2e2 0%,#fecaca 100%);color:#dc2626;box-shadow:0 10px 22px rgba(220,38,38,0.16);font-size:24px;">
            <i class="bi bi-trash3-fill"></i>
        </div>
        <div class="reg-modal-badge" style="background:#fef2f2;color:#dc2626;border-color:#fecaca;margin-bottom:8px;">
            Hapus Komentar
        </div>
        <h3 id="orgDeleteModalTitle" style="font-size:20px;margin-bottom:6px;">Hapus komentar ini?</h3>
        <p id="orgDeleteModalPreview" style="font-size:13px;font-weight:500;letter-spacing:0;color:#64748b;margin-bottom:18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 12px;text-align:left;max-height:84px;overflow:auto;"></p>

        <div class="reg-modal-actions" style="gap:8px;">
            <button
                type="button"
                id="orgCancelDeleteBtn"
                style="padding:10px 18px;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-family:inherit;font-size:13.5px;font-weight:600;cursor:pointer;"
            >
                Batal
            </button>
            <button
                type="button"
                id="orgConfirmDeleteBtn"
                style="display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;border:none;background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);color:#ffffff;font-family:inherit;font-size:13.5px;font-weight:600;cursor:pointer;box-shadow:0 8px 18px rgba(220,38,38,0.24);"
            >
                <i class="bi bi-trash3"></i> Hapus Komentar
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/organisasi.js')
@endpush