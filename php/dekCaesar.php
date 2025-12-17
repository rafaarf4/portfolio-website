<?php
// Letakkan kode PHP di paling atas file
$key = $_GET["key"];
$nmfile = "enkripsi.txt";
$isi = ""; // Inisialisasi variabel untuk menghindari error
if (file_exists($nmfile)) {
    $fp = fopen($nmfile, "r");
    $isi = fread($fp, filesize($nmfile));
    fclose($fp);
}

$hasilDekripsi = '';
if (!empty($isi)) {
    for ($i = 0; $i < strlen($isi); $i++) {
        $kode = ord($isi[$i]);
        $b = ($kode - $key) % 256;
        $hasilDekripsi .= chr($b);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hasil Dekripsi</title>
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/custom.css" rel="stylesheet">
</head>

<body>
   <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top py-3" id="mainNav">
        <div class="container"> <a class="navbar-brand js-scroll-trigger" href="index.html">Raf's</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"> <a class="nav-link js-scroll-trigger" href="index.html">Home</a> </li>
                    <li class="nav-item"> <a class="nav-link js-scroll-trigger" href="project.html">Project</a> </li>
                    <li class="nav-item"> <a class="nav-link js-scroll-trigger" href="contact.html">Contact</a> </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="phpDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
                            PHP
                        </a>
                        <div class="dropdown-menu" aria-labelledby="phpDropdown" style="left: -50px;">
                            <a class="dropdown-item" href="index.php">Form Enkripsi</a>
                            <a class="dropdown-item" href="deskripsi.php">Form Dekripsi</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5 pt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Hasil Dekripsi Caesar Cipher</h4>
            </div>
            <div class="card-body">
                <p class="card-text">
                    <strong class="font-weight-bold">Ciphertext:</strong> <?php echo htmlspecialchars($isi); ?>
                </p>
                <p class="card-text">
                    <strong class="font-weight-bold">Key:</strong> <?php echo htmlspecialchars($key); ?>
                </p>
                <p class="card-text">
                    <strong class="font-weight-bold">Plaintext:</strong> <span class="text-success font-weight-bold"><?php echo htmlspecialchars($hasilDekripsi); ?></span>
                </p>
                <hr>
                <a href="../deskripsi.php" class="btn btn-primary">Kembali</a>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
    <script src="../js/custom.js"></script>
</body>
</html>