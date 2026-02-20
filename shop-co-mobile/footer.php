<footer class="site-footer">
    <div class="newsletter-section">
        <div class="newsletter-box">
            <h2 class="news-title"><?php the_field('news_headline', get_option('page_on_front')); ?></h2>
            <div class="news-form">
                <div class="input-group">
                    <span class="icon">✉</span>
                    <input type="email" placeholder="Enter your email address">
                </div>
                <button class="sub-btn">Subscribe to Newsletter</button>
            </div>
        </div>
    </div>

    <div class="footer-main">
        <div class="footer-brand">
            <h2 class="footer-logo">SHOP.CO</h2>
            <p class="footer-desc"><?php the_field('footer_desc', get_option('page_on_front')); ?></p>
            <div class="social-links">
                <a href="#" class="soc-icon">Twitter</a>
                <a href="#" class="soc-icon">FB</a>
                <a href="#" class="soc-icon">IG</a>
                <a href="#" class="soc-icon">GH</a>
            </div>
        </div>C:\xampp\htdocs\wordpress\wp-content\themes\shop-co-mobile\footer.php

        <div class="footer-links-grid">
            <div class="link-col">
                <h4>COMPANY</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Works</a></li>
                    <li><a href="#">Career</a></li>
                </ul>
            </div>
            <div class="link-col">
                <h4>HELP</h4>
                <ul>
                    <li><a href="#">Customer Support</a></li>
                    <li><a href="#">Delivery Details</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="link-col">
                <h4>FAQ</h4>
                <ul>
                    <li><a href="#">Account</a></li>
                    <li><a href="#">Manage Deliveries</a></li>
                    <li><a href="#">Orders</a></li>
                    <li><a href="#">Payments</a></li>
                </ul>
            </div>
            <div class="link-col">
                <h4>RESOURCES</h4>
                <ul>
                    <li><a href="#">Free eBooks</a></li>
                    <li><a href="#">Development Tutorial</a></li>
                    <li><a href="#">How to - Blog</a></li>
                    <li><a href="#">Youtube Playlist</a></li>
                </ul>
            </div>
        </div>

        <hr class="footer-sep">
        
        <div class="footer-bottom">
            <p>Shop.co © 2000-2023, All Rights Reserved</p>
            <div class="payment-icons">
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" alt="Visa">
                <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
                <img src="https://upload.wikimedia.org/wikipedia/commons/3/31/Apple_Pay_logo.svg" alt="Apple Pay">
                <img src="https://upload.wikimedia.org/wikipedia/commons/f/f2/Google_Pay_Logo.svg" alt="Google Pay">
            </div>
        </div>
    </div>
</footer>