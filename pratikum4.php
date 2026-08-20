<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Praktikum 4 - Loading & Error Handling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1e3a8a;
        --cyan: #06b6d4;
        --navy: #172554;
        --bg: #f6f8fc;
        --text: #172033;
        --muted: #64748b;
        --border: #e2e8f0;
    }

    * {
        box-sizing: border-box
    }

    body {
        font-family: Inter, system-ui, -apple-system, sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh
    }

    h1,
    h2,
    h3,
    .brand {
        font-family: Poppins, Inter, sans-serif
    }

    .hero {
        background: linear-gradient(125deg, var(--navy), #1d4ed8 58%, var(--cyan));
        color: #fff;
        padding: 48px 0 76px;
        position: relative;
        overflow: hidden
    }

    .hero:after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 50%;
        right: -90px;
        top: -160px
    }

    .hero:before {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 50%;
        left: -80px;
        bottom: -110px
    }

    .icon-badge {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, .15);
        border: 1px solid rgba(255, 255, 255, .25);
        font-size: 1.55rem
    }

    .main-card {
        margin-top: -44px;
        border: 0;
        border-radius: 24px;
        box-shadow: 0 20px 50px -28px rgba(15, 23, 42, .55);
        position: relative;
        z-index: 2
    }

    .btn-primary {
        background: var(--primary);
        border-color: var(--primary);
        font-weight: 600
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark)
    }

    .stat-card {
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #fff;
        padding: 18px
    }

    .stat-number {
        font-family: Poppins, sans-serif;
        font-size: 1.55rem;
        font-weight: 700;
        color: var(--navy)
    }

    .table-wrap {
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: auto
    }

    .table {
        margin: 0;
        min-width: 720px
    }

    .table thead th {
        background: var(--navy);
        color: #fff;
        white-space: nowrap;
        border: 0;
        padding: 14px
    }

    .table tbody td {
        padding: 14px;
        border-color: var(--border);
        vertical-align: middle
    }

    .table tbody tr:hover {
        background: #f8fbff
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        font-weight: 700;
        font-size: .78rem
    }

    .badge-selesai {
        background: #dcfce7;
        color: #15803d
    }

    .badge-belum {
        background: #fee2e2;
        color: #b91c1c
    }

    .empty-state {
        text-align: center;
        padding: 48px 20px;
        color: var(--muted)
    }

    .toast-container {
        z-index: 1080
    }

    .action-btn {
        width: 36px;
        height: 36px;
        display: inline-grid;
        place-items: center;
        border-radius: 10px
    }

    .form-control,
    .form-select {
        border-color: #dbe2ea;
        border-radius: 11px;
        padding: .72rem .9rem
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12)
    }

    .status-box {
        border-radius: 13px
    }

    @media(max-width:576px) {
        .hero {
            padding: 38px 0 68px
        }

        .hero h1 {
            font-size: 1.85rem
        }

        .main-card {
            margin-top: -34px;
            border-radius: 20px
        }

        .table {
            min-width: 680px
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

    <nav class="site-nav" id="siteNav" style="--nav-accent:#2563eb;--nav-accent-soft:#eff6ff;">
        <div class="nav-wrap">
            <a href="pratikum4.php" class="nav-brand">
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

        var current = (location.pathname.split('/').pop() || 'pratikum4.php');
        document.querySelectorAll('#navLinks a').forEach(function(a) {
            if (a.getAttribute('data-page') === current) {
                a.classList.add('active');
            }
        });
    })();
    </script>
    <!-- ============================================================ -->

    <header class="hero">
        <div class="container position-relative">
            <div class="icon-badge mb-3"><i class="bi bi-arrow-repeat"></i></div>
            <div class="text-uppercase small fw-bold opacity-75 mb-2">Praktikum 4 · Loading & Error Handling</div>
            <h1 class="fw-bold mb-2">Uji Koneksi API</h1>
            <p class="mb-0 opacity-75">Pantau proses loading, keberhasilan, dan error saat mengambil data.</p>
        </div>
    </header>
    <main class="container pb-5">
        <section class="card main-card p-3 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="text-primary small fw-bold text-uppercase">Status koneksi</div>
                    <h2 class="h4 fw-bold mb-1">Ambil Data Pengguna</h2>
                    <p class="text-secondary mb-0">Klik tombol untuk menguji respons API.</p>
                </div>
                <button id="btnLoad" class="btn btn-primary px-4" onclick="loadData()"><i
                        class="bi bi-arrow-repeat me-2"></i>Ambil Data</button>
            </div>
            <div id="status" class="alert alert-secondary status-box d-flex align-items-center gap-2"><i
                    class="bi bi-info-circle"></i><span>Belum ada permintaan.</span></div>
            <div id="daftarUser" class="list-group list-group-flush"></div>
            <div id="empty" class="empty-state d-none"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Data tidak tersedia.
            </div>
        </section>
    </main>
    <script>
    const $ = id => document.getElementById(id);
    const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    } [c]));
    async function requestJson(url, options = {}) {
        const r = await fetch(url, options),
            t = await r.text();
        let d = {};
        try {
            d = JSON.parse(t)
        } catch {
            throw new Error('Respons bukan JSON (HTTP ' + r.status + ').')
        }
        if (!r.ok) throw new Error(d.message || 'Request gagal.');
        return d;
    }
    async function loadData() {
        $('btnLoad').disabled = true;
        $('btnLoad').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memuat...';
        $('status').className = 'alert alert-warning status-box d-flex align-items-center gap-2';
        $('status').innerHTML =
            '<span class="spinner-border spinner-border-sm"></span><span>Sedang mengambil data dari server...</span>';
        $('daftarUser').innerHTML = '';
        $('empty').classList.add('d-none');
        try {
            const data = await requestJson('api.php?resource=users');
            $('status').className = 'alert alert-success status-box d-flex align-items-center gap-2';
            $('status').innerHTML = '<i class="bi bi-check-circle-fill"></i><span>Berhasil! ' + data.length +
                ' data diterima dari API.</span>';
            $('daftarUser').innerHTML = data.map(item => `
     <div class="list-group-item py-3 px-0 d-flex flex-wrap justify-content-between gap-2">
       <div><div class="fw-bold">${esc(item.name)}</div><div class="text-secondary small">${esc(item.email)}</div></div>
       <span class="badge text-bg-success align-self-center">API OK</span>
     </div>`).join('');
            if (!data.length) $('empty').classList.remove('d-none');
        } catch (e) {
            $('status').className = 'alert alert-danger status-box d-flex align-items-center gap-2';
            $('status').innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i><span>' + esc(e.message) +
                '</span>';
        } finally {
            $('btnLoad').disabled = false;
            $('btnLoad').innerHTML = '<i class="bi bi-arrow-repeat me-2"></i>Ambil Data';
        }
    }
    </script>
</body>

</html>