<!DOCTYPE html>
<html>
<head>
    <title>Products - Thrift Store</title>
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
        .filters {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .filters a {
            display: inline-block;
            padding: 0.5rem 1rem;
            margin-right: 0.5rem;
            background: #f5f5f5;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .filters a:hover,
        .filters a.active {
            background: #667eea;
            color: white;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }
        .product-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .product-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .product-card h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .product-card .category {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: #f0f0f0;
            color: #667eea;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
        .product-card .price {
            color: #667eea;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        .product-card .stock {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .btn {
            width: 100%;
            padding: 0.8rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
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
        <h1>Browse Products</h1>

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

        <div class="filters">
            <strong>Filter by Category:</strong>
            <a href="<?= base_url('customer/products') ?>" class="<?= empty($current_category) ? 'active' : '' ?>">All</a>
            <a href="<?= base_url('customer/products?category=Clothing') ?>" class="<?= $current_category == 'Clothing' ? 'active' : '' ?>">Clothing</a>
            <a href="<?= base_url('customer/products?category=Electronics') ?>" class="<?= $current_category == 'Electronics' ? 'active' : '' ?>">Electronics</a>
            <a href="<?= base_url('customer/products?category=Furniture') ?>" class="<?= $current_category == 'Furniture' ? 'active' : '' ?>">Furniture</a>
            <a href="<?= base_url('customer/products?category=Books') ?>" class="<?= $current_category == 'Books' ? 'active' : '' ?>">Books</a>
            <a href="<?= base_url('customer/products?category=Others') ?>" class="<?= $current_category == 'Others' ? 'active' : '' ?>">Others</a>
        </div>

        <div class="products-grid">
            <?php if(!empty($products)): ?>
                <?php foreach($products as $product): ?>
                    <div class="product-card">
                        <?php if($product['image']): ?>
                            <img src="<?= base_url('uploads/' . $product['image']) ?>" alt="<?= $product['name'] ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/280x250?text=No+Image" alt="No image">
                        <?php endif; ?>
                        
                        <span class="category"><?= $product['category'] ?></span>
                        <h3><?= $product['name'] ?></h3>
                        <p><?= substr($product['description'], 0, 100) ?>...</p>
                        <div class="price">₱<?= number_format($product['price'], 2) ?></div>
                        <p class="stock">
                            <?php if($product['stock'] > 0): ?>
                                ✓ In Stock (<?= $product['stock'] ?> available)
                            <?php else: ?>
                                ✗ Out of Stock
                            <?php endif; ?>
                        </p>
                        
                        <form action="<?= base_url('customer/cart/add/' . $product['id']) ?>" method="POST">
                            <button type="submit" class="btn" <?= $product['stock'] < 1 ? 'disabled' : '' ?>>
                                <?= $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock' ?>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products found in this category.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>