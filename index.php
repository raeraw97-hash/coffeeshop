<?php
require_once 'includes/config.php';

// جلب المنتجات المميزة
$stmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 LIMIT 6");
$featured_products = $stmt->fetchAll();

// جلب جميع المنتجات
$stmt = $pdo->query("SELECT * FROM products ORDER BY category, id");
$all_products = $stmt->fetchAll();

// جلب المراجعات المعتمدة
$stmt = $pdo->query("SELECT * FROM reviews WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 6");
$reviews = $stmt->fetchAll();

// التحقق من الرسائل
$alert = getAlert();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كافيه مأرب | قهوة عربية أصيلة</title>
    <meta name="description" content="كافيه مأرب - وجهتك المثالية للقهوة العربية الأصيلة والمشروبات الفاخرة في قلب مدينة مأرب">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <div class="logo-icon">☕</div>
                <span>كافيه مأرب</span>
            </a>
            <ul class="nav-links">
                <li><a href="#home">الرئيسية</a></li>
                <li><a href="#about">من نحن</a></li>
                <li><a href="#menu">القائمة</a></li>
                <li><a href="#reservation">الحجز</a></li>
                <li><a href="#reviews">الآراء</a></li>
                <li><a href="#contact">تواصل معنا</a></li>
            </ul>
            <div class="nav-actions">
                <div class="cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">0</span>
                </div>
                <a href="admin/login.php" class="btn-nav btn-outline">تسجيل الدخول</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-badge">✨ تجربة قهوة فريدة من نوعها</div>
            <h1>كافيه <span>مأرب</span></h1>
            <p>استمتع بأرقى أنواع القهوة العربية الأصيلة والمشروبات الفاخرة في أجواء هادئة وفاخرة في قلب مدينة مأرب</p>
            <div class="hero-buttons">
                <a href="#menu" class="btn-hero btn-hero-primary">استعرض القائمة</a>
                <a href="#reservation" class="btn-hero btn-hero-outline">احجز طاولتك</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section about" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="كافيه مأرب">
                </div>
                <div class="about-content">
                    <div class="section-title" style="text-align:right;margin-bottom:30px;">
                        <h2>قصتنا <span>الفريدة</span></h2>
                    </div>
                    <h3>نقدم لك تجربة قهوة لا تُنسى</h3>
                    <p>انطلق كافيه مأرب من شغف عميق بفن القهوة العربية الأصيلة. نحن نؤمن بأن كل فنجان قهوة يحكي قصة، ونحن هنا لنروي لك أجمل القصص من خلال نكهات فريدة ومكونات طبيعية 100%.</p>
                    <p>نختار حبوب القهوة بعناية فائقة من أفضل المزارع اليمنية والعالمية، ونحمصها بأيدي خبراء لنضمن لك تجربة لا مثيل لها في كل زيارة.</p>
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-coffee"></i>
                            <span>قهوة عربية أصيلة</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-leaf"></i>
                            <span>مكونات طبيعية</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-award"></i>
                            <span>جودة عالمية</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-heart"></i>
                            <span>خدمة متميزة</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section features">
        <div class="container">
            <div class="section-title">
                <h2>لماذا <span>كافيه مأرب</span>؟</h2>
                <p>نحن نقدم لك تجربة فريدة تجمع بين الأصالة والحداثة</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-coffee"></i></div>
                    <h3>قهوة ممتازة</h3>
                    <p>نختار أفضل حبوب القهوة من المزارع اليمنية ونحمصها بعناية لنقدم لك أفضل نكهة</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-wifi"></i></div>
                    <h3>واي فاي مجاني</h3>
                    <p>اتصل بالإنترنت بسرعة عالية أثناء استمتاعك بقهوتك المفضلة</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <h3>خدمة سريعة</h3>
                    <p>طاقمنا المحترف يضمن لك خدمة سريعة وفعالة دون انتظار طويل</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-music"></i></div>
                    <h3>أجواء هادئة</h3>
                    <p>موسيقى هادئة وأجواء مريحة تناسب العمل والاسترخاء والاجتماعات</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="section menu" id="menu">
        <div class="container">
            <div class="section-title">
                <h2>قائمتنا <span>المميزة</span></h2>
                <p>تشكيلة واسعة من المشروبات والحلويات والوجبات اللذيذة</p>
            </div>
            <div class="menu-tabs">
                <button class="menu-tab active" data-category="all">الكل</button>
                <button class="menu-tab" data-category="coffee">القهوة</button>
                <button class="menu-tab" data-category="tea">الشاي</button>
                <button class="menu-tab" data-category="cold_drinks">المشروبات الباردة</button>
                <button class="menu-tab" data-category="dessert">الحلويات</button>
                <button class="menu-tab" data-category="breakfast">الإفطار</button>
                <button class="menu-tab" data-category="lunch">الغداء</button>
            </div>
            <div class="menu-grid">
                <?php foreach ($all_products as $product): ?>
                <div class="menu-item" data-category="<?php echo $product['category']; ?>">
                    <div class="menu-item-image">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="<?php echo sanitize($product['name']); ?>">
                        <?php if ($product['is_featured']): ?>
                        <span class="menu-item-badge">مميز</span>
                        <?php endif; ?>
                    </div>
                    <div class="menu-item-content">
                        <div class="menu-item-header">
                            <h3><?php echo sanitize($product['name']); ?></h3>
                            <span class="menu-item-price"><?php echo formatPrice($product['price']); ?></span>
                        </div>
                        <p class="menu-item-desc"><?php echo sanitize($product['description']); ?></p>
                        <div class="menu-item-footer">
                            <button class="btn-add-cart" data-id="<?php echo $product['id']; ?>" data-name="<?php echo sanitize($product['name']); ?>" data-price="<?php echo $product['price']; ?>" data-image="assets/images/<?php echo $product['image']; ?>">
                                <i class="fas fa-plus"></i> أضف للسلة
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
    <section class="section reservation" id="reservation">
        <div class="container">
            <div class="section-title">
                <h2>احجز <span>طاولتك</span></h2>
                <p>احجز مكانك الآن واستمتع بتجربة فريدة معنا</p>
            </div>
            <?php if ($alert): ?>
            <div class="alert alert-<?php echo $alert['type']; ?>" style="max-width:800px;margin:0 auto 30px;">
                <?php echo $alert['message']; ?>
            </div>
            <?php endif; ?>
            <form class="reservation-form" action="includes/process_reservation.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" name="customer_name" required placeholder="أدخل اسمك الكامل">
                    </div>
                    <div class="form-group">
                        <label>رقم الهاتف</label>
                        <input type="tel" name="customer_phone" required placeholder="أدخل رقم هاتفك">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="customer_email" placeholder="أدخل بريدك الإلكتروني">
                    </div>
                    <div class="form-group">
                        <label>عدد الضيوف</label>
                        <select name="guests_count" required>
                            <option value="1">شخص واحد</option>
                            <option value="2" selected>شخصان</option>
                            <option value="3">3 أشخاص</option>
                            <option value="4">4 أشخاص</option>
                            <option value="5">5 أشخاص</option>
                            <option value="6+">6+ أشخاص</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>تاريخ الحجز</label>
                        <input type="date" name="reservation_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label>وقت الحجز</label>
                        <input type="time" name="reservation_time" required>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:25px;">
                    <label>طلبات خاصة</label>
                    <textarea name="special_requests" rows="3" placeholder="أي طلبات خاصة أو ملاحظات..."></textarea>
                </div>
                <button type="submit" class="btn-submit">تأكيد الحجز</button>
            </form>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="section reviews" id="reviews">
        <div class="container">
            <div class="section-title">
                <h2>آراء <span>عملائنا</span></h2>
                <p>ماذا يقول عملاؤنا عن تجربتهم معنا</p>
            </div>
            <div class="reviews-grid">
                <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-stars">
                        <?php for ($i = 0; $i < $review['rating']; $i++): ?>★<?php endfor; ?>
                        <?php for ($i = $review['rating']; $i < 5; $i++): ?>☆<?php endfor; ?>
                    </div>
                    <p class="review-text">"<?php echo sanitize($review['comment']); ?>"</p>
                    <div class="review-author">
                        <div class="review-author-avatar"><?php echo mb_substr($review['customer_name'], 0, 1); ?></div>
                        <div class="review-author-info">
                            <h4><?php echo sanitize($review['customer_name']); ?></h4>
                            <span>عميل مميز</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact" id="contact">
        <div class="container">
            <div class="section-title">
                <h2>تواصل <span>معنا</span></h2>
                <p>نحن هنا لمساعدتك والإجابة على استفساراتك</p>
            </div>
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>زورنا أو تواصل معنا</h3>
                    <p>نحن نتطلع لزيارتك! يمكنك زيارتنا في موقعنا أو التواصل معنا عبر الهاتف أو البريد الإلكتروني.</p>
                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h4>العنوان</h4>
                                <p>شارع الجمهورية، مأرب، اليمن</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h4>الهاتف</h4>
                                <p>+967 1 234 567</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h4>البريد الإلكتروني</h4>
                                <p>info@maribcoffee.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h4>ساعات العمل</h4>
                                <p>السبت - الخميس: 7:00 ص - 12:00 ص</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3844.5!2d45.3!3d15.4!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTXCsDI0JzAwLjAiTiA0NcKwMTgnMDAuMCJF!5e0!3m2!1sar!2s!4v1234567890" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>☕ كافيه مأرب</h3>
                    <p>وجهتك المثالية للقهوة العربية الأصيلة والمشروبات الفاخرة. نقدم لك تجربة لا تُنسى في أجواء هادئة وفاخرة.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>روابط سريعة</h4>
                    <ul>
                        <li><a href="#home">الرئيسية</a></li>
                        <li><a href="#about">من نحن</a></li>
                        <li><a href="#menu">القائمة</a></li>
                        <li><a href="#reservation">الحجز</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>القائمة</h4>
                    <ul>
                        <li><a href="#menu">القهوة</a></li>
                        <li><a href="#menu">الشاي</a></li>
                        <li><a href="#menu">الحلويات</a></li>
                        <li><a href="#menu">الوجبات</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>الدعم</h4>
                    <ul>
                        <li><a href="#contact">تواصل معنا</a></li>
                        <li><a href="#">الأسئلة الشائعة</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                        <li><a href="#">شروط الاستخدام</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2024 كافيه مأرب. جميع الحقوق محفوظة. | صنع بـ ❤️ في اليمن</p>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-overlay"></div>
    <div class="cart-sidebar">
        <div class="cart-header">
            <h3>سلة المشتريات</h3>
            <button class="cart-close"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-items"></div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>الإجمالي:</span>
                <span>0 ر.ي</span>
            </div>
            <button class="btn-checkout" onclick="window.location.href='checkout.php'">إتمام الطلب</button>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
