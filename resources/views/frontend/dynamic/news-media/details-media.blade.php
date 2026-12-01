@php
    $hideFooter = true;
    $title = $media['title'] ?? 'News & Media Details';
    $subtitle = $media['subtitle'] ?? '';
    $rawDate = $media['date'] ?? '';
    $formattedDate = '';
    if (!empty($rawDate)) {
        try {
            $ts = strtotime($rawDate);
            $formattedDate = $ts ? 'GUWAHATI, ' . date('F j, Y', $ts) . ':' : $rawDate;
        } catch (\Throwable $e) {
            $formattedDate = $rawDate;
        }
    }

    $images = [];
    if (!empty($media['gallery']) && is_array($media['gallery'])) {
        foreach ($media['gallery'] as $img) {
            $imgUrl = is_string($img) ? trim($img) : '';
            if ($imgUrl !== '' && !in_array($imgUrl, $images, true)) {
                $images[] = $imgUrl;
            }
        }
    }

    $rawDescription = trim((string) ($media['description'] ?? ''));
    $inlineDateHtml = !empty($formattedDate)
        ? '<span class="media-detail-date">' . e($formattedDate) . '</span> '
        : '';

    if ($inlineDateHtml !== '' && $rawDescription !== '') {
        if (preg_match('/^(?:\s*<(?:div|p|section|article|main)\b[^>]*>)+/i', $rawDescription, $m)) {
            $descriptionWithDate = $m[0] . $inlineDateHtml . substr($rawDescription, strlen($m[0]));
        } else {
            $descriptionWithDate = $inlineDateHtml . $rawDescription;
        }
    } else {
        $descriptionWithDate = $inlineDateHtml . $rawDescription;
    }
@endphp

@extends('frontend.master')

@section('title', $title . ' : Royal Global University')
@section('meta_keywords', 'News, Media, Royal Global University')

