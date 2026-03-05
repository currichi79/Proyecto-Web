<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dead By Daylight</title>
    <link rel="stylesheet" href="CSS/EditarUsuarios.css">
    <link rel="shortcut icon" href="Images/kisspng-dead-by-daylight-playstation-4-video-game-leatherf-axe-logo-5ad2bbcb0864a3.0247575915237600750344.jpg" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <?php include("Usuarios.php");?>
    <div class="container-fluid mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                    <div>
                        <h1>Dead by Daylight</h1>
                    </div>
            <div class="f">
                <div class="c">
                    <div class="cb">
                        
                            <div class="form-group user">
                                <label for="username">Usuario</label>
                                <?php if(!empty($datos)) : ?>
                                <table class="table table-striped mt-3">
                                    <tbody>
                                        <?php foreach($datos as $dato) : ?>
                                            <tr>
                                                <td><?php echo $dato["nombre"];?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php endif; ?>
                            </div>
                        <form action="User.php" method="post">
                            <div class="form-group user">
                                <label for="username">Nombre</label>
                                <input type="text" name="usernamea" id="username" class="form-control">
                            </div>
                            <div class="form-group user">
                                <label for="username">Nuevo nombre</label>
                                <input type="text" name="usernamee" id="username" class="form-control">
                            </div>
                            <div class="form-group passw">
                                <label for="password" class="pwl">Nueva contraseña</label>
                                <input type="password" name="passworde" id="password" class="form-control psw">
                            </div>
                            <button type="submit" class="btn btn-danger lgn">Editar</button>
                            <a href="Admin.php"><button type="button" class="btn btn-danger lgn">Volver</button></a>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</body>
</html>