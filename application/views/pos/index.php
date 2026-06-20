<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Point of Sale</h1>
                    <p class="text-muted">Scan items, build cart totals, and checkout with a modern retail interface.</p>
                </div>
            </div>
        </div>
    </div>

    <section class="content pos-page">
        <div class="container-fluid">
            <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-error">
                <?= $this->session->flashdata('error'); ?>
            </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header bg-white border-0">
                            <h3 class="card-title">Products</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <input type="text" id="searchProducts" class="form-control" placeholder="Search or scan barcode..." autocomplete="off">
                            </div>
                            <div class="products-grid" id="productsGrid">
                                <?php foreach($products as $product): ?>
                                <div class="product-card" onclick="addToCart(<?= $product->product_id ?>)">
                                    <h4><?= htmlspecialchars($product->product_name) ?></h4>
                                    <div class="price">₱<?= number_format($product->selling_price, 2) ?></div>
                                    <div class="stock">Stock: <strong><?= $product->stock_quantity ?? 0 ?></strong></div>
                                    <button type="button">Add to Cart</button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card cart-card">
                        <div class="card-header bg-white border-0">
                            <h3 class="card-title">Transaction</h3>
                        </div>
                        <div class="card-body">
                            <div class="cart-items" id="cartItems">
                                <?php
                                $total = 0;
                                $cart = $this->session->userdata('cart');
                                
                                if($cart):
                                    foreach($cart as $item):
                                        $subtotal = $item['price'] * $item['qty'];
                                        $total += $subtotal;
                                ?>
                                <div class="cart-item">
                                    <div class="cart-item-details">
                                        <div class="cart-item-name"><?= htmlspecialchars($item['product_name']) ?></div>
                                        <div class="cart-item-price">₱<?= number_format($item['price'], 2) ?> × <?= $item['qty'] ?></div>
                                    </div>
                                    <a href="<?= site_url('pos/removeItem/'.$item['product_id']) ?>" class="cart-item-remove">Remove</a>
                                </div>
                                <?php endforeach; endif; ?>
                            </div>

                            <div class="cart-total">
                                <div class="cart-total-label">TOTAL</div>
                                <div class="cart-total-amount" id="totalAmount">₱<?= number_format($total, 2) ?></div>
                            </div>

                            <div class="cart-actions">
                                <form method="post" action="<?= site_url('pos/checkout') ?>">
                                    <button type="submit" class="btn-checkout">CHECKOUT</button>
                                </form>
                                <a href="<?= site_url('pos/clearCart') ?>" class="btn-clear">CLEAR</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.pos-page {
    padding: 0;
}

.pos-page .card {
    border-radius: 1rem;
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 18px;
}

.product-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 20px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    cursor: pointer;
    text-align: center;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
    border-color: #7c3aed;
}

.product-card h4 {
    margin-bottom: 12px;
    font-size: 16px;
    font-weight: 700;
    color: #111827;
}

.product-card .price {
    font-size: 20px;
    font-weight: 800;
    color: #16a34a;
    margin-bottom: 10px;
}

.product-card .stock {
    color: #6b7280;
    font-size: 13px;
    margin-bottom: 16px;
}

.product-card button {
    width: 100%;
    padding: 11px 0;
    border: none;
    border-radius: 0.9rem;
    background: #4f46e5;
    color: #ffffff;
    font-weight: 700;
    transition: background 0.25s ease;
}

.product-card button:hover {
    background: #4338ca;
}

.cart-card {
    position: sticky;
    top: 20px;
}

.cart-item {
    background: #f8fafc;
    border-radius: 1rem;
    padding: 16px;
    margin-bottom: 14px;
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 12px;
    align-items: center;
}

.cart-item-details {
    display: grid;
    gap: 4px;
}

.cart-item-name {
    font-weight: 700;
    color: #111827;
}

.cart-item-price {
    color: #4b5563;
    font-size: 13px;
}

.cart-item-remove {
    background: #ef4444;
    color: #ffffff;
    border: none;
    border-radius: 0.75rem;
    padding: 9px 12px;
    text-decoration: none;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.cart-item-remove:hover {
    background: #dc2626;
}

.cart-total {
    background: #eef2ff;
    border-radius: 1rem;
    padding: 20px;
    text-align: center;
    margin-bottom: 20px;
}

.cart-total-label {
    font-size: 13px;
    color: #475569;
    margin-bottom: 8px;
}

.cart-total-amount {
    font-size: 32px;
    font-weight: 800;
    color: #065f46;
}

.cart-actions {
    display: grid;
    gap: 12px;
}

.cart-actions button,
.cart-actions a {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border-radius: 0.9rem;
    font-weight: 700;
    padding: 13px 16px;
    text-decoration: none;
}

.btn-checkout {
    background: #065f46;
    color: #ffffff;
}

.btn-checkout:hover {
    background: #064e3b;
}

.btn-clear {
    background: #b91c1c;
    color: #ffffff;
}

.btn-clear:hover {
    background: #991b1b;
}

.alert {
    border-radius: 1rem;
    padding: 16px;
    margin-bottom: 22px;
}

.alert-success {
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #bbf7d0;
}

.alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

@media (max-width: 991px) {
    .cart-card {
        position: static;
    }
}
</style>

<script>
function addToCart(productId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= site_url('pos/addToCart') ?>';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'product_id';
    input.value = productId;

    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}

document.getElementById('searchProducts').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.product-card');

    cards.forEach(card => {
        const name = card.querySelector('h4').textContent.toLowerCase();
        card.style.display = name.includes(searchTerm) ? '' : 'none';
    });
});
</script>
