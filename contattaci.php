<?php
session_start();
$title = "Contattaci";
include './db_connection.php';
include "./includes/header.php";

$nome_utente = "";
$cognome_utente = "";
$email_utente = "";

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT nome, cognome, email FROM utenti WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($nome_utente, $cognome_utente, $email_utente);
    $stmt->fetch();
    $stmt->close();
}
?>


<main class="flex-grow-1">
    <div id="contact-form" class="mb-3">
        <h3>Hai un messaggio per noi? Scrivilo qui!</h3>
        <form action="success.php" method="POST">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" required placeholder="Mario" value="<?php echo htmlspecialchars($nome_utente); ?>">
            </div>
            <div class="mb-3">
                <label for="cognome" class="form-label">Cognome</label>
                <input type="text" name="cognome" class="form-control" required placeholder="Rossi" value="<?php echo htmlspecialchars($cognome_utente); ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" value="<?php echo htmlspecialchars($email_utente); ?>" required>
            </div>
            <div class="mb-3">
                <label for="messaggio" class="form-label">Messaggio</label>
                <textarea name="messaggio" class="form-control" required placeholder="Scrivi qui il tuo messaggio"></textarea>
            </div>
                <div class="mb-3">
                <input class="btn btn-success" type="submit" value="Invia">
            </div>
        </form>
    </div>
</main>



<?php include "./includes/footer.php" ?>