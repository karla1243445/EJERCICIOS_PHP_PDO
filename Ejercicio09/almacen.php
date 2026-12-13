<?php
require __DIR__ . '/../conexion.php';
require __DIR__ . '/Producto.php';

$sql='select id, nombre, precio, stock
from productos
where categoria="Almacenamiento"
order by id';


$stmt=$pdo->query($sql);

/*
$fila=$stmt->fetchObject(Producto::class);
while($fila !== false){
if($fila->estaAgotado()){
    echo "<br>";
        echo "agotado";
        echo "<br>";
    }else{
        echo "{$fila->valorStock()}";
    }
    $fila=$stmt->fetchObject(Producto::class);
}*/

$filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
$productos = [];
foreach ($filas as $fila) {
    $p = new Producto();
    $p->id = (int) $fila['id'];
    $p->nombre = $fila['nombre'];
    $p->precio = $fila['precio'];
    $p->stock = (int) $fila['stock'];
    $productos[] = $p;
}
foreach ($productos as $producto) {
    if ($producto->estaAgotado()) {
        echo "<br>agotado<br>";
    } else {
        echo $producto->valorStock();
    }
}
/* <?php
require __DIR__ . '/../conexion.php';
require __DIR__ . '/Producto.php';

$sql = 'SELECT id, nombre, precio, stock
        FROM productos
        WHERE categoria = "Almacenamiento"
        ORDER BY id';

$stmt = $pdo->query($sql);

$productos = $stmt->fetchAll(PDO::FETCH_CLASS, Producto::class);

foreach ($productos as $producto) {
    if ($producto->estaAgotado()) {
        echo "<br>agotado<br>";
    } else {
        echo $producto->valorStock();
    }
}*/

?>