<?php
session_start();
if (!isset($_SESSION['user_id'], $_SESSION['user_email'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/db_connection.php";
require_once __DIR__ . "/func_auth.php";
require_once __DIR__ . "/func_category.php";

$authors    = get_all_author($conn);
$categories = get_all_category($conn);

$hasAuthors    = is_array($authors) && count($authors) > 0;
$hasCategories = is_array($categories) && count($categories) > 0;
$canPublish   = $hasAuthors && $hasCategories;

$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Add Book · LeafLit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="admin.php">LeafLit Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                    aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="admin.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="add_book.php">Add Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_category.php">Add Category</a></li>
                    <li class="nav-item"><a class="nav-link" href="add_author.php">Add Author</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-light text-primary ms-lg-3" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5" style="max-width: 920px;">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <p class="text-uppercase text-muted small mb-1">Books</p>
                <h1 class="h4 mb-4">Upload a new title</h1>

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

                <?php if (!$canPublish): ?>
                    <div class="alert alert-warning mb-4">
                        You need at least one author and one category before adding books.
                        <div class="mt-3 d-flex gap-2 flex-wrap">
                            <a class="btn btn-sm btn-outline-primary" href="add_author.php">Add author</a>
                            <a class="btn btn-sm btn-outline-primary" href="add_category.php">Add category</a>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="add_book1.php" method="post" enctype="multipart/form-data" class="mt-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Book Title</label>
                            <input type="text" class="form-control form-control-lg" name="title" placeholder="e.g. Crime and Punishment" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Author</label>
                            <select class="form-select form-select-lg" name="author_id" <?=$hasAuthors ? 'required' : 'disabled'?>>
                                <option value=""><?= $hasAuthors ? 'Choose author' : 'Add authors first' ?></option>
                                <?php if ($hasAuthors): ?>
                                    <?php foreach ($authors as $author): ?>
                                        <option value="<?=$author['id']?>"><?=$author['name']?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select class="form-select form-select-lg" name="category_id" <?=$hasCategories ? 'required' : 'disabled'?>>
                                <option value=""><?= $hasCategories ? 'Choose category' : 'Add categories first' ?></option>
                                <?php if ($hasCategories): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?=$category['id']?>"><?=$category['category']?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cover image</label>
                            <input class="form-control" type="file" name="cover" accept="image/png,image/jpeg,image/webp" required>
                            <small class="text-muted">PNG, JPG, WEBP • max 2 MB</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Short description</label>
                            <textarea class="form-control" rows="4" name="description" placeholder="What is this book about?" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Book file (PDF)</label>
                            <input class="form-control" type="file" name="book_file" accept="application/pdf" required>
                            <small class="text-muted">Upload a single PDF up to 15 MB.</small>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-4">
                        <a class="btn btn-outline-secondary" href="admin.php">Cancel</a>
                        <button type="submit" class="btn btn-primary flex-grow-1" <?=$canPublish ? '' : 'disabled'?>>Publish book</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
