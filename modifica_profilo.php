<?php
session_start();
include './db_connection.php';
$title = "Modifica profilo";
include './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE utenti SET nome = ?, cognome = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nome, $cognome, $email, $user_id);
    $stmt->execute();
    $stmt->close();

    // Reindirizza alla pagina profilo con messaggio di successo
    header("Location: profilo.php?updated=1");
    exit();
}

// Recupero dati per precompilare il form
$stmt = $conn->prepare("SELECT nome, cognome, email FROM utenti WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<main class="container mt-5">
    <h2>Modifica il tuo profilo</h2>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($user['nome']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Cognome</label>
            <input type="text" name="cognome" class="form-control" value="<?= htmlspecialchars($user['cognome']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <a href="profilo.php" class="btn btn-secondary">Annulla</a>
        <button type="submit" class="btn btn-success">Aggiorna Profilo</button>
    </form>
</main>

<?php include './includes/footer.php'; ?>
