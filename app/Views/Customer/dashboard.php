<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard - Thrift Store</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .welcome {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            border-radius: 15px;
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
        .section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .product-card {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .product-card h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .product-card .price {
            color: #667eea;
            font-size: 1.3rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }
        .btn {
            display: inline-block;
            padding: 0.7rem 1.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #5568d3;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        .orders-table th,
        .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        .orders-table th {
            background: #f5f5f5;
            color: #667eea;
            font-weight: 600;
        }
        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        .badge-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
        .badge-delivered {
            background: #d4edda;
            color: #155724;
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
        <div class="welcome">
            <h1>Welcome, <?= session()->get('email') ?>!</h1>
            <p>Browse our collection of quality second-hand items</p>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="section">
            <h2>My Recent Orders</h2>
            <?php if(!empty($orders)): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td>₱<?= number_format($order['total_amount'], 2) ?></td>
                                <td>
                                    <span class="badge badge-<?= $order['status'] ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No orders yet. <a href="<?= base_url('customer/products') ?>">Start shopping!</a></p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>Featured Products</h2>
            <div class="products-grid">
                <?php if(!empty($featured_products)): ?>
                    <?php foreach(array_slice($featured_products, 0, 4) as $product): ?>
                        <div class="product-card">
                            <?php if($product['image']): ?>
                                <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= $product['name'] ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/250x200?text=No+Image" alt="No image">
                            <?php endif; ?>
                            <h3><?= $product['name'] ?></h3>
                            <p class="price">₱<?= number_format($product['price'], 2) ?></p>
                            <p>Stock: <?= $product['stock'] ?></p>
                            <form action="<?= base_url('customer/cart/add/' . $product['id']) ?>" method="POST">
                                <button type="submit" class="btn">Add to Cart</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No products available</p>
                <?php endif; ?>
            </div>
            <br>
            <a href="<?= base_url('customer/products') ?>" class="btn">View All Products →</a>
        </div>
    </div>
</body>
</html>