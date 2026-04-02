<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | DressQueen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">DressQueen</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="about.php">About</a>
            <a class="nav-link active" href="contact.php">Contact</a>
            <a class="nav-link" href="cart.php">Cart</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h2>Get In Touch</h2>
        <p class="text-muted">Have a question about our dresses? We are here to help!</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <form action="#" method="POST" onsubmit="alert('Thank you! Your message has been sent.'); return false;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" placeholder="example@email.com" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select class="form-select">
                            <option>Order Inquiry</option>
                            <option>Size Guide</option>
                            <option>Wholesale</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Message</label>
                        <textarea class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-dark btn-lg px-5">Send Message</button>
                    </div>
                </form>
            </div>

            <div class="row mt-5 text-center">
                <div class="col-md-4">
                    <h5>📍 Address</h5>
                    <p>123 Fashion St, Cairo, Egypt</p>
                </div>
                <div class="col-md-4">
                    <h5>📞 Phone</h5>
                    <p>+20 123 456 7890</p>
                </div>
                <div class="col-md-4">
                    <h5>📧 Email</h5>
                    <p>support@dressqueen.com</p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p>&copy; 2026 DressQueen Store. All Rights Reserved.</p>
</footer>

</body>
</html>