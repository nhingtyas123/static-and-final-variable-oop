<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Counter Pengunjung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 500px;">
            <div class="card-header bg-primary text-white text-center">
                <h3>Statistik Pengunjung</h3>
            </div>
            <div class="card-body text-center">
                
                <?php
                
                class Pengunjung {
                    public static $jumlah = 0;

                    public function __construct() {
                        self::$jumlah++;
                    }

                    public static function reset() {
                        self::$jumlah = 0;
                    }
                }

                
                $p1 = new Pengunjung(); 
                $p2 = new Pengunjung(); 
                $p3 = new Pengunjung();
                $p4 = new Pengunjung(); 
                $p5 = new Pengunjung();

                // Tampilan Sebelum Reset
                echo "<h5 class='text-muted'>Sebelum Reset</h5>";
                echo "<h1 class='display-4 text-primary'>" . Pengunjung::$jumlah . "</h1>";
                
                echo "<hr>";

                // Proses Reset
                Pengunjung::reset();

                // Tampilan Sesudah Reset
                echo "<h5 class='text-muted'>Sesudah Reset</h5>";
                echo "<h1 class='display-4 text-danger'>" . Pengunjung::$jumlah . "</h1>";
                ?>

            </div>
            <div class="card-footer text-center small text-secondary">
                Praktikum 1: Static Variable & Method
            </div>
        </div>
    </div>
</body>
</html>