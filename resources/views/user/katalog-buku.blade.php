<?php
// Data buku
$books = [
    [
        'id' => 1,
        'title' => 'Rindu Yang Tak Pernah Sirna',
        'author' => 'Nur Dhiyafkia',
        'category' => 'Fiksi',
        'cover' => 'https://via.placeholder.com/160x220/2d1b69/ffffff?text=Rindu',
        'cover_bg' => '#1a0a3d',
    ],
    [
        'id' => 2,
        'title' => 'Tonya',
        'author' => 'Unknown',
        'category' => 'Anak',
        'cover' => 'https://via.placeholder.com/160x220/8fbc5a/ffffff?text=Tonya',
        'cover_bg' => '#8fbc5a',
    ],
    [
        'id' => 3,
        'title' => 'The Messy Life of Blue',
        'author' => 'Shannon Bailey',
        'category' => 'Anak',
        'cover' => 'https://via.placeholder.com/160x220/5bb8d4/ffffff?text=Blue',
        'cover_bg' => '#5bb8d4',
    ],
    [
        'id' => 4,
        'title' => 'Timun Mas',
        'author' => 'Unknown',
        'category' => 'Anak',
        'cover' => 'https://via.placeholder.com/160x220/2d7a3a/ffffff?text=Timun+Mas',
        'cover_bg' => '#2d7a3a',
    ],
    [
        'id' => 5,
        'title' => 'Matilda',
        'author' => 'Roald Dahl',
        'category' => 'Fiksi',
        'cover' => 'https://via.placeholder.com/160x220/e8d5b7/333333?text=Matilda',
        'cover_bg' => '#e8d5b7',
    ],
    [
        'id' => 6,
        'title' => 'The House on Hoarder Hill',
        'author' => 'Mikki Lish',
        'category' => 'Fiksi',
        'cover' => 'https://via.placeholder.com/160x220/1a1a2e/ffffff?text=Hoarder+Hill',
        'cover_bg' => '#1a1a2e',
    ],
    [
        'id' => 7,
        'title' => 'Wonder Wood',
        'author' => 'Unknown',
        'category' => 'Anak',
        'cover' => 'https://via.placeholder.com/160x220/4a9e6b/ffffff?text=Wonder+Wood',
        'cover_bg' => '#4a9e6b',
    ],
    [
        'id' => 8,
        'title' => 'Love Sugar Magic',
        'author' => 'Anna Meriano',
        'category' => 'Anak',
        'cover' => 'https://via.placeholder.com/160x220/1a1a4e/ffffff?text=Love+Sugar+Magic',
        'cover_bg' => '#1a1a4e',
    ],
];

// Filter kategori
$categories = ['Semua kategori', 'Fiksi', 'Anak', 'Non-Fiksi', 'Pendidikan'];

$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : 'Semua kategori';

// Filter buku
$filteredBooks = array_filter($books, function($book) use ($search, $selectedCategory) {
    $matchSearch = empty($search) || 
                   strpos(strtolower($book['title']), $search) !== false || 
                   strpos(strtolower($book['author']), $search) !== false;
    $matchCategory = $selectedCategory === 'Semua kategori' || $book['category'] === $selectedCategory;
    return $matchSearch && $matchCategory;
});

