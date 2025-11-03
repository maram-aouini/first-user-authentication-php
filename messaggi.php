<?php
session_start();
include './db_connection.php';
$title = "Il tuoi messaggi";
include './includes/header.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT nome, cognome, email, messaggio, data_invio FROM messaggi WHERE user_id = ? ORDER BY data_invio DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<main class="flex-grow-1">

    <div class="container mt-5">
        <h2>I tuoi messaggi</h2>
        <?php if ($result->num_rows > 0): ?>
            <ul class="list-group">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <li class="list-group-item">
                        <strong>Inviato il:</strong> <?php echo $row['data_invio']; ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?><br>
                        <strong>Messaggio:</strong> <?php echo nl2br(htmlspecialchars($row['messaggio'])); ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>Non hai ancora inviato alcun messaggio.</p>
        <?php endif; ?>
    </div>





</main>


<?php include './includes/footer.php'; ?>