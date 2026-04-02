<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DressQueen | Fantasia Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero { background: #e877bd; padding: 60px 0; text-align: center; }
        .card-img-top { height: 400px; object-fit: cover; }
    </style>
</head>
<body>
  <body class="bg-light">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">DressQueen</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="about.php">About</a>
            <a class="nav-link" href="contact.php">Contact Us</a>
            <a class="nav-link" href="products.php">Products</a>
            <a class="nav-link" href="cart.php">Cart (<span id="cart-count">0</span>)</a>
        </div>
    </div>
</nav>

<section class="hero text-white">
    <h1>Summer Collection 2026</h1>
    <p>Find your perfect look with our exclusive gowns.</p>
</section>

<div class="container mt-5">
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while($row = mysqli_fetch_assoc($result)) {
            echo '
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="images/'.$row['image'].'" class="card-img-top">
                    <div class="card-body text-center">
                        <h5>'.$row['name'].'</h5>
                        <p class="text-muted">$'.$row['price'].'</p>
                        <button class="btn btn-outline-dark add-btn" 
                                data-id="'.$row['id'].'" 
                                data-name="'.$row['name'].'" 
                                data-price="'.$row['price'].'">Add to Cart</button>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>
</div>

<script>
  
    let cart = JSON.parse(localStorage.getItem('myCart')) || [];
    document.getElementById('cart-count').innerText = cart.length;

    document.querySelectorAll('.add-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = {
                id: btn.dataset.id,
                name: btn.dataset.name,
                price: btn.dataset.price
            };
            cart.push(item);
            localStorage.setItem('myCart', JSON.stringify(cart));
            document.getElementById('cart-count').innerText = cart.length;
            alert('Added to cart!');
        });
    });
</script>
<?php include 'footer.php'; ?>