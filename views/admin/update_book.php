<?php
$title = "Update Book";
include "views/template/header.php";
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Book</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION["ERROR"])) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $_SESSION["ERROR"] ?>
                        </div>
                    <?php session_unset();
                    endif ?>

                    <form method="post" action="/edit-book/<?= $data['book']['id'] ?>">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input
                                type="text" class="form-control"
                                placeholder="Enter book title"
                                id="title"
                                name="title"
                                value="<?= htmlspecialchars($data['book']['title']) ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="author" class="form-label">Author</label>
                            <input
                                type="text" class="form-control"
                                placeholder="Enter author name"
                                id="author"
                                name="author"
                                value="<?= htmlspecialchars($data['book']['author']) ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input
                                type="number" class="form-control"
                                placeholder="Enter publication year"
                                id="year"
                                name="year"
                                value="<?= htmlspecialchars($data['book']['year']) ?>"
                                min="1000"
                                max="<?= date('Y') ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input
                                type="number" class="form-control"
                                placeholder="Enter quantity"
                                id="quantity"
                                name="quantity"
                                value="<?= htmlspecialchars($data['book']['quantity']) ?>"
                                min="1"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach ($data['categories'] as $category) : ?>
                                    <option value="<?= $category['id'] ?>" 
                                        <?= ($data['book']['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                        <?= $category['category_name'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Update Book</button>
                            <a href="/book" class="btn btn-secondary">Back to Books</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "views/template/footer.php" ?>