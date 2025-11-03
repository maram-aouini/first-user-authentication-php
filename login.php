<?php
require_once 'db_connection.php';
session_start();
$title = "Login";
include './includes/header.php';

// Se l'utente è già loggato, lo reindirizzo alla homepage
if (isset($_SESSION['username'])) {
    header("Location: ./index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars($_POST["username"]);
    $password = $_POST["password"]; // Non hashiamo qui, lo confrontiamo dopo con password_verify

    if (!empty($username) && !empty($password)) {
        // Cerco l'utente nel database
        $stmt = $conn->prepare("SELECT id, password FROM utenti WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        // Verifico se l'utente esiste
        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION["username"] = $username;
                $_SESSION["user_id"] = $user_id;
                $stmt->close();
                $conn->close();
                header("Location: index.php");
                exit();
            } else {
                $_SESSION["login_error"] = "Username o password errati";
            }
        } else {
            $_SESSION["login_error"] = "Utente non registrato";
        }

        $stmt->close();
        $conn->close();
        header("Location: login.php");
        exit();
    } else {
        $_SESSION["login_error"] = "Compila tutti i campi";
        header("Location: login.php");
        exit();
    }
}
?>

<!-- HTML per il form -->
<div class="container">
    <h2>Login</h2>

    <?php
    if (isset($_SESSION["login_error"])) {
        echo "<div class='alert alert-danger' role='alert'>" . $_SESSION["login_error"] . "</div>";
        unset($_SESSION["login_error"]);
    }
    ?>

    <div id="form-div" class="row g-3 align-items-center col-auto">
        <form action="login.php" method="POST">
            <label for="username" class="form-label">Username:</label>
            <input type="text" name="username" class="form-control" required><br>

            <label for="password" class="form-label">Password:</label>
            <input type="password" name="password" class="form-control" required><br>

            <div class="text-center mt-1">
                <input id="login-button" class="register btn btn-success w-100" type="submit" value="Login">
            </div>
            </form>

            <div class="text-center mt-1">
                <p>Non hai un account? <a id="link-general" href="register.php">Registrati qui</a></p>
            </div>

        </div>
</div>

<?php include './includes/footer.php'; ?>
