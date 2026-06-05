// =========================================================
// MAIN.JS - Render Lore, Modal, Submit, Edit, Hapus
// =========================================================

const loreModal = document.getElementById('loreModal');
const loreModalPanel = document.getElementById('loreModalPanel');
const loreForm = document.getElementById('loreForm');

window.renderLoreList = function (regionId) {
    const loreListContainer = document.getElementById('loreList');
    if (!loreListContainer) return;

    loreListContainer.innerHTML = '<p class="loading-text" style="text-align:center;">Menghubungkan ke database...</p>';

    if (!regionId) {
        loreListContainer.innerHTML = `<p style="text-align:center; color:#64748b; font-size:0.875rem; font-style:italic;">Akses ditolak atau belum ada lokasi yang dipilih.</p>`;
        return;
    }

    fetch('get_lore.php?id_lokasi=' + encodeURIComponent(regionId))
        .then(res => {
            // BUG FIX: Cek response OK sebelum parse JSON
            if (!res.ok) throw new Error('Gagal mengambil data lore');
            return res.json();
        })
        .then(data => {
            const lores = data.lores;
            const currentUserId = data.current_user_id;
            loreListContainer.innerHTML = '';

            if (!lores || lores.length === 0) {
                loreListContainer.innerHTML = `<p style="text-align:center; color:#64748b; font-size:0.875rem; font-style:italic;">Belum ada catatan komunitas di zona ini.</p>`;
                return;
            }

            lores.forEach(lore => {
                const isPending = lore.status === "PENDING";
                const dateObj = new Date(lore.created_at);
                const formattedDate = dateObj.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

                // Tombol Edit & Hapus hanya muncul untuk penulis lore
                // BUG FIX: Gunakan == bukan === karena tipe data bisa berbeda (string vs int)
                let actionButtons = '';
                if (lore.id_user == currentUserId) {
                    actionButtons = `
                        <div class="lore-actions">
                            <button onclick="editLore(${lore.id}, '${escapeAttr(lore.konten)}')" class="btn-edit">Edit Catatan</button>
                            <button onclick="deleteLore(${lore.id})" class="btn-delete">Hapus</button>
                        </div>
                    `;
                }

                // BUG FIX: Gunakan escapeHTML di semua output agar aman dari XSS
                const loreHTML = `
                    <div class="lore-item">
                        <div class="lore-header">
                            <h4 class="lore-title">
                                <svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                ${escapeHTML(lore.judul)}
                            </h4>
                            <span class="lore-date">${formattedDate}</span>
                        </div>
                        <p class="lore-text">"${escapeHTML(lore.konten)}"</p>
                        <div class="lore-footer">
                            <span class="lore-author">Oleh: <span>${escapeHTML(lore.username)}</span></span>
                            <div class="lore-status">
                                <span class="status-dot ${isPending ? 'pending animate-pulse' : 'verified'}"></span>
                                <span class="status-text">${isPending ? 'PENDING' : 'VERIFIED'}</span>
                            </div>
                        </div>
                        ${actionButtons}
                    </div>
                `;
                loreListContainer.innerHTML += loreHTML;
            });
        })
        .catch(err => {
            // BUG FIX: Tampilkan error di UI, bukan silent fail
            loreListContainer.innerHTML = `<p style="text-align:center; color:#f87171; font-size:0.875rem;">Gagal memuat lore: ${escapeHTML(err.message)}</p>`;
            console.error('renderLoreList error:', err);
        });
};

function openLoreModal() {
    if (!window.activeRegionId) {
        // BUG FIX: Ganti alert() dengan pesan yang lebih elegan
        const desc = document.getElementById('location-desc');
        const original = desc.innerHTML;
        desc.innerHTML = '<span style="color:#f87171;">⚠️ Pilih lokasi di peta terlebih dahulu!</span>';
        setTimeout(() => { desc.innerHTML = original; }, 2000);
        return;
    }
    loreModal.classList.remove('hidden');
}

