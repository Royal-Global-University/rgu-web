@extends('frontend.master')

@section('title', 'News & Media : Royal Global University')

@section('content')
    <style>
        /* Glass Loader Styling */
        .rgu-glass-loader-overlay {
            position: relative;
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .rgu-glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 30px 45px;
            text-align: center;
            max-width: 420px;
        }

        .rgu-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(225, 88, 37, 0.2);
            border-top-color: #E15825;
            border-radius: 50%;
            animation: rgu-spin 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55) infinite;
            margin: 0 auto 16px;
        }

        @keyframes rgu-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .rgu-glass-title {
            color: #27467A;
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 6px;
        }

        .rgu-glass-subtitle {
            color: #666;
            font-size: 0.9rem;
            margin: 0;
        }

        /* News Card Styling */
        .news-card-item {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .news-card-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.1) !important;
        }

        .news-img {
            width: 100%;
            height: 270px;
            object-fit: cover;
            border-radius: 8px;
            background: #f0f2f5;
        }

        .news-title {
            color: #264273;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.35;
        }

        .news-summary {
            font-size: 17px !important;
            font-weight: 600;
            color: #333;
            margin-top: 6px;
            margin-bottom: 8px;
        }

        .news-desc {
            color: #4a4a4a;
            font-size: 16px;
            line-height: 1.6;
            text-align: justify;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 8px;
        }

        .news-date {
            color: #d55226;
            font-weight: 700;
            margin-right: 6px;
        }

        .news-read-btn {
            background-color: #FF9A1E;
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 8px;
            padding: 7px 18px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .news-read-btn:hover {
            background-color: #e08212;
            color: #fff;
            transform: translateY(-1px);
        }

        /* Numbered Pagination Buttons */
        .page-num-btn {
            min-width: 38px;
            height: 36px;
            padding: 4px 12px;
            border-radius: 6px;
            border: 1px solid #ced4da;
            background: #fff;
            color: #27467A;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .page-num-btn:hover {
            background: #f0f4fa;
            color: #27467A;
            border-color: #27467A;
        }

        .page-num-btn.active {
            background: #27467A;
            color: #fff;
            border-color: #27467A;
        }
    </style>

    <section style="background-image: url(/mobile-assets/all-faculty/bg.svg); background-size: cover;">
        <div class="mobile">
            @include('frontend/components/mobileheader')
            <img style="padding-top: 100px; position: relative;" src="/mobile-assets/media-corner/media-corner-mob.png"
                alt="Media Corner" />
        </div>

        <div class="website">
            <!--head image Section-->
            @include('frontend/components/aheader')
            <img src="/mobile-assets/media-corner/media-corner-web.png" alt="Media Corner" />
        </div>

        <div class="container">
            <div class="row text-center mb-3">
                <div class="col-lg-4 mt-4">
                    <a href="{{ route('news-media') }}">
                        <button class="btn btn-block headd3 shadow"
                            style="background-color:#264273; color:white; height: 60px; width: 100%;">RGU News</button>
                    </a>
                </div>
                <div class="col-lg-4 mt-4">
                    <a href="/press-coverage">
                        <button class="btn btn-block headd3 shadow"
                            style="background-color:#6c757d; color:white; height: 60px; width: 100%;">Press
                            Coverage</button>
                    </a>
                </div>
                <div class="col-12 col-md-4 mt-4">
                    <a href="#">
                        <button class="btn btn-block headd3 shadow"
                            style="background-color:#6c757d; color:white; height: 60px; width: 100%;">Video</button>
                    </a>
                </div>
            </div>
        </div>
        <hr>

        <div class="container" style="padding: 10px 15px 40px;">
            {{-- Search Input --}}
            <div class="row mb-4">
                <div class="col-12 col-md-6 mb-2">
                    <input type="text" id="searchInput" placeholder="Search news by title or content..."
                        style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #ced4da; box-shadow: 0 2px 5px rgba(0,0,0,0.03);">
                </div>
            </div>

            {{-- Glass Loader --}}
            <div id="mediaLoader" class="rgu-glass-loader-overlay">
                <div class="rgu-glass-card">
                    <div class="rgu-spinner"></div>
                    <div id="loaderStatus" class="rgu-glass-title">Loading media updates...</div>
                    <p class="rgu-glass-subtitle">Fetching latest news from API</p>
                </div>
            </div>

            {{-- Dynamic News Items Container --}}
            <div id="newsContainer" class="row d-none"></div>

            {{-- Pagination Controls (10 items per page) --}}
            <div id="paginationControls" class="d-none d-flex flex-column align-items-center mt-4 mb-5">
                <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap mb-2">
                    <button type="button" id="prevPage" class="btn btn-outline-secondary px-3 py-1"
                        style="border-radius: 6px;">Prev</button>
                    <div id="pageNumberButtons" class="d-inline-flex gap-1 flex-wrap justify-content-center"></div>
                    <button type="button" id="nextPage" class="btn btn-outline-secondary px-3 py-1"
                        style="border-radius: 6px;">Next</button>
                </div>
                <div id="paginationInfo" class="text-muted small mt-1"></div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const newsContainer = document.getElementById('newsContainer');
            const mediaLoader = document.getElementById('mediaLoader');
            const loaderStatus = document.getElementById('loaderStatus');
            const paginationControls = document.getElementById('paginationControls');
            const searchInput = document.getElementById('searchInput');
            const prevBtn = document.getElementById('prevPage');
            const nextBtn = document.getElementById('nextPage');
            const pageNumberButtons = document.getElementById('pageNumberButtons');
            const paginationInfo = document.getElementById('paginationInfo');

            let allNewsData = [];
            const itemsPerPage = 10;
            let currentPage = 1;

            function escapeHtml(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function stripHtml(html) {
                if (!html) return '';
                const div = document.createElement('div');
                div.innerHTML = html;
                return (div.textContent || div.innerText || '').replace(/\s+/g, ' ').trim();
            }

            function formatMediaDate(isoString) {
                if (!isoString) return '';
                try {
                    const d = new Date(isoString);
                    if (isNaN(d.getTime())) return isoString;
                    const options = {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    return 'Guwahati, ' + d.toLocaleDateString('en-US', options) + ':';
                } catch (e) {
                    return isoString;
                }
            }

            function slugifyTitle(title) {
                if (!title) return '';
                return String(title)
                    .replace(/[\u2018\u2019'`]/g, '')
                    .normalize('NFKD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            function getFilteredNews() {
                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                if (!query) return allNewsData;

                return allNewsData.filter(item => {
                    const title = (item.title || '').toLowerCase();
                    const subtitle = (item.subtitle || '').toLowerCase();
                    const desc = stripHtml(item.description || '').toLowerCase();
                    return title.includes(query) || subtitle.includes(query) || desc.includes(query);
                });
            }

            function renderPagination(totalItems, totalPages) {
                if (totalItems === 0) {
                    paginationControls.classList.add('d-none');
                    return;
                }

                paginationControls.classList.remove('d-none');
                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= totalPages;

                const startItem = (currentPage - 1) * itemsPerPage + 1;
                const endItem = Math.min(currentPage * itemsPerPage, totalItems);
                if (paginationInfo) {
                    paginationInfo.textContent = `Showing ${startItem}–${endItem} of ${totalItems} news (${itemsPerPage} per page)`;
                }

                let buttonsHtml = '';
                for (let i = 1; i <= totalPages; i++) {
                    buttonsHtml += `<button type="button" class="page-num-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
                }
                pageNumberButtons.innerHTML = buttonsHtml;

                pageNumberButtons.querySelectorAll('.page-num-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const targetPage = Number(this.getAttribute('data-page'));
                        if (targetPage && targetPage !== currentPage) {
                            goToPage(targetPage);
                        }
                    });
                });
            }

            function renderCurrentPage() {
                const filtered = getFilteredNews();
                const totalPages = Math.ceil(filtered.length / itemsPerPage) || 1;
                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;
                const pageItems = filtered.slice(start, end);

                if (pageItems.length === 0) {
                    newsContainer.innerHTML =
                        '<div class="col-12 text-center text-muted p-5 bg-white rounded shadow-sm"><h4>No matching news found</h4><p>Try searching with another keyword.</p></div>';
                    paginationControls.classList.add('d-none');
                    return;
                }

                let html = '';
                pageItems.forEach((item, index) => {
                    const mediaId = item._id || item.id || '';
                    const dateFormatted = escapeHtml(formatMediaDate(item.date));
                    const title = escapeHtml(item.title || '');
                    const subtitle = escapeHtml(item.subtitle || '');
                    const cleanDesc = escapeHtml(stripHtml(item.description || item.subtitle || ''));
                    const itemImage = escapeHtml(
                        item.headImage ||
                        (Array.isArray(item.gallery) && item.gallery[0] ? item.gallery[0] : '') ||
                        '/new-web/assets/media-corner/media/nov/4.jpeg'
                    );
                    const mediaSlug = item.slug || slugifyTitle(item.title || '') || mediaId;
                    const detailUrl = `/news-media/${encodeURIComponent(mediaSlug)}`;

                    html += `
                        <div class="col-12 mb-4 news-card-wrapper" data-id="${escapeHtml(mediaId)}" data-serial="${escapeHtml(item.serialNo ?? (start + index + 1))}">
                            <div class="card shadow-sm news-card-item">
                                <div class="row p-3 g-0">
                                    <div class="col-12 col-md-4">
                                        <a href="${detailUrl}">
                                            <img class="news-img rounded shadow-sm border" src="${itemImage}"
                                                alt="${title}" loading="lazy"
                                                onerror="this.onerror=null; this.src='/new-web/assets/media-corner/media/nov/4.jpeg';">
                                        </a>
                                    </div>
                                    <div class="col-12 col-md-8 ps-md-3 pt-3 pt-md-0 d-flex flex-column justify-content-between">
                                        <div>
                                            <h2 class="news-title">
                                                <a href="${detailUrl}" style="color: inherit; text-decoration: none;">${title}</a>
                                            </h2>
                                            ${subtitle ? `<p class="news-summary">${subtitle}</p>` : ''}
                                            <p class="news-desc">
                                                <strong class="news-date">${dateFormatted}</strong>
                                                <span>${cleanDesc}</span>
                                            </p>
                                        </div>
                                        <div class="pt-2">
                                            <a href="${detailUrl}" class="news-read-btn">
                                                Read More +
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                newsContainer.innerHTML = html;
                renderPagination(filtered.length, totalPages);
            }

            function goToPage(page) {
                currentPage = page;
                renderCurrentPage();
                const containerTop = newsContainer.getBoundingClientRect().top + window.scrollY - 120;
                window.scrollTo({
                    top: Math.max(0, containerTop),
                    behavior: 'smooth'
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    if (currentPage > 1) {
                        goToPage(currentPage - 1);
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    const totalPages = Math.ceil(getFilteredNews().length / itemsPerPage);
                    if (currentPage < totalPages) {
                        goToPage(currentPage + 1);
                    }
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    currentPage = 1;
                    renderCurrentPage();
                });
            }

            // Fetch all media items from MediaController (/api/media-corner -> https://admin.rgu.ac/api/website/media-corner/)
            if (loaderStatus) loaderStatus.textContent = 'Connecting to Media API...';

            fetch('/api/media-corner?_t=' + Date.now(), {
                cache: 'no-store',
                headers: {
                    'Cache-Control': 'no-cache, no-store, must-revalidate',
                    'Pragma': 'no-cache'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP error ' + res.status);
                return res.json();
            })
            .then(json => {
                const items = (json && json.success && Array.isArray(json.data)) ? json.data : [];

                if (mediaLoader) mediaLoader.classList.add('d-none');
                newsContainer.classList.remove('d-none');

                if (items.length === 0) {
                    newsContainer.innerHTML =
                        '<div class="col-12 text-center text-muted p-5 bg-white rounded shadow-sm"><h4>No media items available at the moment.</h4></div>';
                    return;
                }

                // Sort by serialNo descending (highest serialNo first: 20, 19, ..., 1)
                items.sort((a, b) => {
                    const snA = (a.serialNo !== undefined && a.serialNo !== null && a.serialNo !== '' && !isNaN(a.serialNo))
                        ? Number(a.serialNo)
                        : ((a.serialNumber !== undefined && a.serialNumber !== null && a.serialNumber !== '' && !isNaN(a.serialNumber)) ? Number(a.serialNumber) : -1);
                    const snB = (b.serialNo !== undefined && b.serialNo !== null && b.serialNo !== '' && !isNaN(b.serialNo))
                        ? Number(b.serialNo)
                        : ((b.serialNumber !== undefined && b.serialNumber !== null && b.serialNumber !== '' && !isNaN(b.serialNumber)) ? Number(b.serialNumber) : -1);

                    if (snA !== snB) {
                        return snB - snA;
                    }
                    const dateA = new Date(a.date || a.createdAt || 0).getTime();
                    const dateB = new Date(b.date || b.createdAt || 0).getTime();
                    return dateB - dateA;
                });

                allNewsData = items;
                currentPage = 1;
                renderCurrentPage();
            })
            .catch(err => {
                console.error('Failed to load news & media:', err);
                if (mediaLoader) {
                    mediaLoader.innerHTML = `
                        <div class="rgu-glass-card">
                            <div class="rgu-glass-title text-danger">Unable to load media updates</div>
                            <p class="rgu-glass-subtitle">There was an issue connecting to the media corner API.</p>
                            <button type="button" class="btn btn-sm btn-primary mt-3 px-3" onclick="window.location.reload()">Retry Now</button>
                        </div>
                    `;
                }
            });
        });
    </script>
@endsection
