<style>
    .rgu-news-desc {
        display: -webkit-box !important;
        -webkit-line-clamp: 3 !important;
        line-clamp: 3 !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        text-overflow: ellipsis;
        height: auto !important;
        max-height: calc(1.7em * 3);
    }
</style>

<section class="rgu-news-section">
        <div class="rgu-news-container">

            <div class="rgu-news-feature">
                <div class="rgu-news-left animate-fade-up">
                    <h2 class="rgu-news-title">News and Media</h2>
                    <div id="dynamicContentWrapper" class="rgu-news-dynamic-content swap-transition">
                        <div id="newsDate" class="rgu-news-date"></div>
                        <h3 id="newsTitle" class="rgu-news-headline"></h3>
                        <p id="newsDesc" class="rgu-news-desc"></p>
                        <a id="newsLink" href="/news-media" class="rgu-news-read">READ MORE +</a>
                    </div>

                </div>

                <div class="rgu-news-right animate-slide-right">
                    <div class="rgu-news-img-wrapper">
                        <img id="newsImage" class="swap-transition" src="" alt="Featured News Image">
                    </div>
                </div>
            </div>


            <div class="rgu-news-cards-wrapper animate-fade-up" style="animation-delay: 0.4s;">
                <div id="newsCardsContainer" class="rgu-news-cards">
                </div>
                <div class="rgu-news-controls">

                    <button class="rgu-news-btn rgu-news-prev"><i class="bi bi-arrow-left"></i></button>
                    <button class="rgu-news-btn rgu-news-next"><i class="bi bi-arrow-right"></i></button>

                    <div class="rgu-news-viewall">
                        <a href="/media-corner">View all News +</a>
                    </div>

                </div>

            </div>

        </div>

    </section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cardsContainer = document.getElementById("newsCardsContainer");
        const dynamicContent = document.getElementById("dynamicContentWrapper");
        const newsTitle = document.getElementById("newsTitle");
        const newsDate = document.getElementById("newsDate");
        const newsDesc = document.getElementById("newsDesc");
        const newsImage = document.getElementById("newsImage");
        const newsLink = document.getElementById("newsLink");

        if (!cardsContainer || !dynamicContent) return;

        // Cache for media-light details by _id
        const mediaDetailsCache = {};

        function formatMediaDate(isoString) {
            if (!isoString) return "";
            try {
                const d = new Date(isoString);
                if (isNaN(d.getTime())) return isoString;
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return "Guwahati, " + d.toLocaleDateString('en-US', options);
            } catch (e) {
                return isoString;
            }
        }

        function extractCleanDesc(details) {
            if (details.description) {
                const tmp = document.createElement("div");
                tmp.innerHTML = details.description;
                const txt = (tmp.textContent || tmp.innerText || "").replace(/\s+/g, " ").trim();
                if (txt) {
                    return txt;
                }
            }
            if (details.subtitle && details.subtitle.trim()) {
                return details.subtitle.trim();
            }
            return "";
        }

        // Update the featured media section with smooth animation
        function updateFeaturedNews(data) {
            if (!data) return;
            dynamicContent.classList.add("fading-out");
            newsImage.classList.add("img-fading-out");

            setTimeout(() => {
                newsTitle.textContent = data.title || "";
                newsDate.textContent = formatMediaDate(data.date);
                newsDesc.textContent = extractCleanDesc(data);

                if (data.headImage) {
                    newsImage.src = data.headImage;
                    newsImage.style.display = "";
                }

                newsLink.href = data.link || "/media-corner";

                dynamicContent.classList.remove("fading-out");
                newsImage.classList.remove("img-fading-out");
            }, 300);
        }

        // Fetch details of active media using /api/media-light/{_id}
        function loadMediaDetails(mediaId, fallbackItem = null) {
            if (!mediaId) {
                if (fallbackItem) updateFeaturedNews(fallbackItem);
                return;
            }

            if (mediaDetailsCache[mediaId]) {
                updateFeaturedNews(mediaDetailsCache[mediaId]);
                return;
            }

            fetch(`/api/media-light/${mediaId}`)
                .then(res => res.json())
                .then(json => {
                    if (json && json.success && json.data) {
                        mediaDetailsCache[mediaId] = json.data;
                        updateFeaturedNews(json.data);
                    } else if (fallbackItem) {
                        updateFeaturedNews(fallbackItem);
                    }
                })
                .catch(err => {
                    console.error("Error fetching media-light details:", err);
                    if (fallbackItem) updateFeaturedNews(fallbackItem);
                });
        }

        // Fetch media list from API /api/media-corner
        fetch('/api/media-corner')
            .then(res => res.json())
            .then(json => {
                const newsData = (json && json.success && Array.isArray(json.data)) ? json.data : [];

                if (newsData.length === 0) {
                    cardsContainer.innerHTML = '<div class="text-muted p-3">No news available at the moment.</div>';
                    return;
                }

                cardsContainer.innerHTML = "";

                newsData.forEach((item, index) => {
                    const mediaId = item._id || item.id;
                    const formattedDate = formatMediaDate(item.date);

                    const card = document.createElement("a");
                    card.href = "javascript:void(0)";
                    card.className = `rgu-news-card ${index === 0 ? "active" : ""}`;
                    card.setAttribute("data-id", mediaId);

                    card.innerHTML = `
                        <div class="rgu-news-card-date">${formattedDate}</div>
                        <div class="rgu-news-card-title">${item.title || ""}</div>
                    `;

                    card.addEventListener("click", function(e) {
                        e.preventDefault();
                        if (this.classList.contains("active")) return;

                        const allCards = cardsContainer.querySelectorAll(".rgu-news-card");
                        allCards.forEach(c => c.classList.remove("active"));
                        this.classList.add("active");

                        // Fetch and show details using the active media database _id
                        loadMediaDetails(mediaId, item);
                    });

                    cardsContainer.appendChild(card);
                });

                // On initial load, show details of active media using its database _id
                const activeCard = cardsContainer.querySelector(".rgu-news-card.active");
                const initialId = activeCard ? activeCard.getAttribute("data-id") : (newsData[0]._id || newsData[0].id);
                loadMediaDetails(initialId, newsData[0]);
            })
            .catch(err => {
                console.error("Error loading media list:", err);
            });

        // Slider Controls
        const newsSlider = document.querySelector(".rgu-news-cards");
        document.querySelector(".rgu-news-next")?.addEventListener('click', () => {
            newsSlider?.scrollBy({ left: 322, behavior: "smooth" });
        });

        document.querySelector(".rgu-news-prev")?.addEventListener('click', () => {
            newsSlider?.scrollBy({ left: -322, behavior: "smooth" });
        });
    });
</script>
