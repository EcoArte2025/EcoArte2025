<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | EcoArte</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .registro{
            background:#fff;
            padding:30px;
            width:350px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        h2{
            text-align:center;
            margin-bottom:10px;
        }
        p{
            text-align:center;
            font-size:14px;
            color:#555;
        }
        input{
            width:100%;
            padding:10px;
            margin:8px 0;
            border:1px solid #ccc;
            border-radius:5px;
        }
        button{
            width:100%;
            padding:10px;
            background:#2e8b57;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        button:hover{
            background:#256f45;
        }
        .login{
            text-align:center;
            margin-top:10px;
        }
        footer{
            text-align:center;
            margin-top:15px;
            font-size:12px;
            color:#777;
        }
    </style>
</head>
<body>

<div class="registro">
    <h2>¡Regístrate!</h2>
    <p>Ingrese sus datos para continuar</p>

    <form action="#" method="post">
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <input type="tel" name="telefono" placeholder="Teléfono" required>

        <button type="submit">Registrar</button>
    </form>

    <div class="login">
        <a href="login.php">Ya tengo cuenta</a>
    </div>

    <footer>
        © 2026 EcoArte. Todos los derechos reservados.<br>
        Diseño por Orange Pear.
    </footer>
</div>

</body>
</html>
