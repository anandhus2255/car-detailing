<?php
session_start();

// ✅ Ensure user came from buynow.php
if (!isset($_POST['total'])) {
    header("Location: buynow.php");
    exit();
}

$total = $_POST['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Gateway</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .payment-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input, select, button {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
        }
        button {
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #219150;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>

<div class="payment-box">
    <h1>Dummy Payment Gateway</h1>
    <p><strong>Total Amount:</strong> ₹<?= $total ?></p>

    <form action="process_order.php" method="POST">
        <input type="hidden" name="total" value="<?= $total ?>">

        <label>Payment Method:</label>
        <select name="payment_method" id="paymentMethod" required>
            <option value="">-- Select Method --</option>
            <option value="upi">UPI</option>
            <option value="card">Card</option>
        </select>

        <!-- UPI Field -->
        <div id="upiFields" class="hidden">
            <label for="upi_id">UPI ID:</label>
            <input type="text" name="upi_id" placeholder="example@upi">
        </div>

        <!-- Card Fields -->
        <div id="cardFields" class="hidden">
            <label for="card_number">Card Number:</label>
            <input type="text" name="card_number" maxlength="16" placeholder="1234 5678 9012 3456">

            <label for="expiry">Expiry Date:</label>
            <input type="month" name="expiry">

            <label for="cvv">CVV:</label>
            <input type="password" name="cvv" maxlength="3">
        </div>

        <button type="submit">Pay Now</button>
    </form>
</div>

<script>
    const paymentMethod = document.getElementById('paymentMethod');
    const upiFields = document.getElementById('upiFields');
    const cardFields = document.getElementById('cardFields');

    paymentMethod.addEventListener('change', function() {
        if (this.value === 'upi') {
            upiFields.classList.remove('hidden');
            cardFields.classList.add('hidden');
        } else if (this.value === 'card') {
            cardFields.classList.remove('hidden');
            upiFields.classList.add('hidden');
        } else {
            upiFields.classList.add('hidden');
            cardFields.classList.add('hidden');
        }
    });
</script>

</body>
</html>
