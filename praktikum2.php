<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Matematika Static</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Kalkulator Matematika</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" class="mb-4">
                            <div class="row mb-3">
                                <div class="col"><label>Angka A</label><input type="number" name="a" class="form-control" required></div>
                                <div class="col"><label>Angka B</label><input type="number" name="b" class="form-control" required></div>
                            </div>
                            <div class="mb-3">
                                <label>Sisi (untuk Luas Persegi)</label>
                                <input type="number" name="sisi" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Hitung Sekarang</button>
                        </form>

                        <?php
                        class Matematika {
                            public static function kali($a, $b) { return $a * $b; }
                            public static function bagi($a, $b) { return $b != 0 ? $a / $b : "Tak terhingga"; }
                            public static function tambah($a, $b) { return $a + $b; }
                            public static function kurang($a, $b) { return $a - $b; }
                            public static function luasPersegi($sisi) { return $sisi * $sisi; }
                        }

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $a = $_POST['a']; $b = $_POST['b']; $sisi = $_POST['sisi'];
                            echo "<div class='alert alert-info'>";
                            echo "<strong>Hasil Operasi:</strong><br>";
                            echo "Kali: " . Matematika::kali($a, $b) . " | Bagi: " . Matematika::bagi($a, $b) . "<br>";
                            echo "Tambah: " . Matematika::tambah($a, $b) . " | Kurang: " . Matematika::kurang($a, $b) . "<br>";
                            echo "Luas Persegi: " . Matematika::luasPersegi($sisi);
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>