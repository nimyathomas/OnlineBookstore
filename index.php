
<?php
require_once __DIR__ . '/php/db_connection.php';
require_once __DIR__ . '/php/func_book.php';
require_once __DIR__ . '/php/func_category.php';

$searchQuery      = trim($_GET['search'] ?? '');
$selectedCategory = $_GET['category'] ?? 'all';
$filters          = [];

if ($selectedCategory !== 'all' && $selectedCategory !== '') {
    $filters['category_id'] = (int) $selectedCategory;
}

if ($searchQuery !== '') {
    $filters['search'] = $searchQuery;
}

$books       = get_books($conn, $filters);
$categories  = get_all_category($conn);
$categories  = $categories === 0 ? [] : $categories;
$featured    = get_books($conn, ['limit' => 3]);
$resultCount = count($books);

$selectedCategoryLabel = 'All books';
if ($selectedCategory !== 'all' && $selectedCategory !== '') {
    foreach ($categories as $category) {
        if ($category['id'] == $selectedCategory) {
            $selectedCategoryLabel = $category['category'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>LeafLit · Online Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-bold text-primary" href="index.php">LeafLit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= empty($_GET) ? 'active' : '' ?>" href="index.php">Store</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#curated">Curated Picks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary ms-lg-3" href="login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <p class="text-uppercase fw-semibold small mb-3 letterspace-2">New season, new pages</p>
                    <h1 class="display-4 fw-bold mb-3">Discover, collect, and download books that inspire</h1>
                    <p class="lead opacity-75 mb-4">Search the library, filter by genre, and access beautifully crafted stories in seconds.</p>
                    <form class="row g-2" method="get" action="index.php">
                        <div class="col-md-8">
                            <input type="text" name="search" class="form-control form-control-lg" placeholder="Search by title, author, or theme" value="<?=htmlspecialchars($searchQuery)?>">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-lg" name="category">
                                <option value="all" <?=$selectedCategory === 'all' ? 'selected' : ''?>>All categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?=$category['id']?>" <?=$selectedCategory == $category['id'] ? 'selected' : ''?>>
                                        <?=$category['category']?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-1 d-grid">
                            <button class="btn btn-primary btn-lg w-100" type="submit">Go</button>
                        </div>
                    </form>
                    <?php if ($searchQuery !== '' || ($selectedCategory !== 'all' && $selectedCategory !== '')): ?>
                        <a class="text-white-50 d-inline-flex align-items-center gap-1 mt-3" href="index.php">
                            <span class="small">Clear filters</span>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0">
                    <div class="glow-card p-4">
                        <p class="small text-uppercase text-primary fw-semibold mb-1">Instant downloads</p>
                        <h2 class="h4 text-dark">Built for curious readers</h2>
                        <ul class="list-unstyled text-body-secondary mb-0 mt-3">
                            <li>• Clean, distraction-free reading cards</li>
                            <li>• Categorized by genre to save time</li>
                            <li>• Secure admin dashboard for uploads</li>
                        </ul>
                        <div class="d-flex gap-3 mt-4 flex-wrap">
                            <?php foreach ($featured as $book):
                                $coverPath = "uploads/cover/" . $book['cover'];
                                if (!is_file(__DIR__ . '/' . $coverPath)) {
                                    $coverPath = "https://dummyimage.com/120x160/ced4da/6c757d&text=Book";
                                }
                            ?>
                                <img src="<?=$coverPath?>" alt="<?=$book['title']?>" class="rounded-4 shadow-sm hero-book-cover">
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="row">
            <aside class="col-lg-3 mb-4 mb-lg-0">
                <div class="filter-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-uppercase text-muted mb-0">Browse</h6>
                        <span class="badge bg-primary-subtle text-primary fw-semibold"><?=$resultCount?> titles</span>
                    </div>
                    <?php
                        $allLink = $searchQuery === '' ? 'index.php' : 'index.php?' . http_build_query(['search' => $searchQuery]);
                    ?>
                    <a href="<?=$allLink?>" class="filter-link <?=$selectedCategory === 'all' ? 'active' : ''?>">All titles</a>
                    <?php foreach ($categories as $category):
                        $query = ['category' => $category['id']];
                        if ($searchQuery !== '') {
                            $query['search'] = $searchQuery;
                        }
                        $url = 'index.php?' . http_build_query($query);
                    ?>
                        <a href="<?=$url?>" class="filter-link <?=$selectedCategory == $category['id'] ? 'active' : ''?>">
                            <?=$category['category']?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <div class="cta-card p-4 mt-4" id="contact">
                    <h6 class="text-uppercase text-muted">Need help?</h6>
                    <p class="mb-3">Message the curator team to recommend a book or request a new category.</p>
                    <a class="btn btn-outline-dark w-100" href="mailto:hello@leaflit.demo">Contact Curator</a>
                </div>
            </aside>

            <section class="col-lg-9">
                <header class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                    <div>
                        <p class="text-uppercase text-muted small mb-1">Collection</p>
                        <h2 class="h4 mb-0" id="curated">
                            <?=$selectedCategory === 'all' ? 'All books' : htmlspecialchars($selectedCategoryLabel) . ' picks'?>
                        </h2>
                    </div>
                    <?php if ($resultCount): ?>
                        <span class="text-muted small">Showing <?=$resultCount?> result<?=($resultCount === 1 ? '' : 's')?><?= $searchQuery ? ' for “' . htmlspecialchars($searchQuery) . '”' : '' ?></span>
                    <?php endif; ?>
                </header>

                <?php if (!$resultCount): ?>
                    <div class="empty-state text-center p-5 shadow-sm bg-white rounded-4">
                        <h3 class="fw-semibold mb-2">No matches yet</h3>
                        <p class="text-muted mb-4">Try a different keyword or switch back to “All categories”.</p>
                        <a class="btn btn-primary" href="index.php">Reset search</a>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($books as $book):
                            $coverPath = "uploads/cover/" . $book['cover'];
                            if (!is_file(__DIR__ . '/' . $coverPath)) {
                                $coverPath = "https://dummyimage.com/300x420/ced4da/6c757d&text=Cover";
                            }
                            $filePath   = "uploads/files/" . $book['file'];
                            $fileExists = is_file(__DIR__ . '/' . $filePath);
                        ?>
                            <div class="col-md-6 col-xl-4">
                                <article class="book-card h-100">
                                    <div class="book-cover" style="background-image: url('<?=$coverPath?>');"></div>
                                    <div class="book-body">
                                        <p class="text-uppercase small text-primary mb-1"><?=$book['category_name'] ?? 'Uncategorized'?></p>
                                        <h3 class="h5 mb-1"><?=$book['title']?></h3>
                                        <p class="text-muted small mb-3">by <?=$book['author_name'] ?? 'Unknown author'?></p>
                                        <p class="book-description"><?=$book['description']?></p>
                                        <div class="d-grid gap-2 mt-auto">
                                            <?php if ($fileExists): ?>
                                                <a class="btn btn-primary btn-sm" href="<?=$filePath?>" download>Download PDF</a>
                                                <a class="btn btn-outline-secondary btn-sm" href="<?=$filePath?>" target="_blank">Preview</a>
                                            <?php else: ?>
                                                <span class="text-muted small fst-italic">File not available yet.</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer class="py-5 bg-white border-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0 text-muted">© <?=date('Y')?> LeafLit. Designed for modern browsing.</p>
            <div class="d-flex gap-3">
                <a class="text-muted" href="login.php">Admin dashboard</a>
                <a class="text-muted" href="#contact">Support</a>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>