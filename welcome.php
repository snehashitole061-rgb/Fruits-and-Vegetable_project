<div class="container" style="padding:40px;">

    <!-- HEADER -->
    <div class="header" style="background:linear-gradient(120deg,#16a085,#1abc9c);color:white;padding:30px;border-radius:14px;box-shadow:0 6px 16px rgba(0,0,0,0.15);">
        <h1 style="margin:0;font-size:28px;">Welcome to FreshMart 🥬🍎</h1>
        <p style="margin-top:8px;opacity:0.9;">Manage your fruits, vegetables, orders and stock efficiently</p>
    </div>

    <!-- CARDS -->
    <div class="cards" style="margin-top:35px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:25px;">
        

        <div class="card" style="background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 14px rgba(0,0,0,0.08);transition:0.3s ease;text-align:left;">
            <div class="icon" style="font-size:30px;margin-bottom:12px;">🍎</div>
            <h3>Order Fruits</h3>
            <p>Place fruit orders for your shop.</p>
            <button class="btn" onclick="window.parent.document.querySelector('iframe').src='products.php'" style="display:inline-block;padding:10px 20px;background:#1abc9c;color:#fff;border-radius:8px;border:none;cursor:pointer;">Go</button>
        </div>

        <div class="card" style="background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 14px rgba(0,0,0,0.08);transition:0.3s ease;text-align:left;">
            <div class="icon" style="font-size:30px;margin-bottom:12px;">🥕</div>
            <h3>Order Vegetables</h3>
            <p>Place vegetable orders quickly and easily.</p>
            <button class="btn" onclick="window.parent.document.querySelector('iframe').src='veg.php'" style="display:inline-block;padding:10px 20px;background:#1abc9c;color:#fff;border-radius:8px;border:none;cursor:pointer;">Go</button>
        </div>



        <div class="card" style="background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 14px rgba(0,0,0,0.08);transition:0.3s ease;text-align:left;">
            <div class="icon" style="font-size:30px;margin-bottom:12px;">🛒</div>
            <h3>View Orders</h3>
            <p>Check customer orders and update order status.</p>
            <button class="btn" onclick="window.parent.document.querySelector('iframe').src='orders.php'" style="display:inline-block;padding:10px 20px;background:#1abc9c;color:#fff;border-radius:8px;border:none;cursor:pointer;">Go</button>
        </div>
                        <div class="card" style="background:#fff;padding:25px;border-radius:14px;box-shadow:0 6px 14px rgba(0,0,0,0.08);transition:0.3s ease;text-align:left;">
            <div class="icon" style="font-size:30px;margin-bottom:12px;">📊</div>
            <h3>Status</h3>
            <p>Check Your Status.</p>
            <button class="btn" onclick="window.parent.document.querySelector('iframe').src='sale.php'" style="display:inline-block;padding:10px 20px;background:#1abc9c;color:#fff;border-radius:8px;border:none;cursor:pointer;">Go</button>
        </div>
    </div>


</div> 



