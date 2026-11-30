<?php 
    include_once __DIR__ . '/header-dashboard.php';
    /** @var Object $usuario */ ;
?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php' ?>
    <a href="/perfil" class="enlace">Volver al perfil</a>
    
    <form class="formulario" method="POST" action="/cambiar-password">
        <div class="campo">
            <label for="nombre">Password actual</label>
            <input type="password" name="password_actual" placeholder="Tu password actual"/>
        </div>

        <div class="campo">
            <label for="nombre">Password nueva</label>
            <input type="password" name="password_nueva" placeholder="Tu nueva password"/>
        </div>

        <input type="submit" value="Guardar cambios">
    </form>
</div>
<?php include_once __DIR__ . '/footer-dashboard.php' ?>
    