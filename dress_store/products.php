<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collection | DressQueen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .card-img-top {
            height: 350px;
            object-fit: cover;
        }
        .price-tag {
            font-size: 1.2rem;
            font-weight: bold;
            color: #d63384;
        }
        .category-header {
            padding: 40px 0;
            background: #fff;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">DressQueen</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link active" href="products.php">Shop</a>
            <a class="nav-link" href="cart.php">Cart (<span id="cart-count">0</span>)</a>
        </div>
    </div>
</nav>

<div class="category-header text-center">
    <div class="container">
        <h1 class="display-4">Our Summer Collection</h1>
        <p class="text-muted">Browse our exclusive range of luxury dresses</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
    <div class="card h-100 product-card">
        <img src="images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">
        <div class="card-body text-center">
            <h5 class="card-title"><?php echo $row['name']; ?></h5>
            <p class="price-tag">$<?php echo $row['price']; ?></p>
            <div class="d-grid gap-2">
                <a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary py-1"> See Details</a>

                <button class="btn btn-dark btn-sm add-btn" 
                        data-id="<?php echo $row['id']; ?>" 
                        data-name="<?php echo $row['name']; ?>" 
                        data-price="<?php echo $row['price']; ?>">
                        Add to Cart
                </button>
            </div>
        </div>
    </div>
</div>
        <?php 
            }
        } else {
            echo "<p class='text-center'>No products found. Add some from the Admin Dashboard!</p>";
        }
        ?>
    </div>
</div>

<footer class="bg-white text-center py-4 border-top">
    <p class="mb-0 text-muted">&copy; 2026 DressQueen Store. Elegant Designs.</p>
</footer>

<script>
    let cart = JSON.parse(localStorage.getItem('myCart')) || [];
    document.getElementById('cart-count').innerText = cart.length;

    document.querySelectorAll('.add-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = {
                id: btn.dataset.id,
                name: btn.dataset.name,
                price: btn.dataset.price,
                quantity: 1
            };
            
            
            let exists = cart.find(i => i.id === item.id);
            if (exists) {
                exists.quantity += 1;
            } else {
                cart.push(item);
            }

            localStorage.setItem('myCart', JSON.stringify(cart));
            document.getElementById('cart-count').innerText = cart.length;
            alert(item.name + ' added to your cart!');
        });
    });
</script>

</body>
</html>