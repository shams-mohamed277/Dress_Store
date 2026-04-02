let cart = JSON.parse(localStorage.getItem('cart')) || [];

document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', () => {
        const id = button.getAttribute('data-id');
        cart.push(id);
        localStorage.setItem('cart', JSON.stringify(cart));
        alert('Product added to cart!');
    });
});