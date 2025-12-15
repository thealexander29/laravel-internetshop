<template>
  <header class="header-default">
    <!-- Start Desktop Menu -->
    <div class="menubox">
      <div class="mobile-menu d-lg-none d-block ">
        <div class="mobile-menu__menu-top border-bottom-0">
          <div class="container ">
            <div class="row">
              <div class="menu-info d-flex justify-content-between align-items-center">
                <div class="menubar">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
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
          <div class="menu-closer two">
            <span>Свернуть меню</span>
            <span class="cross">
              <i class="flaticon-cross"></i>
            </span>
          </div>
          <ProductSearchComponent></ProductSearchComponent>
          <template v-if="menusLoaded">
            <MenuIndexComponent :menus="menus.catalog"
                                :ulClassName="'page-dropdown-menu'"
                                :liClassName="'dropdown-list'"
                                :ulChildClassName="'dropdown'"
            ></MenuIndexComponent>
          </template>
        </div>
      </div>
      <div class="main-menu d-lg-block d-none">
        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-4 text-start">
              <div class="left d-lg-block d-none ">
                <ProductSearchComponent></ProductSearchComponent>
              </div>
              <div class="right d-lg-none d-block">
                <ul class="main-menu__widge-box d-flex align-items-center ">
                  <li class="menubar">
                    <span></span>
                    <span></span>
                    <span></span>
                  </li>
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
      <template v-if="menusLoaded">
        <MenuItemsMegaComponent :menus="menus.catalog"
                                :positionClassName="'position-relative'"
        ></MenuItemsMegaComponent>
      </template>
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
          <template v-if="menusLoaded">
            <MenuItemsMegaComponent :menus="menus.catalog"></MenuItemsMegaComponent>
          </template>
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
          <template v-if="menusLoaded">
            <MenuItemsFooterComponent :menus="menus.footer_useful"
                                      :title="'Полезное'"
                                      :xlClassName="'col-xl-2'"
            ></MenuItemsFooterComponent>
            <MenuItemsFooterComponent :menus="menus.footer_information"
                                      :title="'Информация'"
                                      :xlClassName="'col-xl-3'"
            ></MenuItemsFooterComponent>
          </template>
          <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
            <div class="footer-default__single-box">
              <div class="footer-title">
                <h4> Newsletter </h4>
              </div>
              <div class="footer-newsletter">
                <p class="text">Enter your email to receive our latest updates about our products &
                  promotions.</p>
                <form action="#0" class="footer-default__subscrib-form">
                  <div class="footer-input-box">
                    <input type="email"
                           placeholder="Email address"
                           name="email"
                    >
                    <button type="submit" class="subscribe_btn">Subscribe</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- footer-bottom Footer-->
    <div class="footer_bottom position-relative">
      <div class="container">
        <div class="footer_bottom_content">
          <div class="copyright wow fadeInUp animated">
            <p>© 2025 <router-link :to="{name: 'main.index'}">Магазинчик</router-link> Все права защищены.</p>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<script>
import CartButtonIndexComponent from "@/components/Cart/Button/Index.vue";
import MenuIndexComponent from "@/components/Menu/Index.vue";
import MenuItemsFooterComponent from "@/components/Menu/Items/Footer.vue";
import MenuItemsMegaComponent from "@/components/Menu/Items/Mega.vue";
import ProductSearchComponent from "@/components/Product/Search.vue";

export default {
  name: 'App',
  components: {
    CartButtonIndexComponent,
    MenuIndexComponent,
    MenuItemsFooterComponent,
    MenuItemsMegaComponent,
    ProductSearchComponent
  },
  data() {
    return {
      menusLoaded: false,
      menus: {
        'catalog': [],
        'header': [],
        'footer_useful': [],
        'footer_information': [],
      },
      token: null,
    }
  },
  mounted() {
    this.getMenus();
    this.getToken();
    $(document).trigger('changed');
  },
  updated() {
    this.getToken();
  },
  methods: {
    getMenus() {
      axios.post('/api/menus', {
        'types': Object.keys(this.menus)
      })
      .then(res => {
        console.log(res);
        const menus = res.data.data ?? [];
        for (const key in menus) {
          const menu = menus[key];
          this.menus[menu.type].push(menu);
        }
        if (this.menusLoaded === false) {
          this.menusLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changedMenu');
      })
    },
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
