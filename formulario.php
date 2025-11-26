<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<style>
    body {
        background: linear-gradient(135deg, #4b79a1, #283e51);
        font-family: 'Segoe UI', sans-serif;
        color: #fff;
    }

    .form-card {
        background: #ffffffdd;
        backdrop-filter: blur(5px);
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        max-width: 500px;
        margin: 50px auto;
        color: #333;
        animation: fadeIn 0.6s ease-in-out;
    }

    h2 {
        text-align: center;
        color: #fff;
        margin-top: 25px;
        text-shadow: 0 2px 5px rgba(0,0,0,0.4);
    }

    label {
        font-weight: 600;
    }

    .btn-custom {
        width: 100%;
        background: #4b79a1;
        border: none;
        transition: 0.3s;
        font-weight: bold;
    }

    .btn-custom:hover {
        background: #35516a;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<h2>Sistema de Multas de Biblioteca</h2>

<div class="form-card">

    <form action="info.php" method="POST">

        <label>Cantidad de libros prestados:</label>
        <input type="number" name="prestados" class="form-control" required>

        <label class="mt-3">Cantidad de libros entregados:</label>
        <input type="number" name="entregados" class="form-control" required>

        <label class="mt-3">Días de retraso:</label>
        <input type="number" name="dias" class="form-control" required>

        <label class="mt-3">¿Entregado el mismo día?</label>
        <select name="mismo_dia" class="form-control" required>
            <option value="si">Sí</option>
            <option value="no">No</option>
        </select>

        <button type="submit" class="btn btn-custom mt-4">Calcular multa</button>

    </form>

</div>

<?php include 'footer.php'; ?>
