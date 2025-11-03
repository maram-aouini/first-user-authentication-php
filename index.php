
<?php
$title = "Homepage";
session_start();
include "./includes/header.php";
?>

<main class="flex-grow-1">
    <div class="container">
        <h1 class="homepage-title">Homepage</h1>
        
         <?php
        $ora = date("H");
        if (isset($_SESSION['username'])) {
            if ($ora <= 12) {
            echo "<h3 class='welcome-message'>Buongiorno! <strong>" . htmlspecialchars($_SESSION['username']) . "</strong></h3>";
        } elseif ($ora > 12 && $ora <= 18) {
            echo "<h3 class='welcome-message'>Buon pomeriggio! <strong>" . htmlspecialchars($_SESSION['username']) . "</strong></h3>";
        } else {
            echo "<h3 class='welcome-message'>Buona sera! <strong>" . htmlspecialchars($_SESSION['username']) . "</strong></h3>";
        }
        } else {
            echo "<p class='welcome-message'>Benvenuto visitatore!</p>";
        };
        ?>

        <p class="welcome-p">Questo sito ti permette di registrarti, accedere, e contattarci per qualsiasi informazione. <br> È un esempio pratico di utilizzo di PHP, JavaScript e sessioni!</p>
    </div>

     <div id="site-info" class="container">
        <h3>Come è stato realizzato il sito?</h3>
        <ul class="list-group">
            <li class="list-group-item">✅ HTML, CSS, PHP, JavaScript</li>
            <li class="list-group-item">✅ Sessioni PHP per il login</li>
            <li class="list-group-item">✅ Validazione client-side con JS</li>
            <li class="list-group-item">✅ Salvataggio dati su DB</li>
        </ul>
        <br><br>
    </div>


    <div id="carouselExampleCaptions" class="carousel slide my-carousel">
            <h2 class="news">Ultime novita'</h2>
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="./news/login_news.php">
                    <img src="https://placehold.co/300x150?text=Prima Immagine" class="d-block w-100" alt="Sistema di login attivo">
                </a>
            <div class="carousel-caption d-none d-md-block">
                <h5>✔ Sistema di login attivo</h5>
            </div>
            </div>
            <div class="carousel-item">
                <a href="./news/form_news.php">
                    <img src="https://placehold.co/300x150?text=Seconda Immagine" class="d-block w-100" alt="Validazione form lato client completata">
                </a>
            <div class="carousel-caption d-none d-md-block">
                <h5>✔ Validazione form lato client completata</h5>
            </div>
            </div>
            <div class="carousel-item">
                <a href="./news/bootstrap_news.php">
                    <img src="https://placehold.co/300x150?text=Terza Immagine" class="d-block w-100" alt="Layout responsive con Bootstrap">
                </a>
            <div class="carousel-caption d-none d-md-block">
                <h5>✔ Layout responsive con Bootstrap</h5>
            </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <?php include "./homepage_sections/news.php"; ?>
</main>

<?php include __DIR__ . "../includes/footer.php"; ?>