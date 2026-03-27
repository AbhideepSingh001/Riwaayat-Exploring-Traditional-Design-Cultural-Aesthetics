<?php
$base = "http://localhost/meera/backend/";
?>
<style>
    body {
        margin: 0;
        font-family: Arial;
    }

    .sidebar {
        width: 240px;
        height: 100vh;
        background: #111827;
        color: #fff;
        position: fixed;
        padding-top: 20px;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar a {
        display: block;
        color: #ddd;
        padding: 12px 20px;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: #1f2937;
        color: #fff;
    }

    .main {
        margin-left: 240px;
        padding: 20px;
    }
</style>

<div class="sidebar">
    <h2>RIWAAYAT</h2>

    <a href="/backend/dashboard.php">🏠 Dashboard</a>

    <a href="<?= $base ?>bridal/list.php">👗 Bridal Looks</a>

    <a href="/backend/collections/list.php">📦 Collections</a>

    <a href="/backend/index/list.php">🧩 Homepage Sections</a>

</div>