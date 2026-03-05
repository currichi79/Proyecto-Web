<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dead By Daylight</title>
    <link rel="stylesheet" href="CSS/login.css">
    <link rel="shortcut icon" href="Images/kisspng-dead-by-daylight-playstation-4-video-game-leatherf-axe-logo-5ad2bbcb0864a3.0247575915237600750344.jpg" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src='https://www.google.com/recaptcha/api.js?hl=es'></script>
<script src="JS/Intentos.js"></script>
</head>
<body>
    <div class="container-fluid mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                    <div>
                        <h1>Dead by Daylight</h1>
                    </div>
            <div class="f">
                <div class="c">
                    <div class="cb">
                        <form action="Login.php" method="post">
                            <div class="form-group user">
                                <label for="username">Usuario</label>
                                <input type="text" name="username" id="username" class="form-control" required>
                            </div>
                            <div class="form-group passw">
                                <label for="password" class="pwl">Contraseña</label>
                                <input type="password" name="password" id="password" class="form-control psw" required>
                            </div>
                            <p id="mensaje" class="message"></p>
                            <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI" required></div>
                            <div class="form-group lnk">
                                ¿No tienes cuenta? Crea una <a href="crearCuenta.php">aqui</a>
                            </div>
                            <button type="submit" id="inicio" class="btn btn-danger lgn" onclick="intentos()">Login</button>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</body>
</html>
