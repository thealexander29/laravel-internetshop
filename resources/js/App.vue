<template>
  <header class="header-default">
    <!-- Start Desktop Menu -->
    <div class="menubox">
      <div class="mobile-menu d-lg-none d-block ">
        <div class="mobile-menu__menu-top border-bottom-0">
          <div class="container ">
            <div class="row">
              <div class="menu-info d-flex justify-content-between align-items-center">
                <div class="menubar"> <span></span> <span></span> <span></span> </div>
                <router-link :to="{name: 'main.index'}" class="logo">
                  <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                </router-link>
                <CartButtonIndexComponent :type="'mobile'"></CartButtonIndexComponent>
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
              <router-link :to="{name: 'category.index'}"><span>Продукты</span></router-link>
            </li>
          </ul>
        </div>
      </div>
      <div class="main-menu d-lg-block d-none">
        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-4 text-start">
              <div class="left d-lg-block d-none ">
                <div class="search-box-holder">
                  <form action="#0">
                    <div class="form-group search-box menu"> <input type="text" class="form-control"
                                                                    placeholder="Search for products"> <span class="search-icon"> <i
                      class="flaticon-magnifying-glass"></i> </span> </div>
                  </form>
                </div>
              </div>
              <div class="right d-lg-none d-block">
                <ul class="main-menu__widge-box d-flex align-items-center ">
                  <li class="menubar"> <span></span> <span></span> <span></span> </li>
                </ul>
              </div>
            </div>
            <div class="col-4 text-center">
              <div class="middle">
                <router-link :to="{name: 'main.index'}" class="logo">
                  <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                </router-link>
              </div>
            </div>
            <div class="col-4 text-end">
              <div class="right d-flex align-items-center justify-content-end">
                <ul class="main-menu__widge-box d-flex align-items-center ">
                  <li class="d-lg-block d-none">
                    <router-link :to="{name: token ? 'personal.index' : 'auth.login'}">
                      <i class="flaticon-user"></i>
                    </router-link>
                  </li>
                  <li class="cartm">
                    <CartButtonIndexComponent :type="'desktop'"></CartButtonIndexComponent>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mega-menu-default mega-menu d-lg-block d-none">
        <div class="container position-relative">
          <div class="row">
            <nav>
              <ul class="page-dropdown-menu d-flex align-items-center justify-content-center">
                <li class="dropdown-list">
                  <router-link :to="{name: 'main.index'}"><span>Главная</span></router-link>
                </li>
                <li class="dropdown-list">
                  <router-link :to="{name: 'category.index'}"><span>Продукты</span></router-link>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>
    <div class="sticy-header">
      <div class="mobile-menu d-lg-none d-block ">
        <div class="mobile-menu__menu-top border-bottom-0">
          <div class="container ">
            <div class="row">
              <div class="menu-info d-flex justify-content-between align-items-center">
                <div class="menubar"> <span></span> <span></span> <span></span> </div>
                <router-link :to="{name: 'main.index'}" class="logo">
                  <img src="http://laravel-internetshop/assets/images/logo/logo.png" alt="">
                </router-link>
                <CartButtonIndexComponent :type="'mobile'"></CartButtonIndexComponent>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container position-relative  d-lg-block d-none ">
        <div class="d-flex align-items-center justify-content-between">
          <router-link :to="{name: 'main.index'}" class="logo me-2">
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
                      <router-link :to="{name: 'category.index'}"><span>Продукты</span></router-link>
                    </li>
                  </ul>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="side-cart-closer"></div>
    <div class="side-cart d-flex flex-column justify-content-between">
      <div class="top">
        <div class="content d-flex justify-content-between align-items-center">
          <h6 class="text-uppercase">Your Cart (03)</h6> <span class="cart-close text-uppercase">X</span>
        </div>
        <div class="cart_items">
          <div class="items d-flex justify-content-between align-items-center">
            <div class="left d-flex align-items-center"> <a href="shop-details-1.html"
                                                            class="thumb d-flex justify-content-between align-items-center"> <img
              src="http://laravel-internetshop/assets/images/shop/products-img1.jpg" alt=""> </a>
              <div class="text"> <a href="shop-details-1.html">
                <h6>Diamond Bracelet</h6>
              </a>
                <p>2 X <span>$350.00</span> </p>
              </div>
            </div>
            <div class="right">
              <div class="item-remove"> <i class="flaticon-cross"></i> </div>
            </div>
          </div>
          <div class="items d-flex justify-content-between align-items-center">
            <div class="left d-flex align-items-center"> <a href="shop-details-1.html"
                                                            class="thumb d-flex justify-content-between align-items-center"> <img
              src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt=""> </a>
              <div class="text"> <a href="shop-details-1.html">
                <h6>Blacked Neckles </h6>
              </a>
                <p>1 X <span>$150.00</span> </p>
              </div>
            </div>
            <div class="right">
              <div class="item-remove"> <i class="flaticon-cross"></i> </div>
            </div>
          </div>
          <div class="items d-flex justify-content-between align-items-center">
            <div class="left d-flex align-items-center"> <a href="shop-details-1.html"
                                                            class="thumb d-flex justify-content-between align-items-center"> <img
              src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt=""> </a>
              <div class="text"> <a href="shop-details-1.html">
                <h6>Diamond Ring </h6>
              </a>
                <p>1 X <span>$200.00</span> </p>
              </div>
            </div>
            <div class="right">
              <div class="item-remove"> <i class="flaticon-cross"></i> </div>
            </div>
          </div>
          <div class="items d-flex justify-content-between align-items-center">
            <div class="left d-flex align-items-center"> <a href="shop-details-2.html"
                                                            class="thumb d-flex justify-content-between align-items-center"> <img
              src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt=""> </a>
              <div class="text"> <a href="shop-details-1.html">
                <h6>Women Earring</h6>
              </a>
                <p>1 X <span>$150.00</span> </p>
              </div>
            </div>
            <div class="right">
              <div class="item-remove"> <i class="flaticon-cross"></i> </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bottom">
        <div class="total-ammount d-flex justify-content-between align-items-center">
          <h6 class="text-uppercase">Total:</h6>
          <h6 class="ammount text-uppercase">$850.00</h6>
        </div>
        <div class="button-box d-flex justify-content-between"> <a href="cart.html" class="btn_black"> View Cart
        </a> <a href="cart.html" class="button-2 btn_theme"> Chekout </a> </div>
      </div>
    </div>
    <div class="sidebar-content-closer"></div>
    <div class="sidebar-content">
      <div class="sidebar-widget-container">
        <div class="widget-heading d-flex justify-content-end align-content-center"> <span
          class="close-side-widget">X</span> </div>
        <div class="sidebar-textwidget">
          <div class="sidebar-info-contents">
            <div class="content-inner">
              <div class="logo">
                <router-link :to="{name: 'main.index'}">
                  <img src="http://laravel-internetshop/assets/images/logo/logo-2.png" alt="">
                </router-link>
              </div>
              <div class="content-box">
                <h4>About Us</h4>
                <div class="inner-text">
                  <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                    Ipsum has been the industry's standard dummy text ever since the 1500s, </p>
                </div>
              </div>
              <div class="form_inner">
                <h4>Support</h4>
                <form action="index.html" method="post">
                  <div class="form-group mt-4"> <input type="text" name="name" placeholder="Name"
                                                       required=""> </div>
                  <div class="form-group mt-4"> <input type="email" name="email" placeholder="Email"
                                                       required=""> </div>
                  <div class="form-group mt-4"> <textarea name="message"
                                                          placeholder="Message..."></textarea> </div>
                  <div class="form-group message-btn mt-4"> <button type="submit"
                                                                    class="btn--secondary"> <span class="txt">Submit Now</span> </button> </div>
                </form>
              </div>
              <div class="sidebar-contact-info">
                <h4>Contact Info</h4>
                <ul>
                  <li> <span class="flaticon-pin-1"></span> New York, United States </li>
                  <li> <span class="flaticon-telephone"></span> <a href="tel:+44203700001">+44 123 456
                    789</a> </li>
                  <li> <span class="flaticon-mail"></span> <a
                    href="mailto:info@example.com">info@example.com</a> </li>
                </ul>
              </div>
              <div class="thm-medio-boxx1">
                <ul class="social-box">
                  <li class="facebook"> <a href="https://www.facebook.com/" target="_blank"><i
                    class="flaticon-facebook-app-symbol"></i></a> </li>
                  <li class="twitter"> <a href="https://twitter.com/" target="_blank"><i
                    class="flaticon-twitter"></i></a> </li>
                  <li class="instagram"> <a href="https://www.instagram.com/" target="_blank"><i
                    class="flaticon-instagram"></i></a> </li>
                  <li class="youtube"> <a href="https://www.youtube.com/" target="_blank"><i
                    class="flaticon-youtube"></i></a> </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <router-view :key="$route.fullPath"></router-view>
  <footer class="footer-default">
    <div class="footer-default__shap_1 position-absolute "> <img src="http://laravel-internetshop/assets/images/shape/footer-shape-1.png"
                                                                 alt=""> </div>
    <!--Start Footer-->
    <div class="footer-default__main-footer position-relative">
      <div class="container">
        <div class="row">
          <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
            <div class="footer-default__single-box">
              <div class="company-info">
                <div class="footer-logo">
                  <router-link :to="{name: 'main.index'}">
                    <img src="http://laravel-internetshop/assets/images/logo/logo-2.png" alt="">
                  </router-link>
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
                <li><a href="login.html">Sign In</a></li>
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
                      <li><a href="https://twitter.com/" target="_blank"><i
                        class="flaticon-twitter"></i></a></li>
                      <li><a href="https://www.instagram.com/" target="_blank">
                        <i class="flaticon-instagram"></i></a></li>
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
            <p>© 2025 <router-link :to="{name: 'main.index'}">Магазинчик</router-link> Все права защищены.</p>
          </div>
          <div class="footer-payment wow fadeInUp animated">
            <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/payment_1.png" alt="payment"> </a>
            <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/payment_2.png" alt="payment"> </a>
            <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/payment_3.png" alt="payment"> </a>
            <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/payment_4.png" alt="payment"> </a>
          </div>

          <div class="footer-bottom-menu wow fadeInUp animated">
            <ul class="d-flex align-items-center">
              <li> <a href="contact.html">Sitemap</a> </li>
              <li> <a href="contact.html">Terms of Service</a> </li>
              <li> <a href="contact.html">Privacy Policy</a> </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>
<script>
import CartButtonIndexComponent from "@/components/Cart/Button/Index.vue";
export default {
  name: 'App',
  components: {CartButtonIndexComponent},
  data() {
    return {
      token: null,
    }
  },
  mounted() {
    this.getToken();
    $(document).trigger('changed');
  },
  updated() {
    this.getToken();
  },
  methods: {
    hasToken() {
      return this.getToken() !== null;
    },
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
    }
  }
}
</script>
<style>

</style>
