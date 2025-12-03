<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thrift Online Store</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        nav {
            background: rgba(255,255,255,0.95);
            padding: 1rem 5%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        nav .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        nav .links a {
            margin: 0 1rem;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav .links a:hover { color: #667eea; }
        
        .hero {
            text-align: center;
            padding: 5rem 2rem;
            color: white;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            margin: 0.5rem;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 3rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
        
        .feature-card h3 {
            color: #667eea;
            margin: 1rem 0;
        }
        
        .contact {
            background: rgba(255,255,255,0.95);
            padding: 3rem 5%;
            text-align: center;
            margin-top: 3rem;
        }
        
        .contact h2 {
            color: #667eea;
            margin-bottom: 1rem;
        }
        
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">🛍️ Thrift Store</div>
        <div class="links">
            <a href="#mission">Mission</a>
            <a href="#contact">Contact</a>
        <a href="/thrift_store_new/public/login">Login</a>
        <a href="/thrift_store_new/public/register">Sign Up</a>
        </div>
    </nav>
    
    <div class="hero">
        <h1>Welcome to Thrift Store</h1>
        <p>Quality second-hand items at affordable prices</p>
      <a href="/thrift_store_new/public/register" class="btn">Start Shopping</a>
    <a href="/thrift_store_new/public/login" class="btn">Login</a>
    </div>
    
    <div class="features">
        <div class="feature-card">
            <h3>🎯 Our Mission</h3>
            <p id="mission">To provide affordable, quality pre-loved items while promoting sustainable shopping and reducing waste in our community.</p>
        </div>
        
        <div class="feature-card">
            <h3>✨ Quality Products</h3>
            <p>Carefully curated second-hand items in excellent condition</p>
        </div>
        
        <div class="feature-card">
            <h3>🚚 Scheduled Delivery</h3>
            <p>Choose your preferred delivery date and time</p>
        </div>
    </div>
    
    <div class="contact" id="contact">
        <h2>Contact Us</h2>
        <p>📧 Email: owner@thriftstore.com</p>
        <p>📱 Phone: +63 912 345 6789</p>
        <p>📍 Location: Isulan, Sultan Kudarat, Philippines</p>
    </div>
    
    <footer>
        <p>&copy; 2025 Thrift Store. All rights reserved.</p>
    </footer>
</body>
</html>