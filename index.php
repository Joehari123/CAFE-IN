<?php
require 'config.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

/* =====================
   TAMBAH MENU
===================== */

if(isset($_POST['tambah_menu'])){

$name  = $_POST['name'];
$price = $_POST['price'];

$image = $_FILES['image']['name'];
$tmp   = $_FILES['image']['tmp_name'];

if($image!=""){

move_uploaded_file($tmp,"uploads/".$image);

}else{

$image = "default.jpg";

}

$stmt = $pdo->prepare("INSERT INTO products(name,price,image) VALUES(?,?,?)");
$stmt->execute([$name,$price,$image]);

header("Location:index.php");
exit;

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title> CAFE IN</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f6fa;
font-family:Segoe UI;
}

.header{
background:white;
padding:15px 25px;
border-bottom:1px solid #ddd;
}

.product-card{
cursor:pointer;
border:none;
border-radius:10px;
transition:0.2s;
}

.product-card:hover{
transform:scale(1.03);
box-shadow:0 6px 15px rgba(0,0,0,0.15);
}

.product-img{
height:150px;
object-fit:cover;
border-radius:10px 10px 0 0;
}

.cart-box{
background:white;
border-left:1px solid #ddd;
height:100vh;
overflow-y:auto;
}

.cart-item{
border-bottom:1px solid #eee;
padding:10px 0;
}

.total-box{
background:#fafafa;
padding:15px;
border-radius:8px;
}

</style>
</head>

<body>

<div class="header d-flex justify-content-between align-items-center">

<h4>CAFE IN</h4>

<input type="text" id="search" class="form-control w-25" placeholder="Cari menu...">

</div>


<div class="container-fluid">

<div class="row">

<!-- MENU PRODUK -->

<div class="col-md-8 p-4">

<!-- FORM TAMBAH MENU -->

<div class="card mb-4">

<div class="card-body">

<h5>Tambah Menu</h5>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-4">

<input type="text" name="name" class="form-control" placeholder="Nama Menu" required>

</div>

<div class="col-md-3">

<input type="number" name="price" class="form-control" placeholder="Harga" required>

</div>

<div class="col-md-3">

<input type="file" name="image" class="form-control">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100" name="tambah_menu">
Tambah
</button>

</div>

</div>

</form>

</div>

</div>

<div class="row" id="product-list">

<?php

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

$image = !empty($row['image']) ? $row['image'] : 'default.jpg';

?>

<div class="col-md-4 mb-4 product-item">

<div class="card product-card"
onclick="addToCart(<?= $row['id'] ?>,'<?= $row['name'] ?>',<?= $row['price'] ?>)">

<img src="uploads/<?= $image ?>" class="product-img w-100">

<div class="card-body text-center">

<h5><?= $row['name'] ?></h5>

<p class="text-primary fw-bold">
Rp <?= number_format($row['price'],0,',','.') ?>
</p>

</div>

</div>

</div>

<?php } ?>

</div>
</div>


<!-- KERANJANG -->

<div class="col-md-4 cart-box p-4">

<h5 class="mb-3">Keranjang</h5>

<div id="cart-items"></div>

<div class="total-box mt-3">

<h6>Total</h6>

<h4 class="text-success" id="grand-total">Rp 0</h4>

<div class="d-grid gap-2 mt-3">

<button class="btn btn-success" onclick="checkout()">Bayar</button>

<button class="btn btn-outline-danger" onclick="clearCart()">Batal</button>

</div>

</div>

</div>

</div>

</div>


<script>

let cart = <?php echo json_encode($_SESSION['cart'] ?? []); ?>;

function rupiah(number){
return "Rp " + number.toLocaleString('id-ID');
}

function renderCart(){

let container=document.getElementById("cart-items");

let total=0;

container.innerHTML="";

cart.forEach((item,index)=>{

let subtotal=item.price*item.qty;

total+=subtotal;

container.innerHTML+=`

<div class="cart-item">

<div class="d-flex justify-content-between">

<strong>${item.name}</strong>

<button class="btn btn-sm btn-danger" onclick="removeItem(${index})">x</button>

</div>

<div class="d-flex justify-content-between mt-1">

<div>

<button class="btn btn-sm btn-secondary" onclick="changeQty(${index},-1)">-</button>

${item.qty}

<button class="btn btn-sm btn-secondary" onclick="changeQty(${index},1)">+</button>

</div>

<div>${rupiah(subtotal)}</div>

</div>

</div>

`;

});

document.getElementById("grand-total").innerText=rupiah(total);

}

function addToCart(id,name,price){

let item=cart.find(p=>p.id==id);

if(item){
item.qty++;
}else{
cart.push({id:id,name:name,price:price,qty:1});
}

saveCart();
renderCart();

}

function changeQty(index,delta){

cart[index].qty+=delta;

if(cart[index].qty<=0){
cart.splice(index,1);
}

saveCart();
renderCart();

}

function removeItem(index){

cart.splice(index,1);

saveCart();
renderCart();

}

function clearCart(){

cart=[];

saveCart();
renderCart();

}

function saveCart(){

fetch("process.php",{

method:"POST",

headers:{'Content-Type':'application/x-www-form-urlencoded'},

body:"action=save_cart&cart="+encodeURIComponent(JSON.stringify(cart))

});

}

function checkout(){

if(cart.length===0){
alert("Keranjang kosong");
return;
}

let cashier=prompt("Masukkan Nama Kasir");

if(!cashier)return;

fetch("process.php",{

method:"POST",

headers:{'Content-Type':'application/x-www-form-urlencoded'},

body:"action=checkout&cashier="+cashier+"&cart="+encodeURIComponent(JSON.stringify(cart))

})

.then(res=>res.json())

.then(data=>{

if(data.status==="success"){

alert("Transaksi berhasil");

cart=[];

saveCart();

renderCart();

location.href="history.php";

}else{

alert(data.message);

}

});

}

document.getElementById("search").addEventListener("keyup",function(){

let keyword=this.value.toLowerCase();

document.querySelectorAll(".product-item").forEach(item=>{

item.style.display=item.innerText.toLowerCase().includes(keyword)?"":"none";

});

});

renderCart();

</script>

</body>
</html>
```
