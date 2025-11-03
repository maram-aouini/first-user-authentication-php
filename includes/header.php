<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : "Progetto" ?></title>

    <link rel="stylesheet" href="CSS/style.css">

    <!-- Bootstrap CDN / css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

</head>

<body>

    <nav class="navbar fixed-top navbar-expand-lg">
        <div id="navbar-links">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><!-- <button class="btn btn-light"> --><a class="nav-link"
                        href="./index.php">HOME</a><!-- </button> --></li>
                <li class="nav-item"><!-- <button class="btn btn-light"> --><a class="nav-link"
                        href="./chi_siamo.php">CHI SIAMO</a><!-- </button> --></li>
                <li class="nav-item"><!-- <button class="btn btn-light"> --><a class="nav-link"
                        href="./contattaci.php">CONTATTACI</a><!-- </button> --></li>
            </ul>

        </div class="container-fluid">



        <div class="navbar-auth">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item dropdown">
                        <a id="navbar-button" class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            👤(<?php echo $_SESSION['username']; ?>)

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end-fixed">
                            <li><a class="dropdown-item" href="profilo.php">Gestisci il tuo profilo</a></li>
                            <li><a class="dropdown-item" href="messaggi.php">I tuoi messaggi</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>

                    <li class="nav-item"><button type="button" class="btn btn-secondary"><a id="navbar-button"
                                class="nav-link-1 active" href="./login.php">Login</a></button></li>
                    <li class="nav-item"><button type="button" class="btn btn-dark"><a id="navbar-button"
                                class="nav-link-2 active" href="./register.php">Register</a></button></li>
                <?php endif; ?>
            </ul>

        </div>
    </nav>