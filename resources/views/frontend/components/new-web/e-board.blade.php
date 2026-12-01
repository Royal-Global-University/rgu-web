    <section class="rgu-eboard-section" id="dynamicEboardSection">
        <div class="rgu-eboard-container">
            <h2 class="rgu-eboard-title">RGU E-Board</h2>

            <div class="rgu-eboard-slider" id="dynamicEboardSlider">
                <div class="rgu-eboard-track" id="dynamicEboardTrack"></div>
            </div>

            <div class="rgu-eboard-dots" id="dynamicEboardDots"></div>
        </div>
    </section>

    <script>
        /* ================= 4. E-BOARD SLIDER (DYNAMIC API) ================= */
        document.addEventListener("DOMContentLoaded", function() {
            const eboardSection = document.getElementById("dynamicEboardSection");
            const eboardTrack = document.getElementById("dynamicEboardTrack");
            const eboardDotsContainer = document.getElementById("dynamicEboardDots");
            const eboardSlider = document.getElementById("dynamicEboardSlider");

            if (!eboardTrack || !eboardDotsContainer) return;

            fetch("/api/e-board?_t=" + Date.now(), {
                cache: "no-store",
                headers: {
                    "Cache-Control": "no-cache, no-store, must-revalidate",
                    "Pragma": "no-cache"
                }
            })
            .then(res => {
                if (!res.ok) throw new Error("HTTP error " + res.status);
                return res.json();
            })
            .then(json => {
                const rawItems = (json && json.success && Array.isArray(json.data)) ? json.data : [];

                // Show only Active items with a valid imageUrl, arranged by serialNo
                const activeItems = rawItems
                    .filter(item => {
                        const status = String(item.status || "").trim().toLowerCase();
                        const imgUrl = String(item.imageUrl || item.image || "").trim();
                        return status === "active" && imgUrl !== "";
                    })
                    .sort((a, b) => {
                        const snA = (a.serialNo !== undefined && a.serialNo !== null && !isNaN(a.serialNo))
                            ? Number(a.serialNo)
                            : Number.MAX_SAFE_INTEGER;
                        const snB = (b.serialNo !== undefined && b.serialNo !== null && !isNaN(b.serialNo))
                            ? Number(b.serialNo)
                            : Number.MAX_SAFE_INTEGER;
                        return snA - snB;
                    });

                // If no active items exist, hide the E-Board section
                if (activeItems.length === 0) {
                    if (eboardSection) eboardSection.style.display = "none";
                    return;
                }

                eboardTrack.innerHTML = "";
                eboardDotsContainer.innerHTML = "";

                /* ===== CREATE CARDS ===== */
                activeItems.forEach((item, index) => {
                    const imgUrl = item.imageUrl || item.image;
                    const altText = item.title || ("RGU E-Board " + (item.serialNo ?? (index + 1)));

                    const card = document.createElement("div");
                    card.className = "rgu-eboard-card";
                    card.setAttribute("data-id", item._id || item.id || "");
                    card.setAttribute("data-serial", item.serialNo ?? (index + 1));

                    const img = document.createElement("img");
                    img.src = imgUrl;
                    img.alt = altText;
                    img.loading = index < 3 ? "eager" : "lazy";
                    card.appendChild(img);

                    eboardTrack.appendChild(card);

                    const dot = document.createElement("span");
                    dot.className = "rgu-eboard-dot";
                    if (index === 0) dot.classList.add("active");
                    eboardDotsContainer.appendChild(dot);
                });

                const eboardCards = eboardTrack.querySelectorAll(".rgu-eboard-card");
                const eboardDots = eboardDotsContainer.querySelectorAll(".rgu-eboard-dot");

                if (eboardCards.length > 0) {
                    let eboardIndex = 0;
                    const total = eboardCards.length;
                    let slideInterval = null;

                    function updateEboardSlider() {
                        eboardCards.forEach(card =>
                            card.classList.remove("active", "prev", "next", "far-left", "far-right")
                        );
                        eboardDots.forEach(dot => dot.classList.remove("active"));

                        eboardCards[eboardIndex].classList.add("active");

                        if (total >= 2) {
                            eboardCards[(eboardIndex + 1) % total].classList.add("next");
                        }
                        if (total >= 3) {
                            eboardCards[(eboardIndex - 1 + total) % total].classList.add("prev");
                        }
                        if (total >= 5) {
                            eboardCards[(eboardIndex - 2 + total) % total].classList.add("far-left");
                            eboardCards[(eboardIndex + 2) % total].classList.add("far-right");
                        }

                        eboardDots[eboardIndex].classList.add("active");
                    }

                    function nextEboardSlide() {
                        eboardIndex = (eboardIndex + 1) % total;
                        updateEboardSlider();
                    }

                    function startAutoSlide() {
                        if (total <= 1) return;
                        stopAutoSlide();
                        slideInterval = setInterval(nextEboardSlide, 3000);
                    }

                    function stopAutoSlide() {
                        if (slideInterval) {
                            clearInterval(slideInterval);
                            slideInterval = null;
                        }
                    }

                    eboardDots.forEach((dot, i) => {
                        dot.addEventListener("click", () => {
                            eboardIndex = i;
                            updateEboardSlider();
                            stopAutoSlide();
                            startAutoSlide();
                        });
                    });

                    eboardCards.forEach((card, i) => {
                        card.addEventListener("click", () => {
                            if (eboardIndex !== i) {
                                eboardIndex = i;
                                updateEboardSlider();
                                stopAutoSlide();
                                startAutoSlide();
                            }
                        });
                    });

                    if (eboardSlider) {
                        eboardSlider.addEventListener("mouseenter", stopAutoSlide);
                        eboardSlider.addEventListener("mouseleave", startAutoSlide);
                    }

                    updateEboardSlider();
                    startAutoSlide();
                }
            })
            .catch(err => {
                console.error("Error loading E-Board API:", err);
                if (eboardSection) eboardSection.style.display = "none";
            });
        });
    </script>
