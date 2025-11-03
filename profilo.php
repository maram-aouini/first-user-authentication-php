<?php
session_start();
include './db_connection.php';
$title = "Il tuo profilo";
include './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Recupero dati utente compreso il ruolo
$stmt = $conn->prepare("SELECT nome, cognome, email, username, ruolo FROM utenti WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>


<main class="container mt-5">
    <h2>Il tuo profilo</h2>

    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
        <div class="alert alert-success">Profilo aggiornato con successo!</div>
    <?php endif; ?>

    <ul class="list-group">
        <li class="list-group-item"><strong>Nome:</strong> <?= htmlspecialchars($user['nome']) ?></li>
        <li class="list-group-item"><strong>Cognome:</strong> <?= htmlspecialchars($user['cognome']) ?></li>
        <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></li>
        <li class="list-group-item"><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></li>
    </ul>

    <a href="modifica_profilo.php" class="btn btn-success mt-4">Modifica Profilo</a>
</main>

<?php include './includes/footer.php'; ?>
