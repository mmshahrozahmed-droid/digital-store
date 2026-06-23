<?php require_once 'views/header.php'; ?>

<div class="checkout-page">
    <a href="index.php?action=product&id=<?php echo $product['id']; ?>" class="back-link">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Back to Product
    </a>

    <div class="checkout-grid">
        <!-- Order Summary -->
        <div class="checkout-summary-card">
            <h2 class="checkout-heading">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 001.99 1.61h9.72a2 2 0 001.99-1.61L23 6H6"/>
                </svg>
                Order Summary
            </h2>

            <div class="checkout-product-info">
                <?php
                $thumbPath = 'uploads/thumbnails/' . $product['thumbnail'];
                $icons = ['Software'=>'💻','Ebooks'=>'📚','Music'=>'🎵','Graphics'=>'🎨',
                          'Video'=>'🎬','Templates'=>'📄','Courses'=>'🎓'];
                ?>
                <div class="checkout-thumb">
                    <?php if ($product['thumbnail'] && file_exists($thumbPath)): ?>
                        <img src="<?php echo htmlspecialchars($thumbPath); ?>"
                             alt="<?php echo htmlspecialchars($product['title']); ?>">
                    <?php else: ?>
                        <div class="checkout-thumb-placeholder">
                            <?php echo $icons[$product['category']] ?? '📦'; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="checkout-product-meta">
                    <span class="checkout-category">
                        <?php echo $icons[$product['category']] ?? '📦'; ?>
                        <?php echo htmlspecialchars($product['category']); ?>
                    </span>
                    <h3><?php echo htmlspecialchars($product['title']); ?></h3>
                    <p class="checkout-seller">by <?php echo htmlspecialchars($product['seller_name']); ?></p>
                </div>
            </div>

            <div class="checkout-divider"></div>

            <div class="checkout-price-row">
                <span>Subtotal</span>
                <span>$<?php echo number_format($product['price'], 2); ?></span>
            </div>
            <div class="checkout-price-row">
                <span>Processing Fee</span>
                <span class="free-label">FREE</span>
            </div>
            <div class="checkout-divider"></div>
            <div class="checkout-price-row checkout-total">
                <span>Total</span>
                <span>$<?php echo number_format($product['price'], 2); ?></span>
            </div>

            <div class="checkout-secure-badge">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0110 0v4"/>
                </svg>
                Secured with 256-bit SSL encryption
            </div>
        </div>

        <!-- Payment Form -->
        <div class="checkout-payment-card">
            <h2 class="checkout-heading">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                    <line x1="1" y1="10" x2="23" y2="10"/>
                </svg>
                Payment Details
            </h2>

            <form id="payment-form">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                <div class="form-group">
                    <label for="card-holder-name">Cardholder Name</label>
                    <input type="text" id="card-holder-name" class="input-field"
                           placeholder="Full name on card" required>
                </div>

                <div class="form-group">
                    <label for="card-element">Card Information</label>
                    <div id="card-element" class="stripe-card-element">
                        <!-- Stripe Elements will mount here -->
                    </div>
                    <div id="card-errors" class="card-errors" role="alert"></div>
                </div>

                <button type="submit" id="submit-btn" class="btn btn-primary checkout-pay-btn">
                    <span id="btn-text">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                        Pay $<?php echo number_format($product['price'], 2); ?>
                    </span>
                    <span id="btn-spinner" class="spinner hidden"></span>
                </button>
            </form>

            <div class="checkout-powered-by">
                <span>Powered by</span>
                <svg width="50" height="20" viewBox="0 0 60 25" xmlns="http://www.w3.org/2000/svg">
                    <text x="0" y="18" font-family="Arial, sans-serif" font-weight="700" font-size="18" fill="#635BFF">stripe</text>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>
<script>
(function() {
    const stripe = Stripe('<?php echo STRIPE_PUBLISHABLE_KEY; ?>');
    const elements = stripe.elements({
        fonts: [{ cssSrc: 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap' }]
    });

    const cardStyle = {
        base: {
            color: '#e0e0e0',
            fontFamily: '"Inter", sans-serif',
            fontSize: '16px',
            fontSmoothing: 'antialiased',
            '::placeholder': { color: '#6b7280' },
            iconColor: '#f59e0b'
        },
        invalid: { color: '#ef4444', iconColor: '#ef4444' }
    };

    const cardElement = elements.create('card', { style: cardStyle, hidePostalCode: true });
    cardElement.mount('#card-element');

    cardElement.on('change', function(event) {
        const errDiv = document.getElementById('card-errors');
        errDiv.textContent = event.error ? event.error.message : '';
    });

    const form = document.getElementById('payment-form');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        setLoading(true);

        // 1 — Create PaymentIntent on the server
        const formData = new FormData();
        formData.append('product_id', '<?php echo $product['id']; ?>');

        let clientSecret;
        try {
            const res = await fetch('index.php?action=process_payment', {
                method: 'POST',
                body: formData
            });
            const json = await res.json();
            if (json.error) { showError(json.error); return; }
            clientSecret = json.clientSecret;

            // Free product
            if (!clientSecret) {
                window.location.href = 'index.php?action=marketplace&purchased=1';
                return;
            }
        } catch (err) {
            showError('Network error. Please try again.'); return;
        }

        // 2 — Confirm payment with Stripe
        const cardholderName = document.getElementById('card-holder-name').value;
        const { error, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: cardElement,
                billing_details: { name: cardholderName }
            }
        });

        if (error) {
            showError(error.message);
        } else if (paymentIntent.status === 'succeeded') {
            window.location.href = 'index.php?action=marketplace&purchased=1';
        }
    });

    function setLoading(isLoading) {
        submitBtn.disabled = isLoading;
        btnText.classList.toggle('hidden', isLoading);
        btnSpinner.classList.toggle('hidden', !isLoading);
    }

    function showError(msg) {
        setLoading(false);
        document.getElementById('card-errors').textContent = msg;
    }
})();
</script>

<?php require_once 'views/footer.php'; ?>
