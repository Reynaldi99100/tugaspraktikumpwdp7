<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Daftar Mahasiswa & Studi Kasus</h1>
        <div class="header-line"></div>

        <?php
        require_once 'Mahasiswa.php';

        $database = new Database();
        $db = $database->getConnection();

        $mahasiswa = new Mahasiswa($db);
        $stmt = $mahasiswa->readAll();
        $num = $stmt->rowCount();

        if ($num > 0) {
            echo "<div class='mahasiswa-list'>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                echo "
                <div class='mahasiswa-card'>
                    <div class='card-header'>#{$id}</div>
                    <div class='card-body'>
                        <strong>Nama:</strong> {$nama}<br>
                        <strong>Studi Kasus:</strong> {$studi_kasus}
                    </div>
                </div>
                ";
            }
            echo "</div>";
        } else {
            echo "<p class='no-data'>Belum ada data mahasiswa.</p>";
        }
        ?>
    </div>
</body>
</html>