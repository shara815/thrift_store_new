<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart - Thrift Store</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        nav {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
        }
        nav .links a {
            margin: 0 1rem;
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }
        nav .links a:hover { color: #667eea; }
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
        }
        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        .cart-items {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .cart-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        .cart-item-details {
            flex: 1;
        }
        .cart-item-details h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .cart-item-details .price {
            color: #667eea;
            font-size: 1.2rem;
            font-weight: bold;
        }
        .cart-item-details .quantity {
            color: #666;
            margin-top: 0.5rem;
        }
        .remove-btn {
            padding: 0.5rem 1rem;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .remove-btn:hover {
            background: #c82333;
        }
        .cart-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .cart-summary h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .summary-row.total {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
            padding-top: 1rem;
            border-top: 2px solid #e0e0e0;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .checkout-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .checkout-btn:hover {
            transform: translateY(-2px);
        }
        .empty-cart {
            text-align: center;
            padding: 3rem;
        }
        .empty-cart p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 1.5rem;
        }
        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">🛍️ Thrift Store</div>
        <div class="links">
            <a href="<?= base_url('customer/dashboard') ?>">Dashboard</a>
            <a href="<?= base_url('customer/products') ?>">Products</a>
            <a href="<?= base_url('customer/cart') ?>">Cart</a>
            <a href="<?= base_url('logout') ?>">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>🛒 Shopping Cart</h1>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($cart_items)): ?>
            <div class="cart-items">
                <?php foreach($cart_items as $item): ?>
                    <div class="cart-item">
                        <?php if($item['image']): ?>
                            <img src="<?= base_url('uploads/' . $item['image']) ?>" alt="<?= $item['name'] ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/100?text=No+Image" alt="No image">
                        <?php endif; ?>
                        
                        <div class="cart-item-details">
                            <h3><?= $item['name'] ?></h3>
                            <div class="price">₱<?= number_format($item['price'], 2) ?></div>
                            <div class="quantity">Quantity: <?= $item['quantity'] ?></div>
                            <div class="quantity">Subtotal: ₱<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                        </div>
                        
                        <form action="<?= base_url('customer/cart/remove/' . $item['id']) ?>" method="POST">
                            <button type="submit" class="remove-btn">Remove</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h2>Checkout</h2>
                
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>₱<?= number_format($total, 2) ?></span>
                </div>

                <form action="<?= base_url('customer/checkout') ?>" method="POST">
                    <div class="form-group">
                        <label>Delivery Address *</label>
                        <textarea name="delivery_address" required rows="3" placeholder="Enter your complete delivery address"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Preferred Delivery Date *</label>
                        <input type="date" name="delivery_date" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>

                    <button type="submit" class="checkout-btn">Place Order</button>
                </form>
            </div>
        <?php else: ?>
            <div class="cart-items empty-cart">
                <p>🛒 Your cart is empty</p>
                <a href="<?= base_url('customer/products') ?>" class="btn">Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>