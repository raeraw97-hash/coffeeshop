<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إتمام الطلب | كافيه مأرب</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .checkout-page { padding-top: 120px; min-height: 100vh; background: var(--light); }
        .checkout-container { max-width: 1000px; margin: 0 auto; padding: 0 30px; }
        .checkout-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .checkout-form { background: var(--white); padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow); }
        .checkout-summary { background: var(--white); padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow); height: fit-content; }
        .checkout-title { font-size: 1.8rem; color: var(--dark); margin-bottom: 30px; }
        .checkout-item { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #eee; }
        .checkout-total { display: flex; justify-content: space-between; padding: 20px 0; font-size: 1.3rem; font-weight: 700; color: var(--primary); border-top: 2px solid var(--primary); margin-top: 10px; }
        .empty-checkout { text-align: center; padding: 60px 20px; }
        .empty-checkout i { font-size: 4rem; color: var(--text-light); margin-bottom: 20px; }
        @media (max-width: 768px) { .checkout-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar scrolled">
        <div class="container">
            <a href="index.php" class="logo">
                <div class="logo-icon">☕</div>
                <span>كافيه مأرب</span>
            </a>
            <a href="index.php" class="btn-nav btn-outline">العودة للرئيسية</a>
        </div>
    </nav>

    <div class="checkout-page">
        <div class="checkout-container">
            <div class="checkout-grid">
                <div class="checkout-form">
                    <h2 class="checkout-title">معلومات الطلب</h2>
                    <form action="includes/process_order.php" method="POST" id="checkoutForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label style="color: var(--dark); margin-bottom: 8px; display: block; font-weight: 600;">الاسم الكامل</label>
                                <input type="text" name="customer_name" required style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: var(--radius-sm); font-family: 'Tajawal';" placeholder="أدخل اسمك">
                            </div>
                            <div class="form-group">
                                <label style="color: var(--dark); margin-bottom: 8px; display: block; font-weight: 600;">رقم الهاتف</label>
                                <input type="tel" name="customer_phone" required style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: var(--radius-sm); font-family: 'Tajawal';" placeholder="أدخل رقم هاتفك">
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="color: var(--dark); margin-bottom: 8px; display: block; font-weight: 600;">البريد الإلكتروني</label>
                            <input type="email" name="customer_email" style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: var(--radius-sm); font-family: 'Tajawal';" placeholder="أدخل بريدك الإلكتروني">
                        </div>
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="color: var(--dark); margin-bottom: 8px; display: block; font-weight: 600;">نوع الطلب</label>
                            <select name="order_type" required style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: var(--radius-sm); font-family: 'Tajawal';">
                                <option value="dine_in">تناول في المكان</option>
                                <option value="takeaway">طلب خارجي</option>
                                <option value="delivery">توصيل</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 25px;">
                            <label style="color: var(--dark); margin-bottom: 8px; display: block; font-weight: 600;">ملاحظات</label>
                            <textarea name="notes" rows="3" style="width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: var(--radius-sm); font-family: 'Tajawal'; resize: vertical;" placeholder="أي ملاحظات خاصة..."></textarea>
                        </div>
                        <input type="hidden" name="cart_data" id="cartData">
                        <button type="submit" class="btn-submit" style="width: 100%;">تأكيد الطلب</button>
                    </form>
                </div>
                <div class="checkout-summary">
                    <h2 class="checkout-title">ملخص الطلب</h2>
                    <div id="checkoutItems"></div>
                    <div class="checkout-total">
                        <span>الإجمالي:</span>
                        <span id="checkoutTotal">0 ر.ي</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load cart data
        const cart = JSON.parse(localStorage.getItem('marib_cart')) || [];
        const checkoutItems = document.getElementById('checkoutItems');
        const checkoutTotal = document.getElementById('checkoutTotal');
        const cartDataInput = document.getElementById('cartData');

        if (cart.length === 0) {
            checkoutItems.innerHTML = `
                <div class="empty-checkout">
                    <i class="fas fa-shopping-basket"></i>
                    <h3>السلة فارغة</h3>
                    <p>أضف بعض المنتجات من القائمة أولاً</p>
                    <a href="index.php#menu" class="btn-primary" style="display: inline-block; margin-top: 20px; padding: 12px 30px; border-radius: 50px;">استعرض القائمة</a>
                </div>
            `;
            document.getElementById('checkoutForm').style.display = 'none';
        } else {
            let html = '';
            let total = 0;
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `
                    <div class="checkout-item">
                        <span>${item.name} x ${item.quantity}</span>
                        <span>${itemTotal.toFixed(2)} ر.ي</span>
                    </div>
                `;
            });
            checkoutItems.innerHTML = html;
            checkoutTotal.textContent = total.toFixed(2) + ' ر.ي';
            cartDataInput.value = JSON.stringify(cart);
        }
    </script>
</body>
</html>