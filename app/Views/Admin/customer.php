<!DOCTYPE html>
<html>
<head>
    <title>Customers - Admin</title>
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
        nav .links a:hover { text-decoration: underline; }
        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .customers-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            background: #d4edda;
            color: #155724;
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
        <h1>Manage Customers</h1>

        <div class="customers-section">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Total Orders</th>
                        <th>Joined Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($customers)): ?>
                        <?php foreach($customers as $customer): ?>
                            <tr>
                                <td><?= $customer['id'] ?></td>
                                <td><?= $customer['full_name'] ?></td>
                                <td><?= $customer['email'] ?></td>
                                <td><?= $customer['phone'] ?? 'N/A' ?></td>
                                <td>
                                    <span class="badge"><?= $customer['order_count'] ?> orders</span>
                                </td>
                                <td><?= date('M d, Y', strtotime($customer['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>