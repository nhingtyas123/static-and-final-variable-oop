<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>@media print { .no-print { display: none; } }</style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow border-0">
            <div class="card-body">
                <h2 class="text-center mb-4">Daftar Inventaris Produk</h2>
                
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        class Produk {
                            public static $jumlahProduk = 0;
                            public $nama; public $harga;

                            public function __construct($nama, $harga) {
                                $this->nama = $nama;
                                $this->harga = $harga;
                                self::$jumlahProduk++;
                            }
                        }

                        class Transaksi {
                            final public function prosesTransaksi() {
                                echo "<div class='alert alert-success mt-3'>✅ Transaksi Berhasil Diproses!</div>";
                            }
                        }

                        $p1 = new Produk("Buku Pemrograman", 75000);
                        $p2 = new Produk("Mouse Wireless", 120000);
                        $p3 = new Produk("Keyboard Mekanik", 450000);

                        $daftar = [$p1, $p2, $p3];
                        foreach ($daftar as $p) {
                            echo "<tr><td>{$p->nama}</td><td>Rp " . number_format($p->harga, 0, ',', '.') . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h4>Total Produk: <span class="badge bg-primary"><?php echo Produk::$jumlahProduk; ?></span></h4>
                    <div class="no-print">
                        <button onclick="window.print()" class="btn btn-secondary">Cetak Laporan</button>
                    </div>
                </div>

                <?php 
                $t = new Transaksi();
                $t->prosesTransaksi();
                ?>
            </div>
        </div>
    </div>
</body>
</html>