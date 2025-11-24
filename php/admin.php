<?php
session_start();
if (!isset($_SESSION['user_id'], $_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/db_connection.php";
require_once __DIR__ . "/func_book.php";
require_once __DIR__ . "/func_auth.php";
require_once __DIR__ . "/func_category.php";

$books      = get_all_book($conn);
$authors    = get_all_author($conn);
$categories = get_all_category($conn);

$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

$bookCount      = $books === 0 ? 0 : count($books);
$authorCount    = $authors === 0 ? 0 : count($authors);
$categoryCount  = $categories === 0 ? 0 : count($categories);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>LeafLit · Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="admin.php">LeafLit Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                    aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Storefront</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_category.php">Add Category</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_author.php">Add Author</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-light text-primary ms-lg-3" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <header class="mb-4">
            <p class="text-uppercase text-muted small mb-1">Dashboard</p>
            <h1 class="h3 mb-0">Content overview</h1>
        </header>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?=htmlspecialchars($success)?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?=htmlspecialchars($error)?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <section class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card p-4">
                    <p class="text-muted text-uppercase small mb-1">Books</p>
                    <h2 class="display-6 mb-0"><?=$bookCount?></h2>
                    <p class="text-muted small mb-0">Ready for download</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4">
                    <p class="text-muted text-uppercase small mb-1">Categories</p>
                    <h2 class="display-6 mb-0"><?=$categoryCount?></h2>
                    <p class="text-muted small mb-0">Organizing the shelf</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4">
                    <p class="text-muted text-uppercase small mb-1">Authors</p>
                    <h2 class="display-6 mb-0"><?=$authorCount?></h2>
                    <p class="text-muted small mb-0">Voices in the library</p>
                </div>
            </div>
        </section>

        <section class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h5 mb-0">Books</h2>
                    <small class="text-muted">Manage every downloadable title</small>
                </div>
                <a class="btn btn-primary btn-sm" href="add_book.php">Add new</a>
            </div>
            <div class="card-body p-0">
                <?php if ($bookCount === 0): ?>
                    <p class="text-center text-muted py-5 mb-0">No books uploaded yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Category</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0; foreach ($books as $book): $i++;
                                    $coverPath = "../uploads/cover/" . $book['cover'];
                                    if (!is_file(__DIR__ . '/../uploads/cover/' . $book['cover'])) {
                                        $coverPath = "https://dummyimage.com/60x80/ced4da/6c757d&text=Cover";
                                    }
                                    $filePath   = "../uploads/files/" . $book['file'];
                                    $fileExists = is_file(__DIR__ . '/../uploads/files/' . $book['file']);
                                ?>
                                    <tr>
                                        <td><?=$i?></td>
                                        <td class="d-flex align-items-center gap-3">
                                            <img src="<?=$coverPath?>" alt="<?=$book['title']?>" class="rounded" width="60">
                                            <span><?=$book['title']?></span>
                                        </td>
                                        <td><?=$book['author_name'] ?? 'Unassigned'?></td>
                                        <td><?=$book['category_name'] ?? 'Uncategorized'?></td>
                                        <td>
                                            <?php if ($fileExists): ?>
                                                <a href="<?=$filePath?>" class="btn btn-sm btn-outline-secondary" target="_blank">Open</a>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-warning">Missing file</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <div class="row g-4">
            <section class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h5 mb-0">Categories</h2>
                            <small class="text-muted">Classify the collection</small>
                        </div>
                        <a class="btn btn-outline-primary btn-sm" href="add_category.php">Add</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($categoryCount === 0): ?>
                            <p class="text-center text-muted py-5 mb-0">No categories created yet.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($categories as $index => $category): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><?=$category['category']?></span>
                                        <span class="badge bg-secondary-subtle text-secondary">#<?=($index + 1)?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h5 mb-0">Authors</h2>
                            <small class="text-muted">Voices powering the store</small>
                        </div>
                        <a class="btn btn-outline-primary btn-sm" href="add_author.php">Add</a>
                    </div>
                    <div class="card-body p-0">
                        <?php if ($authorCount === 0): ?>
                            <p class="text-center text-muted py-5 mb-0">No authors added yet.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($authors as $index => $author): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <span><?=$author['name']?></span>
                                        <span class="badge bg-secondary-subtle text-secondary">#<?=($index + 1)?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>