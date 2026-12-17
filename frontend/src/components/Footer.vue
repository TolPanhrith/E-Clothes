<template>
    <footer class="footer">
        <div class="footer-inner">

            <!-- Brand -->
            <div class="footer-brand">
                <div class="logo">
                    <span class="logo-mark">T</span>
                    <span class="logo-text">EN-12</span>
                </div>

                <p class="tagline">
                    Fashion that speaks before you do.
                </p>

                <div class="social">
                    <a href="#">
                        <Instagram :size="18" />
                    </a>
                    <a href="#">
                        <Twitter :size="18" />
                    </a>
                    <a href="#">
                        <Facebook :size="18" />
                    </a>
                </div>
            </div>

            <!-- Shop -->
            <div class="col">
                <h4>Shop</h4>
                <a href="#">Men's Clothing</a>
                <a href="#">Women's Clothing</a>
                <a href="#">Electronics</a>
                <a href="#">Jewelry</a>
            </div>

            <!-- Company -->
            <div class="col">
                <h4>Company</h4>
                <a href="#">About Us</a>
                <a href="#">Careers</a>
                <a href="#">Press</a>
                <a href="#">Contact</a>
            </div>

            <!-- Support -->
            <div class="col">
                <h4>Support</h4>
                <a href="#">FAQ</a>
                <a href="#">Returns</a>
                <a href="#">Shipping</a>
                <a href="#">Privacy</a>
            </div>

        </div>

        <div class="bottom">
            © {{ year }} TEN-12. All rights reserved.
        </div>
    </footer>
</template>

<script setup>
import { Instagram, Twitter, Facebook } from "lucide-vue-next";

const year = new Date().getFullYear();
</script>

<style scoped>
.footer {
    background: #0f0f14;
    color: #ddd;
    margin-top: auto;
    border-top: 1px solid #222;
}

/* Layout */
.footer-inner {
    max-width: 1200px;
    margin: auto;
    padding: 60px 20px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 40px;
}

/* Brand */
.footer-brand .logo {
    display: flex;
    align-items: center;
    gap: 8px;
}

.logo-mark {
    width: 34px;
    height: 34px;
    background: #f5c518;
    color: #000;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}

.logo-text {
    font-size: 18px;
    font-weight: 700;
    color: #f5c518;
}

.tagline {
    margin-top: 10px;
    font-size: 13px;
    color: #aaa;
    max-width: 200px;
}

/* Social */
.social {
    display: flex;
    gap: 10px;
    margin-top: 12px;
}

.social a {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #1a1a22;
    border-radius: 8px;
    color: #aaa;
    transition: 0.3s;
}

.social a:hover {
    background: #f5c518;
    color: #000;
    transform: translateY(-2px);
}

/* Columns */
.col h4 {
    font-size: 13px;
    text-transform: uppercase;
    margin-bottom: 14px;
    color: #888;
}

.col a {
    display: block;
    color: #bbb;
    text-decoration: none;
    font-size: 14px;
    margin-bottom: 10px;
    transition: 0.2s;
}

.col a:hover {
    color: #fff;
    padding-left: 4px;
}

/* Bottom */
.bottom {
    border-top: 1px solid #222;
    text-align: center;
    padding: 18px;
    font-size: 13px;
    color: #777;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-inner {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 500px) {
    .footer-inner {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .social {
        justify-content: center;
    }
}
</style>