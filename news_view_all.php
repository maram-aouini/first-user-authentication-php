<?php
$title = "Tutte le novità";
session_start();
include "./includes/header.php";
?>



<main class="flex-grow-1">
    <h1 class="homepage-title">Tutte le notizie</h1>
<div id="news-holder" class="container mt-20">

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=9" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Card title</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=8" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Funzione di modifica profilo ora attiva</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=7" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Aggiunta sezione profilo personale</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=6" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Dati di accesso e messaggi salvati in database</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=5" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Aggiunta connessione a database</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=4" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Messaggio di benvenuto personalizzato</h5>
            <a id="news-button" href="#" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=3" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Layout responsive con Bootstrap</h5>
            <a id="news-button" href="./news/bootstrap_news.php" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=2" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Validazione form lato client completata</h5>
            <a id="news-button" href="./news/form_news.php" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    <div class="card" style="width: 18rem;">
        <img src="https://placehold.co/300x150?text=1" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title">Sistema di login attivo</h5>
            <a id="news-button" href="./news/login_news.php" class="btn btn-success">Leggi la news</a>
        </div>
    </div>

    
</div>
</main>



<?php include "./includes/footer.php"; ?>