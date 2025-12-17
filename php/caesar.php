<?php

$kalimat = $_GET["kata"];
$key = $_GET["key"];

$c = [];
for ($i = 0; $i < strlen($kalimat); $i++) {
    $kode = ord($kalimat[$i]);
    $b = ($kode + $key) % 256;
    $c[$i] = chr($b);
}

$hsl = '';
for ($i = 0; $i < strlen($kalimat); $i++) {
    $hsl .= $c[$i];
}

$fp = fopen("enkripsi.txt", "w");
fputs($fp, $hsl);
fclose($fp);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hasil Enkripsi</title>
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
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Hasil Enkripsi Caesar Cipher</h4>
            </div>
            <div class="card-body">
                <p class="card-text">
                    <strong class="font-weight-bold">Plaintext:</strong> <?php echo htmlspecialchars($kalimat); ?>
                </p>
                <p class="card-text">
                    <strong class="font-weight-bold">Key:</strong> <?php echo htmlspecialchars($key); ?>
                </p>
                <p class="card-text">
                    <strong class="font-weight-bold">Ciphertext:</strong> <span class="text-primary font-weight-bold"><?php echo htmlspecialchars($hsl); ?></span>
                </p>
                <hr>
                <a href="../index.php" class="btn btn-primary">Kembali</a>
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