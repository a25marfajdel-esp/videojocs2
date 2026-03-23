<?php include_once "header.php"; ?>
<div class="row">
    <div class="mb-3">
    <div class="d-flex justify-content-center gap-3">
        <a href="index.php" class="btn btn-outline-success">
            Retornar Index
        </a>
</div>
        <h1>Registrar videojuego</h1>
        <form action="registrar.php" method="POST">
            <div class="form-group">
                <label for="nombre" class="form-label">Nombre</label>
                <input placeholder="Nombre" class="form-control" type="text" name="nombre" id="nombre" required>
            </div>
            <div class="form-group">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea placeholder="Descripción" class="form-control" name="descripcion" id="descripcion" cols="30" rows="10" required></textarea>
            </div>
            <div class="form-group"><button class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
<?php include_once "pie.php"; ?>