// =========================================================
// MAP ENGINE - Pan & Zoom Manual (Tanpa Library Eksternal)
// =========================================================

let panZoomState = null;

document.addEventListener('DOMContentLoaded', () => {
    loadMap('harry_potter_interactive_map.svg');
});

window.switchMap = function(mapFileName) {
    const sel = document.getElementById('mapSelect');
    if (sel) {
        const titles = JSON.parse(sel.dataset.titles || '{}');
        const eras   = JSON.parse(sel.dataset.eras   || '{}');
        const titleEl = document.getElementById('map-realm-title');
        const eraEl   = document.getElementById('map-era-text');
        if (titleEl && titles[mapFileName]) titleEl.innerText = titles[mapFileName];
        if (eraEl   && eras[mapFileName])   eraEl.innerText   = eras[mapFileName];
    }
    loadMap(mapFileName);
};

async function loadMap(mapFileName) {
    const container = document.getElementById('map-container');
    const titleElement = document.getElementById('location-title');
    const descElement = document.getElementById('location-desc');
    const unlockContainer = document.getElementById('unlock-container');

    container.innerHTML = '<p class="loading-text animate-pulse">MEMBUKA PORTAL KE DUNIA BARU...</p>';

    titleElement.innerText = "Menunggu Input...";
    descElement.innerHTML = "Silakan klik area mana saja di peta untuk melihat detail lore-nya.";
    if (unlockContainer) unlockContainer.classList.add('hidden');
    window.activeRegionId = null;
    if (window.renderLoreList) window.renderLoreList(null);

    panZoomState = null;

    try {
        const response = await fetch('assets/maps/' + mapFileName + '?v=' + new Date().getTime());
        if (!response.ok) throw new Error('Peta tidak ditemukan');

        const svgText = await response.text();
        container.innerHTML = svgText;

        const svgElement = container.querySelector('svg');
        if (svgElement) {
            svgElement.setAttribute('id', 'interactive-map');
            initPanZoom(svgElement);
        }

        initializeMapInteractions();

    } catch (error) {
        console.error("Error:", error);
        container.innerHTML = `<p style="color:#ef4444; font-family:monospace; font-size:0.875rem;">[SYSTEM ERROR] PORTAL TERTUTUP: ${error.message}</p>`;
    }
}

// =========================================================
// PAN & ZOOM MANUAL - Vanilla JS
// =========================================================
function initPanZoom(svg) {
    let scale = 1;
    let translateX = 0;
    let translateY = 0;
    let isPanning = false;
    let startX = 0;
    let startY = 0;

    let wrapper = svg.querySelector('#panzoom-wrapper');
    if (!wrapper) {
        wrapper = document.createElementNS('http://www.w3.org/2000/svg', 'g');
        wrapper.setAttribute('id', 'panzoom-wrapper');
        while (svg.firstChild) {
            wrapper.appendChild(svg.firstChild);
        }
        svg.appendChild(wrapper);
    }

    function applyTransform() {
        wrapper.setAttribute('transform', `translate(${translateX}, ${translateY}) scale(${scale})`);
    }

    svg.addEventListener('wheel', function (e) {
        e.preventDefault();
        const rect = svg.getBoundingClientRect();
        const mouseX = e.clientX - rect.left;
        const mouseY = e.clientY - rect.top;

        const delta = e.deltaY > 0 ? 0.85 : 1.15;
        const newScale = Math.min(Math.max(scale * delta, 0.3), 15);

        translateX = mouseX - (mouseX - translateX) * (newScale / scale);
        translateY = mouseY - (mouseY - translateY) * (newScale / scale);
        scale = newScale;

        applyTransform();
    }, { passive: false });

    svg.addEventListener('mousedown', function (e) {
        if (e.target === svg || e.target === wrapper) {
            isPanning = true;
            startX = e.clientX - translateX;
            startY = e.clientY - translateY;
            svg.style.cursor = 'grabbing';
        }
    });

    window.addEventListener('mousemove', function (e) {
        if (!isPanning) return;
        translateX = e.clientX - startX;
        translateY = e.clientY - startY;
        applyTransform();
    });

    window.addEventListener('mouseup', function () {
        if (isPanning) {
            isPanning = false;
            svg.style.cursor = 'grab';
        }
    });

    let lastTouchDist = null;

    svg.addEventListener('touchstart', function (e) {
        if (e.touches.length === 1) {
            isPanning = true;
            startX = e.touches[0].clientX - translateX;
            startY = e.touches[0].clientY - translateY;
        } else if (e.touches.length === 2) {
            isPanning = false;
            lastTouchDist = getTouchDist(e.touches);
        }
    }, { passive: true });

    svg.addEventListener('touchmove', function (e) {
        if (e.touches.length === 1 && isPanning) {
            translateX = e.touches[0].clientX - startX;
            translateY = e.touches[0].clientY - startY;
            applyTransform();
        } else if (e.touches.length === 2 && lastTouchDist) {
            const newDist = getTouchDist(e.touches);
            const delta = newDist / lastTouchDist;
            scale = Math.min(Math.max(scale * delta, 0.3), 15);
            lastTouchDist = newDist;
            applyTransform();
        }
    }, { passive: true });

    svg.addEventListener('touchend', function () {
        isPanning = false;
        lastTouchDist = null;
    });

    svg.style.cursor = 'grab';
    panZoomState = { svg, wrapper, getScale: () => scale };
}

