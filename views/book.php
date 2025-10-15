<?php
$title = "Book";
include "template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <a href="/" class="btn btn-outline-primary"><i class="fa-solid fa-house"></i> Kembali Ke Beranda</a>
        <p>List Book</p>
        <?php if ($isLogin) : ?>
            <a href="/logout" class="btn btn-outline-danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar</a>
        <?php endif; ?>
    </div>
    
    <!-- Search Form -->
    <form method="GET" action="/book">
        <div class="row">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm mb-3">
                    <input
                        type="text" class="form-control"
                        aria-label="Sizing example input"
                        placeholder="Cari Judul Buku..."
                        name="search"
                        value="<?= $_GET['search'] ?? '' ?>"
                        aria-describedby="inputGroup-sizing-sm">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm mb-3">
                    <select class="form-control" name="category_id">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($data['categories'] as $category) : ?>
                            <option value="<?= $category['id'] ?>" 
                                <?= (isset($_GET['category_id']) && $_GET['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                <?= $category['category_name'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="d-grid gap-1">
                    <button type="submit" class="rounded btn-success">Cari</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Add Book Button (Hanya untuk admin) -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
        <div class="mb-3">
            <a href="/create-book" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Buat Buku</a>
        </div>
    <?php endif; ?>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION["ERROR"])) : ?>
        <div class="alert alert-danger" role="alert">
            <?= $_SESSION["ERROR"] ?>
        </div>
    <?php session_unset();
    endif ?>

    <?php if (isset($_SESSION["success"])) : ?>
        <div class="alert alert-success" role="alert">
            <?= $_SESSION["success"] ?>
        </div>
    <?php session_unset();
    endif ?>

    <!-- Books Table -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pencipta</th>
                    <th>Tahun</th>
                    <th>Jumlah</th>
                    <th>Kategori</th>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
                        <th>Tindakan</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['books'])) : ?>
                    <tr>
                        <td colspan="<?= (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? '7' : '6' ?>" class="text-center">
                            No books found
                        </td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; ?>
                    <?php foreach ($data['books'] as $book) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= htmlspecialchars($book['year']) ?></td>
                            <td><?= htmlspecialchars($book['quantity']) ?></td>
                            <td><?= htmlspecialchars($book['category_name']) ?></td>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') : ?>
                                <td>
                                    <a href="/edit-book/<?= $book['id'] ?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen-to-square"></i> Update</a>
                                    <a href="/delete-book/<?= $book['id'] ?>" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete this book?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "template/footer.php" ?>