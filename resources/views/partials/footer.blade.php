<footer class="site-footer">
    <div class="site-footer__inner">
        <div class="site-footer__col">
            <div class="navbar__logo navbar__logo--light"><span class="navbar__logo-badge">✏️</span> SchoolStash</div>
            <p>Making school life easier and more fun with the best stationery stash in Myanmar.</p>
            <div class="site-footer__social">
                <a href="#" aria-label="Facebook">📘</a>
                <a href="#" aria-label="Instagram">📷</a>
                <a href="#" aria-label="TikTok">🎵</a>
            </div>
        </div>
        <div class="site-footer__col">
            <h4>Shop</h4>
            <a href="{{ route('products.index') }}">New Arrivals</a>
            <a href="{{ route('products.index') }}">Best Sellers</a>
            <a href="{{ route('products.index') }}">Pens &amp; Pencils</a>
            <a href="{{ route('products.index') }}">Notebooks</a>
        </div>
        <div class="site-footer__col">
            <h4>Support</h4>
            <a href="#">Shipping Info</a>
            <a href="#">Returns</a>
            <a href="#">FAQs</a>
            <a href="#">Contact Us</a>
        </div>
        <div class="site-footer__col">
            <h4>Stay Updated ✨</h4>
            <p>Get 10% off your first order!</p>
            <form class="site-footer__newsletter">
                <input type="email" placeholder="Your email">
                <button type="submit">➤</button>
            </form>
        </div>
    </div>
    <div class="site-footer__bottom">
        &copy; {{ date('Y') }} SchoolStash. All rights reserved. Built for students, by stationery lovers.
    </div>
</footer>
