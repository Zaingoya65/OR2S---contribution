<link rel="stylesheet" href="/or2s/User/payment/css/style.css">
<!-- Simplified Payment View -->
<div class="container">
    <h1>PAYMENT GATEWAY OF OR2S</h1>
    <form action="confirmed.php" method="POST">
        <div class="row">
            <div class="col">
                <h3 class="title">billing address</h3>
                <div class="inputBox">
                    <span>full name :</span>
                    <input type="text" placeholder="abc xyz" required>
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" placeholder="example@example.com" required>
                </div>
                 <!-- Other fields omitted for brevity/simulation -->
            </div>
            <div class="col">
                <h3 class="title">payment</h3>
                <div class="inputBox">
                    <span>name on card :</span>
                    <input type="text" placeholder="abc xyz" required>
                </div>
                <div class="inputBox">
                    <span>credit card number :</span>
                    <input type="number" placeholder="1111-2222-3333-4444" required>
                </div>
            </div>
        </div>
        <button class="submit-btn" type="submit">Proceed to checkout</button>
    </form>
</div>
