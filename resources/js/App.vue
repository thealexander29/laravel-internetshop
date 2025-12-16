<template>
  <header class="header-default">
    <!-- Start Desktop Menu -->
    <template v-if="menusLoaded">
      <div class="menubox">
        <MenuItemsMobileComponent :menus="menus" :withCatalogMenu="true"></MenuItemsMobileComponent>
        <MenuItemsDesktopComponent :menus="menus" :token="token"></MenuItemsDesktopComponent>
        <MenuItemsMegaComponent :menus="menus.catalog"
                                :positionClassName="'position-relative'"
        ></MenuItemsMegaComponent>
      </div>
      <div class="sticy-header">
        <MenuItemsMobileComponent :menus="menus"></MenuItemsMobileComponent>
        <div class="container position-relative  d-lg-block d-none">
          <div class="d-flex align-items-center justify-content-between">
            <LayoutLogoComponent :aClassName="'logo me-2'"></LayoutLogoComponent>
            <MenuItemsMegaComponent :menus="menus.catalog"></MenuItemsMegaComponent>
          </div>
        </div>
      </div>
    </template>
  </header>
  <router-view :key="$route.fullPath"></router-view>
  <footer class="footer-default">
    <!--Start Footer-->
    <div class="footer-default__main-footer position-relative">
      <div class="container">
        <div class="row">
          <LayoutCompanyComponent></LayoutCompanyComponent>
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
          <SubscribeFooterComponent></SubscribeFooterComponent>
        </div>
      </div>
    </div>
    <!-- footer-bottom Footer-->
    <LayoutCopyrightComponent></LayoutCopyrightComponent>
  </footer>
</template>

<script>
import CartButtonIndexComponent from "@/components/Cart/Button/Index.vue";
import LayoutCompanyComponent from "@/components/Layout/Company.vue";
import LayoutCopyrightComponent from "@/components/Layout/Copyright.vue";
import LayoutLogoComponent from "@/components/Layout/Logo.vue";
import MenuItemsDesktopComponent from "@/components/Menu/Items/Desktop.vue";
import MenuItemsFooterComponent from "@/components/Menu/Items/Footer.vue";
import MenuItemsMegaComponent from "@/components/Menu/Items/Mega.vue";
import MenuItemsMobileComponent from "@/components/Menu/Items/Mobile.vue";
import ProductSearchComponent from "@/components/Product/Search.vue";
import SubscribeFooterComponent from "@/components/Subscribe/Footer.vue";

export default {
  name: 'App',
  components: {
    CartButtonIndexComponent,
    LayoutCompanyComponent,
    LayoutCopyrightComponent,
    LayoutLogoComponent,
    MenuItemsDesktopComponent,
    MenuItemsFooterComponent,
    MenuItemsMegaComponent,
    MenuItemsMobileComponent,
    ProductSearchComponent,
    SubscribeFooterComponent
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
        this.getCatalogMenus();
      })
    },
    getCatalogMenus() {
      axios.post('/api/menus/catalog', {})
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