@section('content')
    @php $hideFooter = true; @endphp
    <style>
        .elementor-1115,
        footer,
        #footer,
        .kd-footer-1-top,
        .site-footer {
            display: none !important;
        }

        .media-detail-wrapper {
            background-image: url(/mobile-assets/all-faculty/bg.svg);
            background-size: cover;
            background-position: center top;
            min-height: 100vh;
            padding-bottom: clamp(32px, 5vw, 64px);
            overflow-x: hidden;
        }

        .media-detail-container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: clamp(20px, 3.5vw, 44px) clamp(14px, 4vw, 48px) 0;
        }

        .media-detail-title {
            color: #27467A;
            font-size: clamp(1.35rem, 2.5vw, 2rem);
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .media-detail-subtitle {
            color: #333;
            font-size: clamp(1rem, 1.55vw, 1.3rem);
            font-weight: 500;
            line-height: 1.45;
            margin-top: clamp(8px, 1.5vw, 14px);
            margin-bottom: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .media-detail-gallery {
            margin-top: clamp(18px, 3vw, 32px);
            margin-bottom: clamp(18px, 3vw, 32px);
        }

        .media-detail-gallery-col {
            text-align: center;
        }

        .media-detail-gallery-img {
            width: 100%;
            height: clamp(210px, 26vw, 360px);
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #27467A;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            background: #f0f2f5;
            display: inline-block;
            margin: 0 auto;
        }

        .media-detail-content {
            font-size: clamp(1rem, 1.45vw, 1.35rem);
            line-height: 1.7;
            color: #212529;
            text-align: justify;
            text-justify: inter-word;
            word-wrap: break-word;
            overflow-wrap: break-word;
            margin-top: clamp(12px, 2vw, 24px);
        }

        .media-detail-content span,
        .media-detail-content p,
        .media-detail-content div,
        .media-detail-content li {
            font-size: inherit !important;
            line-height: inherit !important;
            max-width: 100%;
        }

        .media-detail-content p {
            margin-bottom: 1rem;
        }

        .media-detail-content img,
        .media-detail-content iframe,
        .media-detail-content table {
            max-width: 100% !important;
            height: auto;
        }

        .media-detail-date {
            color: #d55226 !important;
            font-weight: 700 !important;
            font-size: inherit !important;
            display: inline;
            margin-right: 6px;
        }

        .mobile-header-spacer {
            padding-top: 90px;
        }

        @media (max-width: 991.98px) {
            .media-detail-gallery-img {
                height: clamp(200px, 34vw, 300px);
            }
        }

        @media (max-width: 767.98px) {
            .media-detail-container {
                padding-top: 16px;
            }

            .media-detail-gallery-img {
                height: clamp(190px, 56vw, 270px);
            }

            .media-detail-content {
                line-height: 1.65;
            }
        }

        @media (max-width: 575.98px) {
            .mobile-header-spacer {
                padding-top: 80px;
            }

            .media-detail-container {
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    <section class="media-detail-wrapper">
        <div class="mobile">
            @include('frontend/components/mobileheader')
            <div class="mobile-header-spacer"></div>
        </div>

        <div class="website">
            @include('frontend/components/aheader')
        </div>

        <div id="mediaDetailContainer" class="media-detail-container">
            @if (!empty($media))
                <h2 class="headd2 fw-bold text-center media-detail-title">
                    {{ $media['title'] ?? '' }}
                </h2>

                @if (!empty($subtitle))
                    <h4 class="text-center media-detail-subtitle">
                        {{ $subtitle }}
                    </h4>
                @endif

                @if (!empty($images))
                    <div class="row g-3 justify-content-center text-center media-detail-gallery">
                        @php
                            $imgCount = count($images);
                            $colClass = $imgCount >= 3 ? 'col-12 col-md-4' : 'col-12 col-md-6';
                        @endphp
                        @foreach ($images as $imgUrl)
                            <div class="{{ $colClass }} media-detail-gallery-col text-center">
                                <img class="media-detail-gallery-img" src="{{ $imgUrl }}"
                                    alt="{{ $media['title'] ?? 'Media Image' }}"
                                    onerror="this.closest('.media-detail-gallery-col').remove();">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="para1 text-dark media-detail-content">
                    {!! $descriptionWithDate !!}
                </div>
            @else
                <div id="clientFallbackLoader" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading media details...</span>
                    </div>
                    <p class="mt-3 text-muted">Fetching media details from API...</p>
                </div>
            @endif
        </div>
    </section>

    @if (empty($media) && !empty($mediaId))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('mediaDetailContainer');
                const mediaId = @json($mediaId);

                function formatDate(isoString) {
                    if (!isoString) return '';
                    const d = new Date(isoString);
                    if (isNaN(d.getTime())) return isoString;
                    return 'GUWAHATI, ' + d.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    }) + ':';
                }

                fetch(`/api/media-corner/${encodeURIComponent(mediaId)}?_t=${Date.now()}`, {
                    cache: 'no-store'
                })
                .then(res => res.json())
                .then(json => {
                    if (!json || !json.success || !json.data) {
                        container.innerHTML =
                            '<div class="text-center py-5"><h4 class="text-danger">Media details not found</h4><p class="text-muted">The requested news article could not be loaded.</p></div>';
                        return;
                    }

                    const data = json.data;
                    const images = [];
                    if (Array.isArray(data.gallery)) {
                        data.gallery.forEach(img => {
                            const url = typeof img === 'string' ? img.trim() : '';
                            if (url && !images.includes(url)) images.push(url);
                        });
                    }

                    let galleryHtml = '';
                    if (images.length > 0) {
                        const colClass = images.length >= 3 ? 'col-12 col-md-4' : 'col-12 col-md-6';
                        galleryHtml = `<div class="row g-3 justify-content-center text-center media-detail-gallery">` +
                            images.map(img => `
                                <div class="${colClass} media-detail-gallery-col text-center">
                                    <img class="media-detail-gallery-img" src="${img}" alt="Media Image"
                                        onerror="this.closest('.media-detail-gallery-col').remove();">
                                </div>
                            `).join('') +
                            `</div>`;
                    }

                    const titleEl = document.createElement('h2');
                    titleEl.className = 'headd2 fw-bold text-center media-detail-title';
                    titleEl.textContent = data.title || '';

                    container.innerHTML = '';
                    container.appendChild(titleEl);

                    if (data.subtitle) {
                        const subEl = document.createElement('h4');
                        subEl.className = 'text-center media-detail-subtitle';
                        subEl.textContent = data.subtitle;
                        container.appendChild(subEl);
                    }

                    if (galleryHtml) {
                        const galWrap = document.createElement('div');
                        galWrap.innerHTML = galleryHtml;
                        container.appendChild(galWrap.firstElementChild);
                    }

                    const contentEl = document.createElement('div');
                    contentEl.className = 'para1 text-dark media-detail-content';
                    const rawDesc = (data.description || '').trim();
                    const inlineDateHtml = data.date
                        ? `<span class="media-detail-date">${formatDate(data.date)}</span> `
                        : '';
                    if (inlineDateHtml && rawDesc) {
                        const blockMatch = rawDesc.match(/^(?:\s*<(?:div|p|section|article|main)\b[^>]*>)+/i);
                        contentEl.innerHTML = blockMatch
                            ? blockMatch[0] + inlineDateHtml + rawDesc.slice(blockMatch[0].length)
                            : inlineDateHtml + rawDesc;
                    } else {
                        contentEl.innerHTML = inlineDateHtml + rawDesc;
                    }
                    container.appendChild(contentEl);
                })
                .catch(err => {
                    console.error('Failed to fetch media details:', err);
                    container.innerHTML =
                        '<div class="text-center py-5"><h4 class="text-danger">Unable to load media details</h4><p class="text-muted">Please try again later.</p></div>';
                });
            });
        </script>
    @endif
@endsection
