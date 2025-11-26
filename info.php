<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<?php

$prestados   = $_POST['prestados'];
$entregados  = $_POST['entregados'];
$dias        = $_POST['dias'];
$mismo_dia   = $_POST['mismo_dia'];

$libros_atraso = $prestados - $entregados;  // Libros que aún no entregó

if ($libros_atraso < 0) {
    $libros_atraso = 0; // Evitar valores negativos si entrega más de lo prestado
}

$multa_base = 5;          
$recargo_dia = 2;         
$descuento = 0.20;        

$total_base = $entregados * $multa_base;
$total_recargo = ($dias * $recargo_dia) * $entregados;

$total = $total_base + $total_recargo;

if ($mismo_dia == "si") {
    $total -= ($total * $descuento);
}

// MENSAJE SOBRE ENTREGA DE LIBROS
if ($prestados == $entregados) {
    $mensajeLibros = "✔ El estudiante entregó TODOS los libros prestados.";
} else {
    $faltan = $prestados - $entregados;
    $mensajeLibros = "FALTAN por entregar: $faltan libro(s).";
}

?>

<div class="container">

    <h2>Resultado de la Multa</h2>

    <p><strong>Libros prestados:</strong> <?= $prestados ?></p>
    <p><strong>Libros entregados:</strong> <?= $entregados ?></p>
    <p><strong>Estado de entrega:</strong> <?= $mensajeLibros ?></p>

    <p><strong>Días de retraso:</strong> <?= $dias ?></p>
    <p><strong>Entregado el mismo día:</strong> <?= $mismo_dia ?></p>

    <p><strong>Total a pagar:</strong> $<?= number_format($total, 2) ?></p>

    <a href="formulario.php" class="btn btn-secondary mt-3">Calcular otra multa</a>

</div>

<?php include 'footer.php'; ?>
