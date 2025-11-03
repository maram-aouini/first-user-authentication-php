<?php
session_start();
$title = "Chi Siamo";
include './includes/header.php';
?>

<main class="flex-grow-1">
    <div class="container text-center">
        <h2 class="py-4">Chi Siamo</h2>
        <p>Benvenuti nel nostro sito! Siamo un piccolo team appassionato di sviluppo web che vuole offrire contenuti di qualità e soluzioni semplici per i nostri utenti.</p>

        <h3 class="py-4">Il Nostro Team</h3>
        <div class="row">
                    <div class="col-md-4">
                        <img src="https://placehold.co/150x150?text=Mario" alt="img" class="img-fluid rounded-circle mb-2">
                        <h5>Mario Rossi</h5>
                        <p>Sviluppatore Front-end</p>
                    </div>

                    <div class="col-md-4">
                        <img src="https://placehold.co/150x150?text=Luca" alt="img" class="img-fluid rounded-circle mb-2">
                        <h5>Luca Verdi</h5>
                        <p>Sviluppatore Back-end</p>
                    </div>

                
                    <div class="col-md-4">
                        <img src="https://placehold.co/150x150?text=Giorgio" alt="img" class="img-fluid rounded-circle mb-2">
                        <h5>Giorgio Vanni</h5>
                        <p>Designer</p>
                    </div>
                </div>

        <br><br>
        <h3 class="py-4">La Nostra Missione</h3>
        <p>Offrire un'esperienza utente semplice, funzionale e piacevole, con un occhio alla sicurezza e all'accessibilità.</p>

        <p>Se vuoi contattarci, visita la pagina <a href="contattaci.php">Contattaci</a>.</p>
    </div>
</main>

<?php include './includes/footer.php'; ?>