<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?? "Thrift Store" ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav style="background:#fff;padding:15px;box-shadow:0 3px 5px rgba(0,0,0,0.1)">
    <a href="/" style="margin-right:20px;font-weight:bold;">🏬 Thrift Store</a>

    <?php if(session()->get('logged_in')): ?>
        <?php if(session()->get('role') == 'admin'): ?>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/products">Products</a>
            <a href="/admin/customers">Customers</a>
        <?php else: ?>
            <a href="/customer/dashboard">Dashboard</a>
            <a href="/customer/products">Products</a>
            <a href="/customer/cart">Cart</a>
        <?php endif; ?>
        <a href="/logout">Logout</a>
    <?php else: ?>
        <a href="/login">Login</a>
        <a href="/register">Sign Up</a>
    <?php endif; ?>
</nav>

<div style="padding: 20px;">
</div>

<footer style="text-align:center;padding:20px;background:#333;color:#fff;margin-top:30px;">
    © 2024 Thrift Store
</footer>

</body>
</html>
