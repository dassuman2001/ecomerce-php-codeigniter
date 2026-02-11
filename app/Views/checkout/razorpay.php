<h2>Complete Payment</h2>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<form id="paymentForm">
    <button id="payBtn">Pay Now</button>
</form>

<script>
    const options = {
        "key": "<?= $key_id ?>",
        "amount": <?= $amount ?>,
        "currency": "INR",
        "name": "Your Marketplace",
        "order_id": "<?= $order['id'] ?>",
        "handler": function (response) {
            window.location.href = "/checkout/verify/<?= $order_id ?>/" 
                + response.razorpay_payment_id + "/" 
                + response.razorpay_signature
                + "?rzp_order_id=" + response.razorpay_order_id;
        }
    };

    document.getElementById('payBtn').onclick = function(e) {
        e.preventDefault();
        const rzp = new Razorpay(options);
        rzp.open();
    };
</script>
