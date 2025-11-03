<?php
require_once 'db_connection.php';
session_start();
$title = "Registrati";
include './includes/header.php';



//se l'utente e' gia' loggato, lo rimando alla homepage
if (isset($_SESSION['username'])) {
    header("Location: ./index.php");
    exit();
}
;


//controllo se il form usa il metodo POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //dati presi dal form
    $nome = htmlspecialchars($_POST['nome']);
    $cognome = htmlspecialchars($_POST['cognome']);
    $email = htmlspecialchars($_POST['email']);
    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["psw1"]);


    //controllo che i campi siano pieni
    if (!empty($username) && !empty($password)) { //&& -> voglio che entrambi icampi siano compilati per creare la sessione. Con || invece basta che solo uno dei due sia campilato, il che in questo caso non va bene

        //controllo se l'username e' gia' presente nel database
        $checkStmt = $conn->prepare("SELECT id FROM utenti WHERE username = ?");
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            // Username già esistente
            $_SESSION["registered_error"] = "Utente già registrato. Fai il login";
            $checkStmt->close();
            $conn->close();
            header("Location: register.php");
            exit();
        }

        $checkStmt->close();


        //hashing della password per la sicurezza. criptiamo la passwrod, in modo tale che non sia piu' visibile nel database
        //password_hash() utilizza l'algoritmo di hashing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        //prepare() serve per evitare attacchi SQL injection
        $stmt = $conn->prepare("INSERT INTO utenti (nome, cognome, email, username, password) VALUES (?,?,?,?,?)"); //i ? sono dei segnaposto, e' molto utile fare questo quando si trattta di dati di registrazione da inserire nei database. E' un metodo molto sicuro.

        $stmt->bind_param("sssss", $nome, $cognome, $email, $username, $hashed_password); //"ss" = indica che entrambi i parametri sono delle stringhe. sis = stringa, int, stringa. ecc.

        if ($stmt->execute()) {
            $_SESSION["registered_success"] = "Utente creato con successo, fai il Login";
            $stmt->close();
            $conn->close();
            header("Location: login.php");
            exit();
        } else {
            $_SESSION["registered_error"] = "Utente non creato";
            $stmt->close();
            $conn->close();
            header("Location: register.php");
        }
    } else {
        $_SESSION["registered_error"] = "Tutti i campi sono obbligatori";
        $conn->close();
        header("Location: register.php");
    }
}
;
?>




<div class="container">
    <h2>Registrati</h2>

    <?php
    if (isset($_SESSION['registered_success'])) {
        echo "<div class='alert alert-success' role='alert'>" . $_SESSION['registered_success'] . "</p>";
        //serve per svuotare la sessione
        unset($_SESSION["registered_success"]);
    }
    ;
    if (isset($_SESSION['registered_error'])) {
        echo "<div class='alert alert-danger' role='alert'>" . $_SESSION['registered_error'] . "</div>";
        unset($_SESSION["registered_error"]);
    }
    ;
    ?>

    <div id="form-div" class="row g-3 align-items-center col-auto">
        <form action="register.php" method="POST" onsubmit="return controlloPSW(event)">

            <div class="row">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="cognome" class="form-label">Cognome</label>
                    <input type="text" name="cognome" class="form-control" required>
                </div>
            </div>

            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>

            <label for="username" class="form-label">Username:</label>
            <input type="text" class="form-control" name="username" aria-describedby="passwordHelpInline" required><br>

            <label for="psw1" class="form-label">Password:</label>
            <input type="password" class="form-control" name="psw1" id="psw1" aria-describedby="passwordHelpInline"
                required><br>

            <label for="psw2">Conferma Password:</label>
            <input type="password" class="form-control" name="psw2" id="psw2" aria-describedby="passwordHelpInline"
                required><br><br>

            <div id="controllo"></div>
            <div id="container"></div>

            <div class="text-center mt-1">
                <input id="register-button" class="register btn btn-success w-100" type="submit" value="Registrati">
            </div>

        </form>

        <div class="text-center mt-1">
            <p>Hai gia' un account? <a id="link-general" href="login.php">Accedi qui</a></p>
        </div>
    </div>





</div>

<script src="./JS/validazione.js"></script>
<?php include './includes/footer.php' ?>