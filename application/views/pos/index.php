<style>
.pos-container {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 20px;
    padding: 20px;
}

.products-section {
    background: #f5f5f5;
    padding: 20px;
    border-radius: 5px;
}

.search-bar {
    margin-bottom: 20px;
}

.search-bar input {
    width: 100%;
    padding: 12px;
    font-size: 16px;
    border: 2px solid #ddd;
    border-radius: 5px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 15px;
}

.product-card {
    background: white;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s;
    text-align: center;
}

.product-card:hover {
    border-color: #007bff;
    box-shadow: 0 2px 8px rgba(0,123,255,0.2);
    transform: translateY(-2px);
}

.product-card h4 {
    margin: 10px 0 5px 0;
    font-size: 14px;
}

.product-card .price {
    font-size: 18px;
    font-weight: bold;
    color: #28a745;
    margin: 8px 0;
}

.product-card .stock {
    font-size: 12px;
    color: #666;
    margin-bottom: 10px;
}

.product-card button {
    width: 100%;
    padding: 8px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 3px;
    cursor: pointer;
    font-weight: bold;
}

.product-card button:hover {
    background: #0056b3;
}

.cart-section {
    background: white;
    padding: 20px;
    border: 2px solid #333;
    border-radius: 5px;
    height: fit-content;
    position: sticky;
    top: 20px;
}

.cart-section h3 {
    margin-top: 0;
    border-bottom: 2px solid #333;
    padding-bottom: 10px;
}

.cart-items {
    max-height: 400px;
    overflow-y: auto;
    margin-bottom: 15px;
}

.cart-item {
    background: #f9f9f9;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 3px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
}

.cart-item-details {
    flex: 1;
}

.cart-item-name {
    font-weight: bold;
    margin-bottom: 3px;
}

.cart-item-price {
    color: #666;
    font-size: 12px;
}

.cart-item-qty {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 0 10px;
}

.cart-item-qty input {
    width: 40px;
    padding: 3px;
    text-align: center;
}

.cart-item-remove {
    background: #dc3545;
    color: white;
    border: none;
    padding: 3px 8px;
    border-radius: 3px;
    cursor: pointer;
    font-size: 11px;
}

.cart-item-remove:hover {
    background: #c82333;
}

.cart-total {
    background: #f0f0f0;
    padding: 15px;
    border-radius: 3px;
    margin-bottom: 15px;
    text-align: center;
}

.cart-total-label {
    font-size: 14px;
    color: #666;
    margin-bottom: 5px;
}

.cart-total-amount {
    font-size: 28px;
    font-weight: bold;
    color: #28a745;
}

.cart-actions {
    display: flex;
    gap: 10px;
}

.cart-actions button, .cart-actions a {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 3px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
}

.btn-checkout {
    background: #28a745;
    color: white;
}

.btn-checkout:hover {
    background: #218838;
}

.btn-clear {
    background: #dc3545;
    color: white;
}

.btn-clear:hover {
    background: #c82333;
}

.alert {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

@media (max-width: 1024px) {
    .pos-container {
        grid-template-columns: 1fr;
    }
    
    .cart-section {
        position: static;
    }
}
</style>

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

<div class="pos-container">
    <!-- PRODUCTS SECTION -->
    <div class="products-section">
        <h2>Products</h2>
        
        <div class="search-bar">
            <input type="text" id="searchProducts" placeholder="🔍 Search or scan barcode..." autocomplete="off">
        </div>

        <div class="products-grid" id="productsGrid">
            <?php foreach($products as $product): ?>
            <div class="product-card" onclick="addToCart(<?= $product->product_id ?>, '<?= addslashes($product->product_name) ?>', <?= $product->selling_price ?>)">
                <h4><?= $product->product_name ?></h4>
                <div class="price">₱<?= number_format($product->selling_price, 2) ?></div>
                <div class="stock">Stock: <strong><?= $product->stock_quantity ?? 0 ?></strong></div>
                <button type="button">Add to Cart</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CART SECTION -->
    <div class="cart-section">
        <h3>Transaction</h3>
        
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
                    <div class="cart-item-name"><?= $item['product_name'] ?></div>
                    <div class="cart-item-price">₱<?= number_format($item['price'], 2) ?> × <?= $item['qty'] ?></div>
                </div>
                <div class="cart-item-qty">
                    <strong>₱<?= number_format($subtotal, 2) ?></strong>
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
            <form method="post" action="<?= site_url('pos/checkout') ?>" style="flex: 1;">
                <button type="submit" class="btn-checkout">CHECKOUT</button>
            </form>
            <a href="<?= site_url('pos/clearCart') ?>" class="btn-clear" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">CLEAR</a>
        </div>
    </div>
</div>

<script>
function addToCart(productId, productName, price) {
    let form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= site_url('pos/addToCart') ?>';
    
    let input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'product_id';
    input.value = productId;
    
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
}

document.getElementById('searchProducts').addEventListener('keyup', function() {
    let searchTerm = this.value.toLowerCase();
    let cards = document.querySelectorAll('.product-card');
    
    cards.forEach(card => {
        let productName = card.querySelector('h4').textContent.toLowerCase();
        if(productName.includes(searchTerm)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>