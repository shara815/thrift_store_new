<!DOCTYPE html>
<html>
<head>
    <title><?= isset($product) ? 'Edit' : 'Add' ?> Product - Admin</title>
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
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h1 {
            color: #333;
            margin-bottom: 2rem;
        }
        .form-container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .btn {
            padding: 1rem 2rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-secondary {
            background: #6c757d;
            margin-left: 1rem;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
        }
        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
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
        <h1><?= isset($product) ? 'Edit' : 'Add New' ?> Product</h1>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form action="<?= isset($product) ? base_url('admin/products/update/' . $product['id']) : base_url('admin/products/save') ?>" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="<?= isset($product) ? $product['name'] : '' ?>" required>
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required><?= isset($product) ? $product['description'] : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Price *</label>
                    <input type="number" name="price" step="0.01" value="<?= isset($product) ? $product['price'] : '' ?>" required>
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="Clothing" <?= (isset($product) && $product['category'] == 'Clothing') ? 'selected' : '' ?>>Clothing</option>
                        <option value="Electronics" <?= (isset($product) && $product['category'] == 'Electronics') ? 'selected' : '' ?>>Electronics</option>
                        <option value="Furniture" <?= (isset($product) && $product['category'] == 'Furniture') ? 'selected' : '' ?>>Furniture</option>
                        <option value="Books" <?= (isset($product) && $product['category'] == 'Books') ? 'selected' : '' ?>>Books</option>
                        <option value="Others" <?= (isset($product) && $product['category'] == 'Others') ? 'selected' : '' ?>>Others</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" value="<?= isset($product) ? $product['stock'] : '' ?>" required min="0">
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="available" <?= (isset($product) && $product['status'] == 'available') ? 'selected' : '' ?>>Available</option>
                        <option value="sold" <?= (isset($product) && $product['status'] == 'sold') ? 'selected' : '' ?>>Sold</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Product Image <?= isset($product) ? '(Leave empty to keep current image)' : '' ?></label>
                    <input type="file" name="image" accept="image/*">
                    <?php if(isset($product) && $product['image']): ?>
                        <p style="margin-top: 0.5rem; color: #666;">Current image: <?= $product['image'] ?></p>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn">
                        <?= isset($product) ? 'Update Product' : 'Add Product' ?>
                    </button>
                    <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>