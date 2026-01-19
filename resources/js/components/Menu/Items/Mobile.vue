<template>
  <div class="mobile-menu d-lg-none d-block">
    <div class="mobile-menu__menu-top border-bottom-0">
      <div class="container ">
        <div class="row">
          <div class="menu-info d-flex justify-content-between align-items-center">
            <div class="menubar">
              <span></span>
              <span></span>
              <span></span>
            </div>
            <LayoutLogoComponent :aClassName="'logo'"></LayoutLogoComponent>
            <CartButtonIndexComponent :type="type"></CartButtonIndexComponent>
          </div>
        </div>
      </div>
    </div>
    <template v-if="withCatalogMenu ?? false">
      <div class="menu-closer"></div>
      <div class="mobile-menu__sidebar-menu">
        <div class="menu-closer two">
          <span>Свернуть меню</span>
          <span class="cross">
          <i class="flaticon-cross"></i>
        </span>
        </div>
        <ProductSearchComponent :type="type"></ProductSearchComponent>
        <LayoutAuthComponent :token="token"></LayoutAuthComponent>
        <WishlistButtonIndexComponent :type="type"></WishlistButtonIndexComponent>
        <MenuIndexComponent :menus="menus.catalog"
                            :ulClassName="'page-dropdown-menu'"
                            :liClassName="'dropdown-list'"
                            :ulChildClassName="'dropdown'"
                            :disableParent="true"
        ></MenuIndexComponent>
      </div>
    </template>
  </div>
</template>

<script>
import CartButtonIndexComponent from "@/components/Cart/Button/Index.vue";
import MenuIndexComponent from "@/components/Menu/Index.vue";
import LayoutAuthComponent from "@/components/Layout/Auth.vue";
import LayoutLogoComponent from "@/components/Layout/Logo.vue";
import ProductSearchComponent from "@/components/Product/Search.vue";
import WishlistButtonIndexComponent from "@/components/Wishlist/Button/Index.vue";

export default {
  name: 'MenuItemsMobileComponent',
  components: {
    CartButtonIndexComponent,
    MenuIndexComponent,
    LayoutAuthComponent,
    LayoutLogoComponent,
    ProductSearchComponent,
    WishlistButtonIndexComponent
  },
  props: [
    'menus',
    'withCatalogMenu',
    'token'
  ],
  data() {
    return {
      type: 'mobile',
    }
  }
}
</script>

<style scoped>

</style>
