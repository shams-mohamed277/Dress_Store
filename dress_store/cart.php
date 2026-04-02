<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart | DressQueen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">DressQueen</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Continue Shopping</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Your Shopping Cart</h2>
    <div class="card shadow-sm p-4">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cart-table-body">
                </tbody>
        </table>
        <div class="d-flex justify-content-between mt-4">
            <h4>Total: $<span id="cart-total">0</span></h4>
            <div>
                <button class="btn btn-outline-danger" onclick="clearCart()">Clear All</button>
                <a href="checkout.php" class="btn btn-success btn-lg">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</div>

<script>
function renderCart() {
    let cart = JSON.parse(localStorage.getItem('myCart')) || [];
    const tbody = document.getElementById('cart-table-body');
    let total = 0;
    tbody.innerHTML = '';

    if(cart.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">Your cart is empty.</td></tr>';
    }

    cart.forEach((item, index) => {
        let subtotal = item.price * (item.quantity || 1);
        total += subtotal;
        tbody.innerHTML += `
            <tr>
                <td>${item.name}</td>
                <td>$${item.price}</td>
                <td>
                    <input type="number" min="1" value="${item.quantity || 1}" 
                           class="form-control w-50" onchange="updateQty(${index}, this.value)">
                </td>
                <td>$${subtotal.toFixed(2)}</td>
                <td><button class="btn btn-sm btn-danger" onclick="removeItem(${index})">Remove</button></td>
            </tr>`;
    });
    document.getElementById('cart-total').innerText = total.toFixed(2);
}

function updateQty(index, val) {
    let cart = JSON.parse(localStorage.getItem('myCart'));
    cart[index].quantity = parseInt(val);
    localStorage.setItem('myCart', JSON.stringify(cart));
    renderCart();
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('myCart'));
    cart.splice(index, 1);
    localStorage.setItem('myCart', JSON.stringify(cart));
    renderCart();
}

function clearCart() {
    localStorage.removeItem('myCart');
    renderCart();
}

renderCart();
</script>
</body>
</html>