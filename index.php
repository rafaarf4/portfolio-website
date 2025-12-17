<!DOCTYPE html>
<html lang="en">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="author" content="sharebootstrap.com" />
        <meta name="description" content="free bootstrap template by sharebootstrap.com">
        <link rel="canonical" href="https://sharebootstrap.com" />
        <title>Rafa Ayu Radhyafitri</title>
        <!-- Bootstrap core CSS -->
        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
        <!-- Fontaweome icons replacment -->
        <link rel="stylesheet" href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome-font-awesome.min.css">
        <!-- Theme styles for this template -->
        <link href="css/style.css" rel="stylesheet">
        <!-- Your Custom styles for this template -->
        <link href="css/custom.css" rel="stylesheet"> </head>

    <body>
        <div id="preloader">
            <div id="loader"></div>
        </div>
        <!-- Navigation -->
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
        <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Enkripsi Caesar Cipher</h4>
            </div>
            <div class="card-body">
            <form action="php/caesar.php" method="get">
                <div class="form-group">
                <label for="kata" class="form-label">Plainteks</label>
                <input type="text" class="form-control" id="kata" name="kata" placeholder="Masukkan teks...">
                </div>
                <div class="form-group">
                <label for="key" class="form-label">Key</label>
                <input type="number" class="form-control" id="key" name="key" maxlength="2" placeholder="Masukkan key">
                </div>
                <button type="submit" class="btn btn-success">Kirim</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
            </form>
            </div>
        </div>
        </div>
      
        </footer>
        <!-- /main content -->
        <!-- Bootstrap core JavaScript -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- Plugin JavaScript -->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>
        <!-- Custom JavaScript for this theme -->
        <script src="js/custom.js"></script>
    </body>

</html>