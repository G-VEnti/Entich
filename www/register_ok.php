<?php

    require_once("template.php");

    openHTML("login", "ENTIch - Login/Registro");
    
        $content = <<<EOD
        <h2>Registro completado!</h2>
        <p>
            Ahora <a href="login.php">Loguéate</a>
        </p>
EOD;

    writeMain($content);

    closeHTML();


?>