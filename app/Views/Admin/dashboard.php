<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Thrift Store</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        nav {
            background: #667eea;
            padding: 1rem 5%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
        }
        nav .links a {
            margin: 0 1rem;
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        nav .links a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .stat-card .number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-card .label {
            color: #666;
            font-size: 1.1rem;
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th,
        table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        table th {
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
        .badge-low {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">🛍️ Thrift Store Admin</div>
        <div class="links">
            <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
            <a href="<?= base_url('admin/products') ?>">Products</a>
            <a href="<?= base_url('admin/customers') ?>">Customers</a>
            <a href="<?= base_url('logout') ?>">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h1>Admin Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📦</div>
                <div class="number"><?= $total_orders ?></div>
                <div class="label">Total Orders</div>
            </div>

            <div class="stat-card">
                <div class="icon">🛍️</div>
                <div class="number"><?= $total_products ?></div>
                <div class="label">Total Products</div>
            </div>

            <div class="stat-card">
                <div class="icon">👥</div>
                <div class="number"><?= $total_customers ?></div>
                <div class="label">Total Customers</div>
            </div>
        </div>

        <div class="section">
            <h2>Recent Orders</h2>
            <?php if(!empty($recent_orders)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach(array_slice($recent_orders, 0, 10) as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= $order['full_name'] ?></td>
                                <td><?= $order['email'] ?></td>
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
                <p>No orders yet.</p>
            <?php endif; ?>
        </div>

        <div class="section">
            <h2>⚠️ Low Stock Products</h2>
            <?php if(!empty($low_stock_products)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($low_stock_products as $product): ?>
                            <tr>
                                <td><?= $product['name'] ?></td>
                                <td><?= $product['category'] ?></td>
                                <td>₱<?= number_format($product['price'], 2) ?></td>
                                <td>
                                    <span class="badge badge-low"><?= $product['stock'] ?> left</span>
                                </td>
                                <td><?= ucfirst($product['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>✓ All products have sufficient stock.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>