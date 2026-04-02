<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card p-4">
                <h3>Customer Information</h3>
                <form id="checkout-form">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label>First Name</label><input type="text" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label>Address</label><input type="text" class="form-control" required></div>
                    <div class="mb-3"><label>Phone</label><input type="text" class="form-control" required></div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Confirm Order</button>
                </form>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <h4>Order Summary</h4>
                <div id="summary-items"></div>
                <hr>
                <h5>Total: $<span id="final-total">0</span></h5>
            </div>
        </div>
    </div>
</div>

<script>
    const cart = JSON.parse(localStorage.getItem('myCart')) || [];
    let total = 0;
    const summary = document.getElementById('summary-items');
    
    cart.forEach(item => {
        total += parseFloat(item.price);
        summary.innerHTML += `<p>${item.name} - $${item.price}</p>`;
    });
    document.getElementById('final-total').innerText = total.toFixed(2);

    document.getElementById('checkout-form').onsubmit = (e) => {
        e.preventDefault();
        alert('Thank you! Your order has been placed successfully.');
        localStorage.removeItem('myCart');
        window.location.href = 'index.php';
    };
</script>
</body>
</html>