<?php
$base = "http://localhost/meera/backend/";
?>

<!-- SIDEBAR -->
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark"
    style="width: 240px; height: 100vh; position: fixed; top:56px;">

    <!-- LOGO / TITLE -->
    <a href="<?= $base ?>dashboard.php"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Riwaayat</span>
    </a>

    <hr>

    <!-- MENU -->
    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item">
            <a href="<?= $base ?>dashboard.php" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="<?= $base ?>bridal/list.php" class="nav-link text-white">
                <i class="bi bi-person-lines-fill me-2"></i>
                Bridal Looks
            </a>
        </li>

        <li>
            <a href="<?= $base ?>collections/list.php" class="nav-link text-white">
                <i class="bi bi-grid me-2"></i>
                Collections
            </a>
        </li>
        <li>
            <a href="<?= $base ?>collections/list.php" class="nav-link text-white">
                <i class="bi bi-grid me-2"></i>
                Products
            </a>
        </li>

        <li>
            <a href="<?= $base ?>index/list.php" class="nav-link text-white">
                <i class="bi bi-layout-text-window me-2"></i>
                Homepage Sections
            </a>
        </li>

    </ul>

    <hr>

    <!-- FOOTER USER -->
    <div class="d-flex align-items-center">
        <i class="bi bi-person-circle fs-4 me-2"></i>
        <strong>Admin</strong>
    </div>

</div>

<!-- MAIN CONTENT WRAPPER -->
<div style="margin-left: 240px;">