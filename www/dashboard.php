<?php
    session_start();

    if (!isset($_SESSION["id_user"])) {
        header("Location: login.php");
        exit();
    }

    require_once("template.php");

    openHTML("dashboard", "ENTIch - Dashboard");

    $content = <<<EOD

EOD;

    writeMain($content);

    closeHTML();

?>