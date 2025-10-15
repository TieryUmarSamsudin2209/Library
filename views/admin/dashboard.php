<?php
$title = "DASHBOARD";
require_once "views/template/header.php";
?>

<div class="container rounded shadow mt-4 p-4 text-center">
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <h2>Halaman Dashboard</h2>
        <a href="/logout" class="btn btn-outline-danger"><i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar</a>
    </div>
    <h1>Selamat Datang, <?= $data["full_name"] ?>!</h1>
    <h1>Peran, <?= $data["role"] ?></h1>
    <div class="row">
        <div class="col-lg-6 col-md-6 col-12">
            <a href="/create-book">
                <div class="card bg-success text-light m-2">
                    <h1>Buat Buku</h1>
                </div>
            </a>
        </div>
        <div class="col-lg-6 col-md-6 col-12">
            <a href="/create-member">
                <div class="card bg-primary text-light m-2">
                    <h1>Buat Member</h1>
                </div>
            </a>
        </div>
    </div>
</div>

<?php require_once "views/template/footer.php" ?>