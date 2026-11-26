<?php

    if (!isset($_POST["username"]) || !isset($_POST["password"])) {
        echo "Error 1: Formulario no enviado";
        exit();
    }

    if (empty($_POST["username"])) {
        echo "Error 2: Nombre de usuario no introducido";
        exit();
    }

    if (empty($_POST["password"])) {
        echo "Error 2: Contraseña no intorducida";
        exit();
    }

    $username = trim($_POST["username"]);
    if (strlen($username) <= 0) {
        echo "Error 3.1: Nombre de usuario invalido";
    }

    $password = trim($_POST["password"]);
    if (strlen($password) <= 0) {
        echo "Error 3.2: Contrasenya invalida";
    }

    // echo $_POST["username"]." ".$_POST["password"];

    $query = <<<EOD
        SELECT 
            id_user
        FROM
            users
        WHERE
            username = '$username'
            AND password = '$password';
EOD;

    $conn = mysqli_connect("localhost", "enti", "enti", "entich");
    if (!$conn) {
        echo "Error 4: No se ha podido conectar con la BBDD";
        exit();
    }

    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) != 1) {
        die("Error 5: Usuario o contraseña incorrectos");
    }

    
    session_start();

    $user = mysqli_fetch_assoc($result);

    // echo $user["id_user"];

    $_SESSION["id_user"] = $user["id_user"];

    header("Location: index.php");
    exit();

?>