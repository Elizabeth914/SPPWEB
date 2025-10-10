<?php include('includes/header.php'); ?>

<section>
    <h2>Contáctanos</h2>
    <form method="post" action="#">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Correo:</label>
        <input type="email" name="correo" required>

        <label>Mensaje:</label>
        <textarea name="mensaje" required></textarea>

        <button type="submit">Enviar</button>
    </form>
</section>

<?php include('includes/footer.php'); ?>