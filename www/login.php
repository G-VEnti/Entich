<?php

    require_once("template.php");

    openHTML("login", "ENTIch - Login/Registro");
    
        $data = <<<EOD
        <form method="POST" action="login_check.php">
            <h2>Login</h2>
            <p>
                <label for="login-username">Usuario</label>
                <input type="text" name="username" id="login-username"/>
            </p>
            <p>
                <label for="login-password">Contraseña</label>
                <input type="password" name="password" id="login-password"/>
            </p>
            <p>
                <input type="submit" value="Identifícate"/>
            </p>
        </form>

        <form method="POST" action="register_check.php">
            <h2>Registro</h2>
            <p>
                <label for="register-username">Nombre de usuario</label>
                <input type="text" name="username" id="register-username"/>
            </p>
            <p>
                <label for="register-email">Email</label>
                <input type="email" name="email" id="register-email"/>
            </p>
            <p>
                <label for="register-password">Contraseña</label>
                <input type="password" name="password" id="register-password"/>
            </p>
            <p>
                <label for="confirmation-password">Confirme contraseña</label>
                <input type="password" name="confirmedPassword" id="confirmation-password"/>
            </p>
            <p>
                <label for="register-type">Elije tu rol</label>
                <select name="type" id="register-type">
                    <option value="ADMIN">Administrador</option>
                    <option value="STUDENT">Estudiante</option>
                    <option value="TEACHER">Profesor</option>
                    <option value="ALUMNI">Alumni</option>
                </select>
            </p>
            <p>
                <label for="register-degree">Que estas cursando ?</label>
                <input type="text" name="degree" id="register-degree"/>
            </p>
            <p>
                <label for="register-course">Elije tu curso</label>
                <select name="course" id="register-course">
                    <option value="1">1º</option>
                    <option value="2">2º</option>
                    <option value="3">3º</option>
                    <option value="4">4º</option>
                    <option value="5">5º</option>
                </select>
            </p>
            <p>
                <input type="submit" value="Regístrate"/>
            </p>
        </form>
EOD;

    writeMain($data);

    closeHTML();


?>
