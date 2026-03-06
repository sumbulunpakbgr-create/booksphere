<?php
// ── SESSION & CONFIG ──
session_start();

// Data buku trending (simulasi database)
$trending_books = [
    [
        'id'    => 1,
        'title' => 'Dear J',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1621609063i/57989714.jpg',
        'fallback' => '1a1a1a',
    ],
    [
        'id'    => 2,
        'title' => 'Atomic Habits',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1655988385i/40121378.jpg',
        'fallback' => 'f5a623',
    ],
    [
        'id'    => 3,
        'title' => 'The Astronomer and the Stars',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1659026046i/62038507.jpg',
        'fallback' => '6c3483',
    ],
    [
        'id'    => 4,
        'title' => 'Bumi',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1388438694i/20693097.jpg',
        'fallback' => '1e8449',
    ],
    [
        'id'    => 5,
        'title' => 'Bicara Itu Ada Seninya',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1497362055i/35297259.jpg',
        'fallback' => 'c0392b',
    ],
    [
        'id'    => 6,
        'title' => 'Malioboro at Midnight',
        'img'   => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1568084617i/48044418.jpg',
        'fallback' => '2c3e50',
    ],
];

// Buku Featured
$featured = [
    'title' => 'My Library',
    'desc'  => 'Nora Seed, wanita 35 tahun yang depresi dan mencoba bunuh diri karena merasa hidupnya gagal dan penuh penyesalan. Ia terbangun di perpustakaan ajaib di antara hidup dan mati, di mana ia bisa mencoba berbagai kehidupan alternatif berdasarkan keputusan masa lalu yang berbeda.',
    'img'   => 'https://upload.wikimedia.org/wikipedia/en/8/80/The_Midnight_Library.jpg',
];

// Notifikasi (simulasi)
$notifications = [
    ['icon' => '📗', 'text' => '<strong>Buku baru!</strong> "Atomic Habits" tersedia di perpustakaan Anda.'],
    ['icon' => '⏰', 'text' => '<strong>Pengingat:</strong> Selesaikan "The Midnight Library" hari ini.'],
];
$notif_count = count($notifications);

// User info (simulasi session)
$user_name   = $_SESSION['user_name']   ?? 'User';
$user_avatar = $_SESSION['user_avatar'] ?? '👩';

// Halaman aktif
$page = isset($_GET['page']) ? htmlspecialchars($_GET['page']) : 'dashboard';
$allowed_pages = ['dashboard', 'library', 'download', 'favorite', 'setting'];
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

// Handle search
$search_query = '';
if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $search_query = htmlspecialchars(trim($_GET['q']));
}

// Handle logout POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'logout') {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

