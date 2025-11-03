<?php
session_start();
$title = "Dati Inviati";
include './includes/header.php';
include './db_connection.php'; // Connessione al database

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "<p style='color:red;'>Accesso non autorizzato a questa pagina.</p>";
    include './includes/footer.php';
    exit();
}

// Recupera dati dal form
$nome = $_POST['nome'];
$cognome = $_POST['cognome'];
$email = $_POST['email'];
$messaggio = $_POST['messaggio'];

// Verifica che l'utente sia loggato
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color:red;'>Devi essere loggato per inviare un messaggio.</p>";
    include './includes/footer.php';
    exit();
}

$user_id = $_SESSION['user_id'];

// Prepara la query per inserire il messaggio
$stmt = $conn->prepare("INSERT INTO messaggi (user_id, nome, cognome, email, messaggio) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss", $user_id, $nome, $cognome, $email, $messaggio);

if ($stmt->execute()) {
    echo "<div id='ty-card-success' class='container'>
        <h2>Grazie per averci contattato!</h2>
        <p><strong>Nome:</strong> " . htmlspecialchars($nome) . "</p>
        <p><strong>Cognome:</strong> " . htmlspecialchars($cognome) . "</p>
        <p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
        <p><strong>Messaggio:</strong><br>" . nl2br(htmlspecialchars($messaggio)) . "</p>
        <p><a href='index.php'>Torna alla Home</a></p>
    </div>";
} else {
    echo "<p style='color:red;'>Errore durante l'invio del messaggio. Riprova più tardi.</p>";
}

$stmt->close();
$conn->close();

include './includes/footer.php';