// Detail buku
$detailBook = null;
if (isset($_GET['detail'])) {
    $detailId = (int)$_GET['detail'];
    foreach ($books as $book) {
        if ($book['id'] === $detailId) {
            $detailBook = $book;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            background-color: #2d2d7a;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-icon {
            display: flex;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
        }

        .header-icon span {
            display: block;
            width: 22px;
            height: 3px;
            background: white;
            border-radius: 2px;
        }

        .header-title {
            color: white;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        /* SEARCH BAR */
        .search-container {
            padding: 24px 24px 0 24px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-wrapper {
            position: relative;
            flex: 1;
            max-width: 600px;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
        }

        .search-input {
            width: 100%;
            padding: 11px 16px 11px 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            border-color: #2d2d7a;
        }

        .search-input::placeholder {
            color: #bbb;
        }

        .category-select {
            padding: 11px 36px 11px 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            color: #333;
            outline: none;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            transition: border-color 0.2s;
        }

        .category-select:focus {
            border-color: #2d2d7a;
        }

        /* BOOK GRID */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 24px;
        }

        @media (max-width: 900px) {
            .books-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .books-grid {
                grid-template-columns: 1fr;
            }
        }

        /* BOOK CARD */
        .book-card {
            background: white;
            border-radius: 12px;
            padding: 16px 16px 14px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .book-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,0.13);
            transform: translateY(-2px);
        }

        .book-cover-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .book-cover {
            width: 130px;
            height: 185px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 2px 4px 10px rgba(0,0,0,0.18);
        }

        .book-cover-placeholder {
            width: 130px;
            height: 185px;
            border-radius: 6px;
            box-shadow: 2px 4px 10px rgba(0,0,0,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: white;
            text-align: center;
            padding: 12px;
            line-height: 1.4;
        }

        .btn-detail {
            background-color: #8b1a4a;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 0;
            width: 100%;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: background-color 0.2s;
            letter-spacing: 0.2px;
        }

        .btn-detail:hover {
            background-color: #6d1238;
        }

        /* NO RESULTS */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #999;
            font-size: 16px;
        }

        /* MODAL DETAIL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: white;
            border-radius: 14px;
            padding: 30px;
            max-width: 420px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.25);
            position: relative;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-close {
            position: absolute;
            top: 14px;
            right: 18px;
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #666;
            line-height: 1;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-cover {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .modal-cover-img {
            width: 130px;
            height: 185px;
            border-radius: 8px;
            box-shadow: 2px 6px 16px rgba(0,0,0,0.2);
            object-fit: cover;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
            text-align: center;
            margin-bottom: 6px;
        }

        .modal-author {
            font-size: 14px;
            color: #666;
            text-align: center;
            margin-bottom: 4px;
        }

        .modal-category {
            display: inline-block;
            background: #2d2d7a;
            color: white;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin: 8px auto 0;
            display: flex;
            justify-content: center;
        }

        .modal-category span {
            background: #2d2d7a;
            color: white;
            padding: 3px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-icon">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <div class="header-title">Katalog Buku</div>
</div>

<!-- SEARCH & FILTER -->
<form method="GET" action="">
    <div class="search-container">
        <div class="search-wrapper">
            <span class="search-icon">🔍</span>
            <input 
                type="text" 
                name="search" 
                class="search-input" 
                placeholder="Cari buku..."
                value="<?= htmlspecialchars($search) ?>"
            >
        </div>
        <select name="category" class="category-select" onchange="this.form.submit()">
            <?php foreach ($categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" style="display:none">Cari</button>
    </div>
</form>

<!-- BOOK GRID -->
<div class="books-grid">
    <?php if (empty($filteredBooks)): ?>
        <div class="no-results">
            📚 Tidak ada buku yang ditemukan.
        </div>
    <?php else: ?>
        <?php foreach ($filteredBooks as $book): ?>
            <div class="book-card">
                <div class="book-cover-wrapper">
                    <div class="book-cover-placeholder" style="background-color: <?= htmlspecialchars($book['cover_bg']) ?>">
                        <?= htmlspecialchars($book['title']) ?>
                    </div>
                </div>
                <a class="btn-detail" href="?detail=<?= $book['id'] ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($selectedCategory) ?>">
                    Detail
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- MODAL DETAIL -->
<?php if ($detailBook): ?>
<div class="modal-overlay active" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal-box">
        <button class="modal-close" onclick="window.location.href='?search=<?= urlencode($search) ?>&category=<?= urlencode($selectedCategory) ?>'">&times;</button>
        <div class="modal-cover">
            <div style="width:130px;height:185px;border-radius:8px;background-color:<?= htmlspecialchars($detailBook['cover_bg']) ?>;box-shadow:2px 6px 16px rgba(0,0,0,0.2);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:white;text-align:center;padding:12px;line-height:1.4;">
                <?= htmlspecialchars($detailBook['title']) ?>
            </div>
        </div>
        <div class="modal-title"><?= htmlspecialchars($detailBook['title']) ?></div>
        <div class="modal-author">oleh <?= htmlspecialchars($detailBook['author']) ?></div>
        <div class="modal-category">
            <span><?= htmlspecialchars($detailBook['category']) ?></span>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    function closeModal(event) {
        if (event.target.id === 'modalOverlay') {
            window.location.href = '?search=<?= urlencode($search) ?>&category=<?= urlencode($selectedCategory) ?>';
        }
    }

    // Auto-submit on search input
    const searchInput = document.querySelector('.search-input');
    let debounceTimer;
    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            this.closest('form').submit();
        }, 400);
    });
</script>

</body>
</html>