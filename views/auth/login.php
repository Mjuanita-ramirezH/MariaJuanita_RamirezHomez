<section class="tarjeta login">
    <h1>Ingreso Bienestar</h1>
    <p class="texto-suave">Solo para el coordinador de Bienestar al Aprendiz.</p>

    <form method="post" action="index.php?c=auth&a=ingresar">
        <div class="campo">
            <label for="documento">Número de documento</label>
            <input type="text" id="documento" name="documento" inputmode="numeric" placeholder="Tu cédula" required>
        </div>
        <div class="campo">
            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" required>
        </div>
        <button type="submit" class="boton">Ingresar</button>
    </form>
    <p><a href="index.php">← Volver a beneficios</a></p>
</section>
