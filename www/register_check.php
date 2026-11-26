<?php

    if (!isset($_POST["username"]) ||
        !isset($_POST["email"]) || 
        !isset($_POST["password"]) ||
        !isset($_POST["confirmedPassword"]) ||
        !isset($_POST["type"]) ||
        !isset($_POST["course"]) ||
        !isset($_POST["degree"])) {
        echo "Error 1: Formulario no enviado";
        exit();
    }

    if (empty($_POST["username"])) {
        echo "Error 2: Nombre de usuario no introducido";
        exit();
    }

    if (empty($_POST["email"])) {
        echo "Error 2: Email no introducido";
        exit();
    }

    if (empty($_POST["password"])) {
        echo "Error 2: Contraseña no intorducida";
        exit();
    }

    if (empty($_POST["confirmedPassword"])) {
        echo "Error 2: Contraseña no intorducida";
        exit();
    }

    if (empty($_POST["type"])) {
        echo "Error 2: Rol no seleccionado";
        exit();
    }

    if (empty($_POST["course"])) {
        echo "Error 2: Curso no seleccionado";
        exit();
    }

    if (empty($_POST["degree"])) {
        echo "Error 2: Especializacion no seleccionada";
        exit();
    }


    $username = trim($_POST["username"]);
    if (strlen($username) <= 0 || strlen($username) > 32) {
        echo "Error 3.1: Nombre de usuario invalido";
        exit();
    }

    $email = trim($_POST["email"]);
    if (strlen($email) <= 0 || strlen($email) > 64) {
        echo "Error 3.3: Email invalido";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error 3.3: Formato de email invalido";
        exit();
    }

    $password = trim($_POST["password"]);
    if (strlen($password) <= 0 || strlen($password) > 32) {
        echo "Error 3.2: Contrasenya invalida";
        exit();
    }

    $confirmedPassword = trim($_POST["confirmedPassword"]);
    if ($confirmedPassword != $password) {
        echo "Error 3.2: Contrasenya invalida";
        exit();
    }

    $type = trim($_POST["type"]);
    if (strlen($type) <= 0) {
        echo "Error 3.4: Rol invalido";
        exit();
    }
    
    $degree = trim($_POST["degree"]);
    if (strlen($degree) <= 0 || strlen($degree) > 32) {
        echo "Error 3.6: Especialización invalida";
        exit();
    }

    $course = trim($_POST["course"]);
    if (strlen($course) <= 0) {
        echo "Error 3.5: Curso invalido";
        exit();
    }

    $username = addslashes($username);
    if ($username != addslashes($username)) {
        echo "Get out bitch";
        exit();
    }
    
    $password = addslashes($password);
    if ($password != addslashes($password)) {
        echo "Get out bitch";
        exit();
    }

    $password = md5($password);

    /*echo $_POST["username"]
        ." ".
        $_POST["email"]
        ." ".
        $_POST["password"]
        ." ".
        $_POST["type"]
        ." ".
        $_POST["course"]
        ." ".
        $_POST["degree"];*/

    $query = <<<EOD
        SELECT 
            id_user
        FROM 
            users
        WHERE
            username = '$username';
EOD;

    // echo $query;

    $conn = mysqli_connect("localhost", "enti", "enti", "entich");
    if (!$conn) {
        echo "Error 5: No se ha podido conectar con la BBDD";
        exit();
    }

    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        die("Error 6: El usuario ya existe");
    }

    $query = <<<EOD
        INSERT INTO
            users (username, password, type, email, course, degree)
        VALUES
            ('$username', '$password', '$type', '$email', '$course', '$degree');
EOD;

    // echo $query;

    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Error 7: Error al introducir usuario");
    }

    header("Location: register_ok.php");
    exit();
?>