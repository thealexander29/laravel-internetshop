<template>
    <!-- header-default start -->
    <header class="header-style-3">
      <!-- Start Desktop Menu -->
      <div class="menubox">
        <div class="container-fluid">
          <div class="row d-lg-none d-block">
            <div class="mobile-menu ">
              <div class="mobile-menu__menu-top border-bottom-0">
                <div class="container">
                  <div class="row">
                    <div class="menu-info d-flex justify-content-between align-items-center">
                      <div class="menubar"> <span></span> <span></span> <span></span> </div>
                      <router-link :to="{name: 'main.index'}">
                        <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                      </router-link>
                      <div class="cart-holder">
                        <router-link v-if="cartCount > 0"
                                     :to="{name: 'cart.index'}"
                                     class="cart cart-icon position-relative"
                        >
                          <i class="flaticon-shopping-cart"></i>
                        </router-link>
                        <div v-else class="cart cart-icon position-relative"><i class="flaticon-shopping-cart"></i></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="menu-closer"></div>
              <div class="mobile-menu__sidebar-menu">
                <div class="menu-closer two"> <span> Close Menu</span> <span class="cross"><i
                    class="flaticon-cross"></i></span> </div>
                <div class="search-box-holder">
                  <form action="#0">
                    <div class="form-group search-box menu"> <input type="text" class="form-control"
                                                                    placeholder="Search for products"> <span class="search-icon"> <i
                        class="flaticon-magnifying-glass"></i> </span> </div>
                  </form>
                </div>
                <ul class="page-dropdown-menu">
                  <li class="dropdown-list">
                    <router-link :to="{name: 'main.index'}"><span>Главная</span></router-link>
                  </li>
                  <li class="dropdown-list">
                    <router-link :to="{name: 'product.index'}"><span>Продукты</span></router-link>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="d-lg-block d-none">
            <div class="row g-0 position-relative">
              <div class="col-lg-3 d-flex align-items-center justify-content-center border-rit ">
                <div class="logo">
                  <router-link :to="{name: 'main.index'}">
                    <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                  </router-link>
                </div>
              </div>
              <div class="col-lg-9 g-0 p-0">
                <div class="row g-0 holder">
                  <div class="col-12">
                    <div class="some-info">
                      <p class="d-flex align-items-center"> <span class="icon"> <i
                          class="flaticon-power"></i> </span> Welcome to Karte Online Shop</p>
                      <div class="right d-flex align-items-center ">
                        <div class="language currency"> <select>
                          <option>USD</option>
                          <option value="1">INR</option>
                          <option value="2">BDT</option>
                        </select> </div>
                        <div class="language two"> <select>
                          <option>ENGLISH </option>
                          <option value="1">GERMAN</option>
                          <option value="4">FRENCH</option>
                        </select> </div>
                        <router-link v-if="token" :to="{name: 'personal.index'}">Профиль</router-link>
                        <router-link v-else :to="{name: 'auth.login'}">Авторизоваться</router-link>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="border-one"> </div>
                <div class="row g-0 holder">
                  <div class="col-12">
                    <div class="mega-menu-default mega-menu d-lg-block d-none">
                      <div class=" d-flex align-items-center justify-content-between ">
                        <nav>
                          <ul class="page-dropdown-menu d-flex align-items-center justify-content-center">
                            <li class="dropdown-list">
                              <router-link :to="{name: 'main.index'}"><span>Главная</span></router-link>
                            </li>
                            <li class="dropdown-list">
                              <router-link :to="{name: 'product.index'}"><span>Продукты</span></router-link>
                            </li>
                          </ul>
                        </nav>
                        <div class="right d-flex align-items-center justify-content-end">
                          <ul class="main-menu__widge-box d-flex align-items-center ">
                            <li class="cartm">
                              <router-link v-if="cartCount > 0" :to="{name: 'cart.index'}" class="number cart-icon">
                                <i class="flaticon-shopping-cart"></i>
                                <span class="count">({{ cartCount }})</span>
                              </router-link>
                              <div v-else class="number cart-icon">
                                <i class="flaticon-shopping-cart"></i>
                              </div>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> <a href="shop-grid.html" class="offer-link"> Offer </a>
            </div>
          </div>
        </div>
      </div>




      <div class="sticy-header">
        <div class="mobile-menu d-lg-none d-block">
          <div class="mobile-menu__menu-top border-bottom-0">
            <div class="container">
              <div class="row">
                <div class="menu-info d-flex justify-content-between align-items-center">
                  <div class="menubar"> <span></span> <span></span> <span></span> </div>
                  <router-link :to="{name: 'main.index'}">
                    <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                  </router-link>
                  <div class="cart-holder">
                    <router-link v-if="cartCount > 0"
                                 :to="{name: 'cart.index'}"
                                 class="cart cart-icon position-relative"
                    >
                      <i class="flaticon-shopping-cart"></i>
                    </router-link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container position-relative d-lg-block d-none">
          <div class="d-flex align-items-center justify-content-between">
            <router-link :to="{name: 'main.index'}">
              <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
            </router-link>
            <div class="mega-menu-default mega-menu d-lg-block d-none">
              <div class="container ">
                <div class="row">
                  <nav>
                    <ul class="page-dropdown-menu d-flex align-items-center justify-content-center">
                      <li class="dropdown-list">
                        <router-link :to="{name: 'main.index'}"><span>Главная</span></router-link>
                      </li>
                      <li class="dropdown-list">
                        <router-link :to="{name: 'product.index'}"><span>Продукты</span></router-link>
                      </li>
                    </ul>
                  </nav>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <router-view :key="$route.fullPath"></router-view>

    <!--  Footer Three start -->
    <footer class="footer-default footer-3 ">
      <div class="footer-default__shap_1 position-absolute "> <img src="http://laravel-internetshop/assets/images/shape/footer-shape-1.png"
                                                                   alt=""> </div>
      <!--Start Footer-->
      <div class="footer-default__main-footer position-relative">
        <div class="container">
          <div class="row">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
              <div class="footer-default__single-box">
                <div class="company-info">
                  <div class="footer-title">
                    <h4> Office</h4>
                  </div>
                  <div class="text1">
                    <p>29 Holles Place, Dublin 2 D02 YY46</p>
                  </div>
                  <div class="text2">
                    <p>68 Jay Street, Suite 902 New Side <br> Brooklyn, NY 11201</p>
                  </div>
                  <div class="text3">
                    <p>New York, United States</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-2 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
              <div class="footer-default__single-box">
                <div class="footer-title">
                  <h4> Useful Links </h4>
                </div>
                <ul class="footer-links">
                  <li><a href="my-account.html">Account</a></li>
                  <li><a href="cart.html">View Cart</a></li>
                  <li><a href="wishlist.html">My WishList</a></li>
                  <li><a href="compare.html">Compare Products</a></li>
                </ul>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
              <div class="footer-default__single-box">
                <div class="footer-title">
                  <h4> Information </h4>
                </div>
                <ul class="footer-links">
                  <li><a href="about-us.html">About us</a></li>
                  <li><a href="contact.html">Contact Us </a></li>
                  <li><a href="faq.html">Faq</a></li>
                  <li><a href="blog.html">Latest Posts</a></li>
                  <li><a href="order-track.html">Order Track</a></li>
                </ul>
              </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
              <div class="footer-default__single-box">
                <div class="footer-title">
                  <h4> Newsletter </h4>
                </div>
                <div class="footer-newsletter">
                  <p class="text">Enter your email to receive our latest updates about our products &
                    promotions. </p>
                  <form action="#0" class="footer-default__subscrib-form">
                    <div class="footer-input-box"> <input type="email" placeholder="Email address"
                                                          name="email"> <button type="submit" class="subscribe_btn"> Subscribe
                    </button> </div>
                  </form>
                  <div class="newsletter-bottom d-flex align-items-center">
                    <div class="footer-title-box">
                      <p>Follow Us:</p>
                    </div>
                    <div class="footer__medio-boxx  medio-boxx  d-flex align-items-center">
                      <ul>
                        <li><a href="https://www.facebook.com/" target="_blank" class="active"><i
                            class="flaticon-facebook-app-symbol"></i></a></li>
                        <li><a href="https://www.youtube.com/" target="_blank"><i
                            class="flaticon-youtube"></i></a></li>
                        <li><a href="https://twitter.com/"><i class="flaticon-twitter"
                                                              target="_blank"></i></a></li>
                        <li><a href="https://www.instagram.com/"><i class="flaticon-instagram"
                                                                    target="_blank"></i></a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> <!-- footer-bottom Footer-->
      <div class="footer_bottom position-relative">
        <div class="container">
          <div class="footer_bottom_content">
            <div class="copyright wow fadeInUp animated">
              <p>© 2025 <router-link :to="{name: 'main.index'}">Магазинчик</router-link> All Rights Reserved.</p>
            </div>
            <div class="footer-payment wow fadeInUp animated">
              <a href="#0"> <img src="http://laravel-internetshop/assets/images/home-four/method-1.jpg" alt="payment"> </a>
              <a href="#0"> <img src="http://laravel-internetshop/assets/images/home-four/method-2.jpg" alt="payment"> </a>
              <a href="#0"> <img src="http://laravel-internetshop/assets/images/home-four/method-3.jpg" alt="payment"> </a>
              <a href="#0"> <img src="http://laravel-internetshop/assets/images/home-four/method-4.jpg" alt="payment"> </a>
            </div>
          </div>
        </div>
      </div>
    </footer>
</template>
<script>
import Cart from '@/components/Cart/cart.js';
export default {
  name: 'App',
  data() {
    return {
      token: null,
      cartCount: 0,
    }
  },
  mounted() {
    this.getToken();
    this.getCartCount();
    $(document).trigger('changed');
  },
  updated() {
    this.getToken();
    this.getCartCount();
  },
  methods: {
    getToken() {
      this.token = localStorage.getItem('access_token');
      return this.token;
    },
    setToken(token) {
      localStorage.setItem('access_token', token);
      this.token = token;
    },
    removeToken() {
      if (localStorage.getItem('access_token')) {
        localStorage.removeItem('access_token');
      }
      this.token = null;
    },
    getCartCount() {
      this.cartCount = Cart.getCount();
    }
  }
}
</script>
<style>

</style>