function closeLoreModal() {
    loreModal.classList.add('hidden');
}

function handleLoreSubmit(e) {
    e.preventDefault();
    const title = document.getElementById('loreTitle').value.trim();
    const content = document.getElementById('loreContent').value.trim();

    // BUG FIX: Validasi tidak hanya return diam-diam, tapi beri feedback
    if (!title || !content) {
        alert('Judul dan isi catatan tidak boleh kosong!');
        return;
    }
    if (!window.activeRegionId) {
        alert('Tidak ada lokasi aktif. Pilih lokasi di peta terlebih dahulu.');
        return;
    }

    const btnSend = loreForm.querySelector('.btn-send');
    btnSend.disabled = true;
    btnSend.innerText = 'Mengirim...';

    fetch('submit_lore.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ title: title, content: content, id_lokasi: window.activeRegionId })
    })
        .then(res => {
            if (!res.ok) throw new Error('Server error');
            return res.json();
        })
        .then(res => {
            if (res.status === 'success') {
                window.renderLoreList(window.activeRegionId);
                if (loreForm) loreForm.reset();
                closeLoreModal();

                // Update XP dan Level di UI secara real-time
                if (res.new_xp !== undefined) {
                    document.getElementById('current-xp').innerText = res.new_xp;
                    document.getElementById('current-level').innerText = Math.floor(res.new_xp / 100) + 1;
                }
            } else {
                alert('Gagal: ' + (res.message || 'Terjadi kesalahan.'));
            }
        })
        .catch(err => {
            alert('Koneksi gagal: ' + err.message);
        })
        .finally(() => {
            // BUG FIX: Selalu aktifkan kembali tombol setelah request selesai
            btnSend.disabled = false;
            btnSend.innerText = 'Kirim Catatan';
        });
}

// =========================================================
// FITUR EDIT LORE
// =========================================================
window.editLore = function (id, oldContent) {
    // BUG FIX: Decode HTML entity sebelum ditampilkan di prompt
    const decoded = oldContent
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#039;/g, "'");

    const newContent = prompt("Edit isi catatan lapangan Anda:", decoded);

    // BUG FIX: Tambahkan trim() agar tidak menyimpan konten yang hanya spasi
    if (newContent !== null && newContent.trim() !== "" && newContent.trim() !== decoded.trim()) {
        fetch('update_lore.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_lore: id, konten: newContent.trim() })
        })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    window.renderLoreList(window.activeRegionId);
                } else {
                    alert('Gagal update: ' + (res.message || 'Terjadi kesalahan.'));
                }
            })
            .catch(err => alert('Koneksi gagal: ' + err.message));
    }
};

// =========================================================
// FITUR HAPUS LORE
// =========================================================
window.deleteLore = function (id) {
    if (confirm("Peringatan: Apakah Anda yakin ingin menghapus catatan anomali ini secara permanen?")) {
        fetch('delete_lore.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_lore: id })
        })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    window.renderLoreList(window.activeRegionId);
                } else {
                    alert('Gagal menghapus: ' + (res.message || 'Terjadi kesalahan.'));
                }
            })
            .catch(err => alert('Koneksi gagal: ' + err.message));
    }
};

// =========================================================
// HELPER FUNCTIONS
// =========================================================

// Escape untuk konten HTML (mencegah XSS di innerHTML)
function escapeHTML(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// BUG FIX: Fungsi terpisah untuk escape di dalam atribut HTML (onclick, dll)
// Sebelumnya escapeHTML() dipakai di onclick="editLore(...)" yang menyebabkan
// karakter seperti &amp; ikut masuk ke dalam string JavaScript
function escapeAttr(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/\\/g, '\\\\')
        .replace(/'/g, "\\'")
        .replace(/"/g, '\\"')
        .replace(/\n/g, '\\n')
        .replace(/\r/g, '\\r');
}
