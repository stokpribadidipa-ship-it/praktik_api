<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Mandiri - CRUD Daftar Tugas Lokal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
    :root {
        --navy: #172554;
        --biru: #2563EB;
        --cyan: #06B6D4;
        --biru-lembut: #EFF6FF;
        --putih: #FFFFFF;
        --teks: #1E293B;
        --teks-lembut: #64748B;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: #F8FAFC;
        color: var(--teks);
        min-height: 100vh;
    }

    h1,
    h2,
    h3,
    .brand {
        font-family: 'Poppins', sans-serif;
    }

    /* Header / Hero */
    .hero {
        background: linear-gradient(120deg, var(--navy) 0%, #1D4ED8 58%, var(--cyan) 100%);
        color: var(--putih);
        padding: 56px 0 78px;
        border-radius: 0 0 36px 36px;
        box-shadow: 0 18px 38px -20px rgba(23, 37, 84, 0.7);
        position: relative;
        overflow: hidden;
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 50%;
        right: -70px;
        top: -120px;
    }

    .hero .icon-badge {
        width: 56px;
        height: 56px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 14px;
    }

    /* Card utama */
    .card-utama {
        margin-top: -46px;
        border: none;
        border-radius: 24px;
        box-shadow: 0 18px 45px -24px rgba(15, 23, 42, 0.45);
        position: relative;
        z-index: 1;
    }

    .panel-heading {
        border-bottom: 1px solid #E2E8F0;
        padding-bottom: 18px;
    }

    .eyebrow {
        color: var(--biru);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .btn-ungu {
        background-color: var(--biru);
        border-color: var(--biru);
        color: var(--putih);
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 10px;
        transition: all .2s ease;
    }

    .btn-ungu:hover {
        background-color: var(--navy);
        border-color: var(--navy);
        color: var(--putih);
        transform: translateY(-1px);
    }

    .btn-ungu:disabled {
        background-color: #93C5FD;
        border-color: #93C5FD;
    }

    .btn-tutup {
        border-color: #DC3545;
        color: #DC3545;
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 10px;
        transition: all .2s ease;
    }

    .btn-tutup:hover {
        background-color: #DC3545;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    /* Ringkasan */
    .ringkasan .item {
        border-radius: 14px;
        padding: 14px 18px;
        background: var(--biru-lembut);
        border: 1px solid #DBEAFE;
        border-left: 4px solid var(--biru);
    }

    .ringkasan .angka {
        font-family: 'Poppins', sans-serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--navy);
    }

    /* Tabel */
    .table-wrapper {
        max-height: 480px;
        overflow-y: auto;
        border-radius: 14px;
        border: 1px solid #E2E8F0;
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: var(--navy);
        color: var(--putih);
        z-index: 1;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    table tbody td {
        border-top: 1px solid #E2E8F0;
        border-bottom: 1px solid #E2E8F0;
        border-left: 1px solid #E2E8F0;
        border-right: 1px solid #E2E8F0;
        vertical-align: middle;
        padding: 12px 14px;
    }

    table tbody tr:hover {
        background-color: #F8FBFF;
    }

    .badge-selesai {
        background-color: #E7F8EE;
        color: #198754;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
    }

    .badge-belum {
        background-color: #FDEBEC;
        color: #DC3545;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
    }

    #status-teks {
        color: var(--teks-lembut);
        font-weight: 500;
    }

    footer {
        color: var(--teks-lembut);
        font-size: 0.85rem;
    }

    @media (max-width: 576px) {
        .hero {
            padding: 42px 0 68px;
        }

        .hero h1 {
            font-size: 1.8rem;
        }

        .card-utama {
            margin-top: -34px;
        }

        .table-wrapper {
            max-height: 430px;
        }

        table {
            min-width: 560px;
        }
    }
    </style>
</head>

<body>
    <!-- ============================================================
     NAVBAR (disisipkan otomatis - sederhana, tidak mencolok,
     ada animasi elevasi & hide/show saat halaman digeser)
     ============================================================ -->
    <style>
    .site-nav {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(6px);
        border-bottom: 1px solid #e7ebf0;
        transition: transform .35s ease, box-shadow .3s ease;
    }

    .site-nav.nav-scrolled {
        box-shadow: 0 10px 24px -18px rgba(15, 23, 42, .35);
    }

    .site-nav.nav-hidden {
        transform: translateY(-100%);
    }

    .site-nav .nav-wrap {
        position: relative;
        max-width: 1140px;
        margin: 0 auto;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .site-nav .nav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #172033;
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: .98rem;
        white-space: nowrap;
    }

    .site-nav .nav-brand-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--nav-accent-soft, #eff6ff);
        color: var(--nav-accent, #2563eb);
        font-size: 1.05rem;
    }

    .site-nav .nav-links {
        list-style: none;
        display: flex;
        gap: 2px;
        margin: 0;
        padding: 0;
    }

    .site-nav .nav-links a {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        color: #5a6779;
        text-decoration: none;
        font-weight: 500;
        font-size: .88rem;
        white-space: nowrap;
        transition: color .2s ease, background .2s ease;
    }

    .site-nav .nav-links a:hover {
        color: var(--nav-accent, #2563eb);
        background: var(--nav-accent-soft, #eff6ff);
    }

    .site-nav .nav-links a.active {
        color: var(--nav-accent, #2563eb);
        font-weight: 600;
        background: var(--nav-accent-soft, #eff6ff);
    }

    .site-nav .nav-links a.active::after {
        content: "";
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 2px;
        height: 2px;
        border-radius: 2px;
        background: var(--nav-accent, #2563eb);
    }

    .site-nav .nav-toggle {
        display: none;
        width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #334155;
        font-size: 1.1rem;
    }

    @media (max-width: 767.98px) {
        .site-nav .nav-toggle {
            display: flex;
        }

        .site-nav .nav-links {
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            flex-direction: column;
            padding: 8px;
            margin: 0 16px;
            background: #fff;
            border: 1px solid #e7ebf0;
            border-top: 0;
            border-radius: 0 0 14px 14px;
            box-shadow: 0 14px 24px -18px rgba(15, 23, 42, .35);
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height .3s ease, opacity .25s ease;
        }

        .site-nav .nav-links.open {
            max-height: 280px;
            opacity: 1;
        }

        .site-nav .nav-links a {
            padding: 11px 14px;
        }
    }
    </style>

    <nav class="site-nav" id="siteNav" style="--nav-accent:#2563EB;--nav-accent-soft:#EFF6FF;">
        <div class="nav-wrap">
            <a href="tugas_mandiri.php" class="nav-brand">
                <span class="nav-brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                Web API Lab
            </a>

            <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="pratikum3.php" data-page="pratikum3.php"><i class="bi bi-table"></i>Praktikum 3</a></li>
                <li><a href="pratikum4.php" data-page="pratikum4.php"><i class="bi bi-arrow-repeat"></i>Praktikum
                        4</a></li>
                <li><a href="pratikum5.php" data-page="pratikum5.php"><i class="bi bi-person-plus-fill"></i>Praktikum
                        5</a></li>
                <li><a href="tugas_mandiri.php" data-page="tugas_mandiri.php"><i class="bi bi-list-check"></i>Tugas
                        Mandiri</a></li>
            </ul>
        </div>
    </nav>

    <script>
    (function() {
        var nav = document.getElementById('siteNav');
        var toggle = document.getElementById('navToggle');
        var links = document.getElementById('navLinks');
        var lastY = window.scrollY;

        window.addEventListener('scroll', function() {
            var y = window.scrollY;
            nav.classList.toggle('nav-scrolled', y > 8);

            if (y > lastY && y > 90) {
                nav.classList.add('nav-hidden');
                links.classList.remove('open');
            } else {
                nav.classList.remove('nav-hidden');
            }
            lastY = y;
        }, {
            passive: true
        });

        toggle.addEventListener('click', function() {
            links.classList.toggle('open');
        });

        var current = (location.pathname.split('/').pop() || 'tugas_mandiri.php');
        document.querySelectorAll('#navLinks a').forEach(function(a) {
            if (a.getAttribute('data-page') === current) {
                a.classList.add('active');
            }
        });
    })();
    </script>
    <!-- ============================================================ -->


    <!-- HERO -->
    <div class="hero text-center">
        <div class="container">
            <div class="icon-badge mx-auto"><i class="bi bi-list-check"></i></div>
            <h1 class="fw-bold mb-2">Daftar Tugas</h1>
            <p class="mb-0 opacity-75">Tugas Mandiri &mdash; CRUD todos dari database lokal</p>
        </div>
    </div>

    <div class="container">
        <div class="card card-utama p-4 p-md-5 mb-5">

            <div class="panel-heading mb-4">
                <div class="eyebrow mb-2"><i class="bi bi-grid-1x2-fill me-1"></i> Dashboard tugas</div>
                <h2 class="h4 fw-bold mb-1">Kelola daftar todos</h2>
                <p class="text-muted mb-0">Kelola daftar tugas langsung melalui database lokal.</p>
            </div>

            <form id="formTugas" class="row g-2 mb-4">
                <div class="col-md-8">
                    <label class="visually-hidden" for="judulTugas">Judul tugas</label>
                    <input id="judulTugas" class="form-control" type="text" placeholder="Tulis tugas baru..." required>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-ungu w-100" type="submit"><i class="bi bi-plus-circle me-2"></i>Tambah
                        Tugas</button>
                </div>
            </form>

            <!-- Tombol & status -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div class="d-flex flex-wrap gap-2">
                    <button id="btnMuat" class="btn btn-ungu" onclick="muatTugas()">
                        <i class="bi bi-cloud-download me-2"></i>Tampilkan Daftar Tugas
                    </button>
                    <button id="btnTutup" class="btn btn-tutup" onclick="tutupTugas()">
                        <i class="bi bi-x-circle me-2"></i>Tutup
                    </button>
                </div>
                <span id="status-teks"></span>
            </div>

            <!-- Ringkasan (muncul setelah data dimuat) -->
            <div id="ringkasan" class="row ringkasan g-3 mb-4 d-none">
                <div class="col-md-4">
                    <div class="item">
                        <div class="angka" id="totalTugas">0</div>
                        <div class="text-muted small">Total Tugas</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item">
                        <div class="angka" id="totalSelesai">0</div>
                        <div class="text-muted small"><i class="bi bi-check-circle-fill text-success"></i> Selesai</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="item">
                        <div class="angka" id="totalBelum">0</div>
                        <div class="text-muted small"><i class="bi bi-x-circle-fill text-danger"></i> Belum Selesai
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel -->
            <div class="table-wrapper d-none" id="tabelWrapper">
                <table class="table table-borderless align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:70px;">No</th>
                            <th>Judul Tugas</th>
                            <th style="width:180px;">Status</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="isiTabel"></tbody>
                </table>
            </div>

        </div>

        <footer class="text-center pb-4">
            Praktikum RPL &mdash; CRUD Fetch API dengan database lokal
        </footer>

    </div>


    <div class="modal fade" id="editTodoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
                <div class="modal-header border-0">
                    <div>
                        <div class="eyebrow mb-1">Edit Tugas</div>
                        <h5 class="modal-title fw-bold">Perbarui Tugas</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editTodoForm">
                    <div class="modal-body">
                        <div id="editTodoStatus" class="alert alert-danger small d-none"></div>
                        <label class="form-label fw-semibold">Judul Tugas</label>
                        <input id="editJudulTugas" class="form-control mb-3" required>
                        <label class="form-label fw-semibold">Status</label>
                        <select id="editStatusTugas" class="form-select">
                            <option value="0">Belum Selesai</option>
                            <option value="1">Sudah Selesai</option>
                        </select>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSimpanTodo" class="btn btn-ungu px-4"><i
                                class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteTodoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg text-center" style="border-radius:20px;">
                <div class="modal-body p-4 p-md-5">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                        style="width:68px;height:68px;background:#fff1f2;color:#dc3545;font-size:1.7rem;"><i
                            class="bi bi-trash3-fill"></i></div>
                    <h5 class="fw-bold">Hapus Tugas?</h5>
                    <p class="text-secondary">Tugas <strong id="deleteTodoId">#-</strong> akan dihapus permanen.</p>
                    <p id="deleteTodoStatus" class="text-danger small d-none"></p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="button" id="btnKonfirmasiHapusTodo" class="btn btn-danger px-4"><i
                                class="bi bi-trash3 me-1"></i>Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    const TODO_API = "api.php?resource=todos";
    let selectedTodoId = null;

    async function requestJson(url, options = {}) {
        const response = await fetch(url, options);
        const text = await response.text();
        let result;
        try {
            result = JSON.parse(text);
        } catch {
            throw new Error("Server tidak mengembalikan JSON (HTTP " + response.status + "). Periksa api.php.");
        }
        if (!response.ok) throw new Error(result.message || "Permintaan gagal (HTTP " + response.status + ").");
        return result;
    }

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, ch => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        } [ch]));
    }

    function modal(id) {
        return bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
    }

    function tutupTugas() {
        document.getElementById("btnMuat").disabled = false;
        document.getElementById("status-teks").innerHTML = "Daftar tugas ditutup.";
        document.getElementById("tabelWrapper").classList.add("d-none");
        document.getElementById("ringkasan").classList.add("d-none");
        document.getElementById("isiTabel").innerHTML = "";
        ["totalTugas", "totalSelesai", "totalBelum"].forEach(id => document.getElementById(id).innerText = "0");
    }

    async function muatTugas() {
        const btn = document.getElementById("btnMuat"),
            status = document.getElementById("status-teks");
        const wrapper = document.getElementById("tabelWrapper"),
            body = document.getElementById("isiTabel"),
            summary = document.getElementById("ringkasan");
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memuat...';
        wrapper.classList.remove("d-none");
        summary.classList.add("d-none");
        body.innerHTML =
            '<tr><td colspan="4" class="text-center py-4"><span class="spinner-border spinner-border-sm me-2"></span>Memuat tugas...</td></tr>';
        try {
            const data = await requestJson(TODO_API),
                todos = Array.isArray(data) ? data : (data.data || []);
            let selesai = 0;
            body.innerHTML = todos.length ? todos.map((item, index) => {
                const done = Boolean(item.completed);
                if (done) selesai++;
                return `<tr><td>${index+1}</td><td>${escapeHtml(item.title)}</td>
          <td>${done?'<span class="badge-selesai"><i class="bi bi-check-circle-fill me-1"></i>Selesai</span>':'<span class="badge-belum"><i class="bi bi-x-circle-fill me-1"></i>Belum Selesai</span>'}</td>
          <td class="text-nowrap"><button class="btn btn-sm btn-outline-primary me-1" onclick="editTugas(${Number(item.id)})"><i class="bi bi-pencil-square me-1"></i>Edit</button>
          <button class="btn btn-sm btn-outline-danger" onclick="hapusTugas(${Number(item.id)})"><i class="bi bi-trash3 me-1"></i>Hapus</button></td></tr>`;
            }).join("") : '<tr><td colspan="4" class="text-center text-muted py-4">Belum ada tugas.</td></tr>';
            document.getElementById("totalTugas").innerText = todos.length;
            document.getElementById("totalSelesai").innerText = selesai;
            document.getElementById("totalBelum").innerText = todos.length - selesai;
            summary.classList.remove("d-none");
            status.innerHTML =
                `<i class="bi bi-check-circle-fill text-success me-1"></i>Berhasil memuat ${todos.length} tugas`;
        } catch (error) {
            body.innerHTML =
                `<tr><td colspan="4" class="text-center text-danger py-4">${escapeHtml(error.message)}</td></tr>`;
            status.innerHTML =
                `<i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>${escapeHtml(error.message)}`;
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cloud-download me-2"></i>Tampilkan Daftar Tugas';
        }
    }

    document.getElementById("formTugas").addEventListener("submit", async e => {
        e.preventDefault();
        const input = document.getElementById("judulTugas"),
            title = input.value.trim();
        if (!title) return;
        try {
            await requestJson(TODO_API, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    title,
                    completed: false
                })
            });
            input.value = "";
            await muatTugas();
        } catch (error) {
            document.getElementById("status-teks").innerText = "Error: " + error.message;
        }
    });

    async function editTugas(id) {
        selectedTodoId = Number(id);
        try {
            const data = await requestJson(`${TODO_API}&id=${selectedTodoId}`),
                item = data.data || data;
            document.getElementById("editJudulTugas").value = item.title || "";
            document.getElementById("editStatusTugas").value = Boolean(item.completed) ? "1" : "0";
            document.getElementById("editTodoStatus").classList.add("d-none");
            modal("editTodoModal").show();
        } catch (error) {
            alert("Gagal mengambil data tugas: " + error.message);
        }
    }

    document.getElementById("editTodoForm").addEventListener("submit", async e => {
        e.preventDefault();
        const btn = document.getElementById("btnSimpanTodo"),
            status = document.getElementById("editTodoStatus");
        const title = document.getElementById("editJudulTugas").value.trim();
        const completed = document.getElementById("editStatusTugas").value === "1";
        if (!title) {
            status.textContent = "Judul tugas tidak boleh kosong.";
            status.classList.remove("d-none");
            return;
        }
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        try {
            await requestJson(`${TODO_API}&id=${selectedTodoId}`, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    title,
                    completed
                })
            });
            modal("editTodoModal").hide();
            await muatTugas();
        } catch (error) {
            status.textContent = error.message;
            status.classList.remove("d-none");
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
        }
    });

    function hapusTugas(id) {
        selectedTodoId = Number(id);
        document.getElementById("deleteTodoId").textContent = "#" + selectedTodoId;
        document.getElementById("deleteTodoStatus").classList.add("d-none");
        modal("deleteTodoModal").show();
    }

    document.getElementById("btnKonfirmasiHapusTodo").addEventListener("click", async function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghapus...';
        try {
            await requestJson(`${TODO_API}&id=${selectedTodoId}`, {
                method: "DELETE"
            });
            modal("deleteTodoModal").hide();
            await muatTugas();
        } catch (error) {
            const status = document.getElementById("deleteTodoStatus");
            status.textContent = error.message;
            status.classList.remove("d-none");
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash3 me-1"></i>Ya, Hapus';
        }
    });

    muatTugas();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>