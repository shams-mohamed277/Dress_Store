<?php 
include 'db.php'; 

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);
    
    
    if(!$product) {
        die("Product not found!");
    }
} else {
    die("No product ID specified!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> | Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">DressQueen</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Back to Shop</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 text-center">
            <img src="images/<?php echo $product['image']; ?>" class="img-fluid rounded shadow" style="max-height: 500px;">
        </div>
        <div class="col-md-6">
            <h1 class="display-5"><?php echo $product['name']; ?></h1>
            <h3 class="text-danger mb-4">$<?php echo $product['price']; ?></h3>
            <p class="lead">This exquisite summer dress is designed for elegance and comfort. Made from premium materials, it features a unique design that makes you stand out in any event.</p>
            <hr>
            <p><strong>Available Sizes:</strong> S, M, L, XL</p>
            <p><strong>Shipping:</strong> Free worldwide shipping on orders over $200.</p>
            <button class="btn btn-dark btn-lg mt-3 w-100 add-btn" 
                    data-id="<?php echo $product['id']; ?>" 
                    data-name="<?php echo $product['name']; ?>" 
                    data-price="<?php echo $product['price']; ?>">Add to Shopping Cart</button>
        </div>
    </div>
</div>

<script>
  
    let cart = JSON.parse(localStorage.getItem('myCart')) || [];
    document.querySelectorAll('.add-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            cart.push({id: btn.dataset.id, name: btn.dataset.name, price: btn.dataset.price});
            localStorage.setItem('myCart', JSON.stringify(cart));
            alert('Added to cart!');
        });
    });
</script>
</body>
</html>