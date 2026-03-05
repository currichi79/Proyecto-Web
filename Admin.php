<?php include 'Header.php' ?>
    <div class="col-sm-12 f">
        <div class="cont">
            <div class="princ">
                <h1>Bienvenido <?php echo $_SESSION["nombre"]?></h1>
            </div>
            <div class="nov">
                <div><h2>Novedades del juego:</h2></div>
                <div class="texto">Lorem ipsum dolor sit amet consectetur adipisicing elit. Non sint adipisci, itaque vero rerum unde sit assumenda doloremque maxime similique eligendi neque enim ipsum dignissimos, excepturi perferendis quod aperiam alias.</div>
                <div class="imgs">
                <img src="Images/K35_charSelect_portrait.webp" alt="The Unknown" class="col-sm-12 col-md-3">
                <img src="Images/descarga-removebg-preview.png" alt="Sable Ward" class="m col-sm-12 col-md-3">
                </div>
            </div>
            <div class="bal">
                <div><h2>Cambios de balance:</h2></div>
                <div class="texto">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusantium qui aperiam incidunt laborum ipsum doloribus vitae reiciendis odit debitis nobis, iusto iure reprehenderit perspiciatis vero quibusdam sequi temporibus quos adipisci.</div>
                <div class="btn" id="inv"><a href="Editar.php"><button type="button" class="edt usr" id="edt">Editar</button></a><a href="Eliminar.php"><button type="button" class="rmv" id="rmv">Eliminar</button></a></div>
            </div>
        </div>
    </div>
<?php include ('Footer.php'); ?>
<script>
        let rol =<?php echo $_SESSION['rol'] ?>;
        let boton1 = document.getElementById("edt");
        let boton2 = document.getElementById("rmv");
        if (rol == 0){
            boton1.style.display = "none";
            boton2.style.display = "none";
        }
</script>