function getTouchDist(touches) {
    const dx = touches[0].clientX - touches[1].clientX;
    const dy = touches[0].clientY - touches[1].clientY;
    return Math.sqrt(dx * dx + dy * dy);
}

// =========================================================
// INTERAKSI KLIK REGION PETA
// =========================================================
function initializeMapInteractions() {
    const container = document.getElementById('map-container');
    const titleElement = document.getElementById('location-title');
    const descElement = document.getElementById('location-desc');
    const unlockContainer = document.getElementById('unlock-container');
    const costSpan = document.getElementById('unlock-cost');

    let typeWriterInterval = null;

    // === HANDLER TOMBOL UNLOCK ===
    const btnUnlock = document.getElementById('btn-unlock-area');
    if (btnUnlock) {
        // Hapus listener lama agar tidak double saat ganti peta
        btnUnlock.replaceWith(btnUnlock.cloneNode(true));
        const freshBtn = document.getElementById('btn-unlock-area');
        const freshCost = document.getElementById('unlock-cost');

        freshBtn.addEventListener('click', function () {
            const regionId = window.activeRegionId;
            if (!regionId) return;

            const cost = parseInt(freshCost.innerText) || 0;
            const currentXP = parseInt(document.getElementById('current-xp').innerText) || 0;

            if (currentXP < cost) {
                typeWriterEffect(`XP kamu tidak cukup! Kamu membutuhkan ${cost} XP, tapi hanya punya ${currentXP} XP.`);
                return;
            }

            freshBtn.disabled = true;
            freshBtn.innerText = 'Membuka akses...';

            fetch('unlock_area.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_lokasi: regionId, cost: cost })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    // Tambah ke set unlocked
                    defaultUnlockedAreas.add(regionId);

                    // Update XP di UI
                    document.getElementById('current-xp').innerText = res.new_xp;
                    document.getElementById('current-level').innerText = Math.floor(res.new_xp / 100) + 1;

                    // Update visual region di peta
                    const region = document.querySelector(`[id="${regionId}"]`);
                    if (region) {
                        region.classList.remove('locked-region');
                        region.classList.add('map-region', 'active-region');
                    }

                    // Tampilkan konten area
                    const data = getLocationData(regionId);
                    if (data) {
                        document.getElementById('location-title').innerText = data.title;
                        document.getElementById('location-title').style.color = '';
                        typeWriterEffect(data.description);
                    }

                    // Sembunyikan tombol unlock
                    document.getElementById('unlock-container').classList.add('hidden');

                    // Muat lore area ini
                    if (window.renderLoreList) window.renderLoreList(regionId);
                } else {
                    typeWriterEffect('Gagal membuka akses: ' + (res.message || 'Terjadi kesalahan.'));
                    freshBtn.disabled = false;
                    freshBtn.innerHTML = `<svg class="animate-pulse" viewBox="0 0 24 24"><path d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg> BUKA AKSES ZONA (<span id="unlock-cost">${cost}</span> XP)`;
                }
            })
            .catch(err => {
                typeWriterEffect('Koneksi gagal: ' + err.message);
                freshBtn.disabled = false;
            });
        });
    }

    // Area yang terbuka gratis untuk member biasa (unlock_cost = 0 di DB)
    const defaultUnlockedAreas = new Set([
        // Harry Potter
        "diagon_alley", "hogwarts", "great_hall", "platform_934",
        "black_lake", "entrance_hall", "library", "greenhouses",
        "owlery", "quidditch_pitch", "hagrids_hut", "transfiguration",
        "charms_class", "history_of_magic",
        // Narnia
        "lamp_post", "stone_table", "dancing_lawn", "great_forest",
        // Adventure Time
        "grass_lands", "tree_fort", "desert_lands", "mountain_kingdom",
        "sea_of_ooo",
        // Gravity Falls
        "mystery_shack", "town_hall", "gnome_forest", "gravity_falls_lake",
        "greasys_diner", "convenience_store", "waterfall",
    ]);

    // Admin bisa akses SEMUA area tanpa lock
    const isAdmin = (typeof CURRENT_USER_ROLE !== 'undefined' && CURRENT_USER_ROLE === 'admin');
    const isMember = (typeof CURRENT_USER_ROLE !== 'undefined' && CURRENT_USER_ROLE === 'member');

