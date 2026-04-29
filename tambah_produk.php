<?php
require 'config.php';

if(isset($_POST['simpan'])){

$name = $_POST['name'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$image);

$stmt = $pdo->prepare("INSERT INTO products(name,price,image) VALUES(?,?,?)");
$stmt->execute([$name,$price,$image]);

header("Location:index.php");

}
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Nama Menu">

<input type="number" name="price" placeholder="Harga">

<input type="file" name="image">

<button name="simpan">Simpan</button>

</form>