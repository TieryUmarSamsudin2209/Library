<?php
$title = "Create Book";
include "views/template/header.php";
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4 class="mb-0">Buat Buku Baru</h4>
                    <a href="/book" class="btn btn-danger">Kembali Ke Pencarian Buku</a>
                </div>
                <div class="card-body">
                    <?php if (isset($_SESSION["ERROR"])) : ?>
                        <div class="alert alert-danger" role="alert">
                            <?= $_SESSION["ERROR"] ?>
                        </div>
                    <?php session_unset();
                    endif ?>

                    <?php if (isset($_SESSION["BOOK_REGISTER"])) : ?>
                        <div class="alert alert-success" role="alert">
                            <?= $_SESSION["BOOK_REGISTER"] ?>
                        </div>
                    <?php session_unset();
                    endif ?>

                    <form method="post" action="/create-book">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul</label>
                                <input
                                    type="text" class="form-control"
                                    placeholder="Masukkan Judul Buku"
                                    id="title"
                                    name="title"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="author" class="form-label">Pencipta</label>
                                <input
                                    type="text" class="form-control"
                                    placeholder="Masukkan Nama Pencipta"
                                    id="author"
                                    name="author"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="year" class="form-label">Tahun</label>
                                <input
                                    type="number" class="form-control"
                                    placeholder="Masukkan Tahun Penerbitan"
                                    id="year"
                                    name="year"
                                    min="1000"
                                    max="<?= date('Y') ?>"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Jumlah</label>
                                <input
                                    type="number" class="form-control"
                                    placeholder="Masukkan Jumlah Buku"
                                    id="quantity"
                                    name="quantity"
                                    min="1"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($data as $category) : ?>
                                        <option value="<?= $category['id'] ?>"><?= $category['category_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">Buat</button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "views/template/footer.php" ?>