// Nav menu config
$nav_items = [
    ['id' => 'dashboard', 'icon' => '🏠', 'label' => 'Dasboard'],
    ['id' => 'buku',   'icon' => '📚', 'label' => 'katalog buku'],
    ['id' => 'denda',  'icon' => '⬇️', 'label' => 'denda'],
    ['id' => 'favorite',  'icon' => '⭐', 'label' => 'favorite'],
    ['id' => 'logout',   'icon' => '⚙️', 'label' => 'logout'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Bookshpere - <?= ucfirst($page) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Nunito', sans-serif;
    background: #e8e8e8;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* ── TOPBAR ── */
  .topbar {
    display: flex;
    align-items: center;
    background: #5a5a5a;
    padding: 0 28px;
    height: 68px;
    gap: 20px;
    position: sticky;
    top: 0;
    z-index: 100;
  }
  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    text-decoration: none;
    flex-shrink: 0;
  }
  .logo-icon {
    width: 44px; height: 44px;
    background: #222;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Playfair Display', serif;
    font-size: 22px; color: #fff; font-weight: 700; letter-spacing: -1px;
  }
  .logo-text {
    font-family: 'Playfair Display', serif;
    font-size: 18px; font-weight: 700; color: #fff; letter-spacing: 1px;
  }
  .search-bar {
    flex: 1; max-width: 580px; margin: 0 auto; position: relative;
  }
  .search-bar input {
    width: 100%; height: 42px; border-radius: 30px; border: none;
    background: #fff; padding: 0 18px 0 44px;
    font-size: 15px; outline: none; font-family: 'Nunito', sans-serif; color: #333;
  }
  .search-bar .search-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: #888; font-size: 17px;
  }
  .topbar-right {
    display: flex; align-items: center; gap: 18px; margin-left: auto;
  }
  .notif-btn {
    position: relative; background: none; border: none;
    cursor: pointer; color: #fff; font-size: 26px; padding: 4px; line-height: 1;
  }
  .notif-badge {
    position: absolute; top: 0; right: 0;
    background: #e74c3c; color: #fff; font-size: 10px; font-weight: 700;
    width: 16px; height: 16px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .user-btn {
    display: flex; align-items: center; gap: 8px;
    background: none; border: none; cursor: pointer;
    color: #fff; font-family: 'Nunito', sans-serif; font-size: 16px; font-weight: 600;
  }
  .user-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, #f8a5c2, #f78fb3);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; overflow: hidden;
  }
  .user-dropdown { position: relative; }
  .dropdown-menu {
    display: none; position: absolute; right: 0; top: calc(100% + 10px);
    background: #fff; border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,.18);
    min-width: 150px; overflow: hidden; z-index: 200;
  }
  .dropdown-menu a {
    display: block; padding: 11px 20px; font-size: 14px;
    color: #333; text-decoration: none; transition: background .15s;
  }
  .dropdown-menu a:hover { background: #f0f0f0; }
  .user-dropdown.open .dropdown-menu { display: block; }

  /* ── LAYOUT ── */
  .layout { display: flex; flex: 1; }

  /* ── SIDEBAR ── */
  .sidebar {
    width: 240px; background: #d6d6d6; flex-shrink: 0;
    padding: 28px 16px; display: flex; flex-direction: column;
    gap: 10px; min-height: calc(100vh - 68px);
  }
  .nav-btn {
    display: flex; align-items: center; gap: 14px;
    padding: 13px 18px; border-radius: 14px; background: #b8b8b8;
    border: none; cursor: pointer; font-family: 'Nunito', sans-serif;
    font-size: 16px; font-weight: 700; color: #222;
    transition: background .18s, transform .12s;
    text-align: left; width: 100%; text-decoration: none;
  }
  .nav-btn:hover { background: #a0a0a0; transform: translateX(3px); }
  .nav-btn.active { background: #888; color: #fff; }
  .nav-icon { font-size: 22px; color: #444; flex-shrink: 0; }
  .nav-btn.active .nav-icon { color: #fff; }
  .sidebar-spacer { flex: 1; }
  .logout-form { margin: 0; }

  /* ── MAIN ── */
  .main { flex: 1; padding: 28px 32px; overflow-y: auto; }

  /* Search result banner */
  .search-banner {
    background: #888; color: #fff; border-radius: 14px;
    padding: 14px 24px; margin-bottom: 24px; font-size: 15px; font-weight: 600;
    display: flex; align-items: center; justify-content: space-between;
  }
  .search-banner a {
    color: #fff; text-decoration: underline; font-size: 13px;
  }

  /* Page content for non-dashboard */
  .page-content {
    background: #d6d6d6; border-radius: 20px; padding: 40px;
    text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,.08);
  }
  .page-content .page-icon { font-size: 64px; margin-bottom: 16px; }
  .page-content h2 {
    font-family: 'Playfair Display', serif; font-size: 28px;
    color: #111; margin-bottom: 12px;
  }
  .page-content p { font-size: 15px; color: #555; }

  /* ── FEATURED CARD ── */
  .featured-card {
    background: #d6d6d6; border-radius: 20px; padding: 32px 36px;
    display: flex; align-items: center; gap: 32px;
    margin-bottom: 32px; box-shadow: 0 2px 12px rgba(0,0,0,.08);
  }
  .featured-info { flex: 1; }
  .featured-title {
    font-family: 'Playfair Display', serif; font-size: 36px;
    font-weight: 700; color: #111; margin-bottom: 16px; line-height: 1.1;
  }
  .featured-desc {
    font-size: 15px; color: #333; line-height: 1.65;
    margin-bottom: 24px; max-width: 560px;
  }
  .read-btn {
    background: #888; color: #fff; border: none; border-radius: 30px;
    padding: 13px 40px; font-family: 'Nunito', sans-serif;
    font-size: 16px; font-weight: 700; cursor: pointer;
    transition: background .18s, transform .12s; display: inline-block;
  }
  .read-btn:hover { background: #555; transform: translateY(-2px); }
  .featured-cover {
    width: 160px; flex-shrink: 0; border-radius: 12px;
    overflow: hidden; box-shadow: 0 6px 24px rgba(0,0,0,.22);
  }
  .featured-cover img { width: 100%; display: block; }

  /* ── TRENDING ── */
  .section-title {
    font-family: 'Playfair Display', serif; font-size: 28px;
    font-weight: 700; color: #111; margin-bottom: 18px;
  }
  .trending-section {
    background: #d6d6d6; border-radius: 20px; padding: 24px 28px;
    box-shadow: 0 2px 12px rgba(0,0,0,.08);
  }
  .books-row {
    display: flex; gap: 16px; overflow-x: auto; padding-bottom: 8px;
    scrollbar-width: thin; scrollbar-color: #aaa #e0e0e0;
  }
  .books-row::-webkit-scrollbar { height: 6px; }
  .books-row::-webkit-scrollbar-thumb { background: #aaa; border-radius: 3px; }
  .book-card {
    flex-shrink: 0; width: 130px; cursor: pointer; border-radius: 10px;
    overflow: hidden; transition: transform .18s, box-shadow .18s;
    box-shadow: 0 3px 10px rgba(0,0,0,.15);
  }
  .book-card:hover { transform: translateY(-5px) scale(1.03); box-shadow: 0 10px 28px rgba(0,0,0,.22); }
  .book-card img { width: 100%; height: 190px; object-fit: cover; display: block; }

  /* ── MODAL ── */
  .modal-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.55); z-index: 300;
    align-items: center; justify-content: center;
  }
  .modal-overlay.open { display: flex; }
  .modal {
    background: #fff; border-radius: 20px; padding: 36px;
    max-width: 440px; width: 90%; text-align: center;
    box-shadow: 0 16px 48px rgba(0,0,0,.25);
    animation: popIn .22s ease;
  }
  @keyframes popIn {
    from { opacity: 0; transform: scale(.9); }
    to   { opacity: 1; transform: scale(1); }
  }
  .modal h3 { font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 12px; color: #111; }
  .modal p  { font-size: 14px; color: #555; line-height: 1.6; margin-bottom: 24px; }
  .modal-btns { display: flex; gap: 12px; justify-content: center; }
  .modal-btns button {
    padding: 11px 28px; border-radius: 30px; border: none;
    font-family: 'Nunito', sans-serif; font-size: 14px; font-weight: 700;
    cursor: pointer; transition: opacity .15s;
  }
  .modal-btns button:hover { opacity: .8; }
  .btn-primary { background: #555; color: #fff; }
  .btn-secondary { background: #e0e0e0; color: #333; }

  /* ── NOTIF PANEL ── */
  .notif-panel {
    display: none; position: absolute; right: 0; top: calc(100% + 10px);
    background: #fff; border-radius: 14px;
    box-shadow: 0 8px 30px rgba(0,0,0,.18);
    width: 280px; z-index: 200; overflow: hidden;
  }
  .notif-panel.open { display: block; }
  .notif-header { padding: 14px 18px; font-weight: 700; font-size: 14px; border-bottom: 1px solid #eee; color: #333; }
  .notif-item { padding: 12px 18px; font-size: 13px; color: #444; border-bottom: 1px solid #f5f5f5; }
  .notif-item:last-child { border-bottom: none; }
  .notif-item strong { color: #111; }
  .notif-wrap { position: relative; }
</style>
</head>
<body>

<!-- ══════════════════════════════════
     TOPBAR
══════════════════════════════════ -->
<header class="topbar">
  <a href="index.php" class="logo">
    <div class="logo-icon">Bs</div>
    <span class="logo-text">BOOKSHPERE</span>
  </a>

  <!-- Search Form (GET method) -->
  <form class="search-bar" method="GET" action="index.php">
    <?php if ($page !== 'dashboard'): ?>
      <input type="hidden" name="page" value="<?= $page ?>"/>
    <?php endif; ?>
    <span class="search-icon">🔍</span>
    <input
      type="text"
      name="q"
      id="searchInput"
      placeholder="mencari penulis buku."
      value="<?= htmlspecialchars($search_query) ?>"
      autocomplete="off"
    />
  </form>

  <div class="topbar-right">
    <!-- Notifikasi -->
    <div class="notif-wrap">
      <button class="notif-btn" id="notifBtn" title="Notifikasi">
        🔔
        <?php if ($notif_count > 0): ?>
          <span class="notif-badge" id="notifBadge"><?= $notif_count ?></span>
        <?php endif; ?>
      </button>
      <div class="notif-panel" id="notifPanel">
        <div class="notif-header">Notifikasi (<?= $notif_count ?>)</div>
        <?php foreach ($notifications as $notif): ?>
          <div class="notif-item">
            <?= $notif['icon'] ?> <?= $notif['text'] ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- User Dropdown -->
    <div class="user-dropdown" id="userDropdown">
      <button class="user-btn" id="userBtn">
        <div class="user-avatar"><?= $user_avatar ?></div>
        <?= htmlspecialchars($user_name) ?>
        <span>▾</span>
      </button>
      <div class="dropdown-menu">
        <a href="#" onclick="showModal('profile'); return false;">Profil Saya</a>
        <a href="index.php?page=setting">Pengaturan</a>
        <a href="#" onclick="showModal('logout'); return false;">Log Out</a>
      </div>
    </div>
  </div>
</header>

<!-- ══════════════════════════════════
     LAYOUT
══════════════════════════════════ -->
<div class="layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <?php foreach ($nav_items as $nav): ?>
      <a
        href="index.php?page=<?= $nav['id'] ?>"
        class="nav-btn <?= ($page === $nav['id']) ? 'active' : '' ?>"
      >
        <span class="nav-icon"><?= $nav['icon'] ?></span>
        <?= htmlspecialchars($nav['label']) ?>
      </a>
    <?php endforeach; ?>

    <div class="sidebar-spacer"></div>

    <!-- Logout via POST -->
    <form class="logout-form" method="POST" action="index.php">
      <input type="hidden" name="action" value="logout"/>
      <button type="submit" class="nav-btn">
        <span class="nav-icon">🚪</span> Log Out
      </button>
    </form>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main">

    <?php if ($search_query !== ''): ?>
      <!-- Search Result Banner -->
      <div class="search-banner">
        <span>🔍 Hasil pencarian untuk: "<strong><?= $search_query ?></strong>"</span>
        <a href="index.php?page=<?= $page ?>">✕ Hapus pencarian</a>
      </div>
    <?php endif; ?>

    <?php if ($page === 'dashboard'): ?>
      <!-- ── DASHBOARD ── -->

      <!-- Featured Book -->
      <div class="featured-card">
        <div class="featured-info">
          <h2 class="featured-title"><?= htmlspecialchars($featured['title']) ?></h2>
          <p class="featured-desc"><?= htmlspecialchars($featured['desc']) ?></p>
          
        </div>
        <div class="featured-cover">
          <img
            src="<?= htmlspecialchars($featured['img']) ?>"
            alt="<?= htmlspecialchars($featured['title']) ?>"
            onerror="this.src='https://via.placeholder.com/160x230/1a1a2e/ffffff?text=The+Midnight+Library'"
          />
        </div>
      </div>

      <!-- Trending Books -->
      <div class="trending-section">
        <h3 class="section-title">Trending now</h3>
        <div class="books-row">
          <?php foreach ($trending_books as $book): ?>
            <div class="book-card" onclick="openBook('<?= htmlspecialchars(addslashes($book['title'])) ?>')">
              <img
                src="<?= htmlspecialchars($book['img']) ?>"
                alt="<?= htmlspecialchars($book['title']) ?>"
                onerror="this.src='https://via.placeholder.com/130x190/<?= $book['fallback'] ?>/ffffff?text=<?= urlencode($book['title']) ?>'"
              />
            </div>
          <?php endforeach; ?>
        </div>
      </div>

    <?php elseif ($page === 'library'): ?>
      <div class="page-content">
        <div class="page-icon">📚</div>
        <h2>katalog buku</h2>
        <p>Koleksi buku Anda akan ditampilkan di sini. Fitur sedang dalam pengembangan.</p>
      </div>

    <?php elseif ($page === 'download'): ?>
      <div class="page-content">
        <div class="page-icon">⬇️</div>
        <h2>Denda</h2>
       
      </div>

    <?php elseif ($page === 'favorite'): ?>
      <div class="page-content">
        <div class="page-icon">🖤</div>
        <h2>Favorite</h2>
        <p>Buku favorit Anda akan ditampilkan di sini.</p>
      </div>

    <?php endif; ?>

  </main>
</div>

<!-- ══════════════════════════════════
     MODAL
══════════════════════════════════ -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <h3 id="modalTitle">Judul</h3>
    <p id="modalDesc">Deskripsi</p>
    <div class="modal-btns">
      <button class="btn-primary" id="modalConfirm" onclick="closeModal()">OK</button>
      <button class="btn-secondary" onclick="closeModal()">Tutup</button>
    </div>
  </div>
</div>

<!-- Logout Confirm Form (hidden, disubmit via JS) -->
<form id="logoutForm" method="POST" action="index.php" style="display:none;">
  <input type="hidden" name="action" value="logout"/>
</form>

<!-- ══════════════════════════════════
     JAVASCRIPT
══════════════════════════════════ -->
<script>
  // ── MODAL ──
  function showModal(type, extra) {
    const overlay = document.getElementById('modalOverlay');
    const title   = document.getElementById('modalTitle');
    const desc    = document.getElementById('modalDesc');
    const confirm = document.getElementById('modalConfirm');

    const configs = {
      read    : { t: '📖 Baca Buku', d: 'Anda akan membaca "<?= htmlspecialchars(addslashes($featured['title'])) ?>". Siap memulai perjalanan membaca?', btn: 'Mulai Baca' },
      profile : { t: '👤 Profil Saya', d: 'Halaman profil pengguna sedang dalam pengembangan.', btn: 'OK' },
      logout  : { t: '🚪 Log Out', d: 'Apakah Anda yakin ingin keluar dari akun Anda?', btn: 'Ya, Keluar' },
    };

    const cfg = configs[type] || { t: extra || 'Info', d: 'Fitur ini sedang dikembangkan.', btn: 'OK' };
    title.textContent   = cfg.t;
    desc.textContent    = cfg.d;
    confirm.textContent = cfg.btn;

    // Khusus logout → submit form
    if (type === 'logout') {
      confirm.onclick = () => document.getElementById('logoutForm').submit();
    } else {
      confirm.onclick = () => closeModal();
    }

    overlay.classList.add('open');
  }

  function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
  }

  document.getElementById('modalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });

  // ── BOOK ──
  function openBook(title) {
    const overlay = document.getElementById('modalOverlay');
    const titleEl = document.getElementById('modalTitle');
    const descEl  = document.getElementById('modalDesc');
    const confirm = document.getElementById('modalConfirm');

    titleEl.textContent   = '📚 ' + title;
    descEl.textContent    = 'Anda memilih buku "' + title + '". Fitur membaca akan segera tersedia!';
    confirm.textContent   = 'Tambah ke Library';
    confirm.onclick       = () => closeModal();
    overlay.classList.add('open');
  }

  // ── NOTIFIKASI ──
  document.getElementById('notifBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    const panel = document.getElementById('notifPanel');
    panel.classList.toggle('open');
    document.getElementById('userDropdown').classList.remove('open');
    const badge = document.getElementById('notifBadge');
    if (badge) badge.style.display = 'none';
  });

  // ── USER DROPDOWN ──
  document.getElementById('userBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    document.getElementById('userDropdown').classList.toggle('open');
    document.getElementById('notifPanel').classList.remove('open');
  });

  document.addEventListener('click', function() {
    document.getElementById('userDropdown').classList.remove('open');
    document.getElementById('notifPanel').classList.remove('open');
  });
</script>
</body>
</html>