function isUnlocked(regionId) {
        if (isAdmin) return true;

        const data = getLocationData(regionId);

        if (isMember) {
            // KONDISI 1: Area memang gratis dari sananya
            if (data && (data.unlock_cost == 0 || data.is_locked == 0)) {
                return true;
            }

            // KONDISI 2: Cek apakah ID lokasi ini ada di dalam "Buku Catatan" milik user
            // (userPurchasedAreas adalah array yang dicetak dari PHP di Langkah 3)
            if (typeof userPurchasedAreas !== 'undefined' && userPurchasedAreas.includes(regionId)) {
                return true;
            }

            // KONDISI 3: Fallback sementara (jika baru saja klik tombol beli tanpa refresh)
            if (defaultUnlockedAreas.has(regionId)) {
                return true;
            }
        }

        return false; // Terkunci
    }

    function typeWriterEffect(text) {
        descElement.innerHTML = '';
        clearInterval(typeWriterInterval);
        let i = 0;
        typeWriterInterval = setInterval(() => {
            if (i < text.length) {
                descElement.innerHTML += text.charAt(i);
                i++;
            } else {
                clearInterval(typeWriterInterval);
            }
        }, 15);
    }

    const mapRegions = container.querySelectorAll(
        'svg path[id], svg polygon[id], svg rect[id], svg circle[id], svg g[id]'
    );

    mapRegions.forEach(region => {
        const id = region.getAttribute('id');
        if (!id || id.includes('viewport') || id.includes('panzoom')) return;

        // Terapkan class visual sesuai status lock
        if (!isUnlocked(id)) {
            region.classList.add('locked-region');
        } else {
            region.classList.add('map-region');
        }

        region.addEventListener('click', function (e) {
            e.stopPropagation();

            const regionId = this.getAttribute('id');
            const data = getLocationData(regionId);

            if (!data) {
                titleElement.innerText = "Area Tidak Terdaftar";
                titleElement.style.color = "#f59e0b";
                typeWriterEffect(`ID [${regionId}] belum ada di database. Silakan tambahkan lokasi ini ke tabel 'locations'.`);
                if (unlockContainer) unlockContainer.classList.add('hidden');
                if (window.renderLoreList) window.renderLoreList(null);
                return;
            }

            window.activeRegionId = regionId;

            mapRegions.forEach(r => r.classList.remove('active-region'));
            this.classList.add('active-region');
            if (unlockContainer) unlockContainer.classList.add('hidden');

            if (!isUnlocked(regionId)) {
                // Area terkunci (hanya berlaku untuk member)
                titleElement.innerText = "AKSES TERSEGEL";
                titleElement.style.color = "#ef4444";
                typeWriterEffect("Peringatan: Ada sihir pelindung yang kuat di area ini. Butuh lebih banyak XP untuk menembusnya.");

                if (window.renderLoreList) window.renderLoreList(null);

                const costDB = data.unlock_cost || data.unlockCost || 0; // Amankan dua versi penulisan
                if (costDB !== undefined && costDB > 0) {
                unlockContainer.classList.remove('hidden');
                document.getElementById('unlock-cost').innerText = costDB;
}
            } else {
                // Area terbuka
                titleElement.innerText = data.title;
                titleElement.style.color = "";
                typeWriterEffect(data.description);

                if (window.renderLoreList) window.renderLoreList(regionId);
            }
        });
    });
}