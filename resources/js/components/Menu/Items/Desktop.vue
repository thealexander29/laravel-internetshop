<template>
  <div class="main-menu d-lg-block d-none">
    <div class="container">
      <div class="row align-items-center justify-content-between">
        <div class="col-4 text-start">
          <div class="left d-lg-block d-none ">
            <ProductSearchComponent :type="type"></ProductSearchComponent>
          </div>
          <div class="right d-lg-none d-block">
            <ul class="main-menu__widge-box d-flex align-items-center">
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
            <LayoutLogoComponent :aClassName="'logo'"></LayoutLogoComponent>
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
              <li class="d-lg-block d-none">
                <WishlistButtonIndexComponent :type="type"></WishlistButtonIndexComponent>
              </li>
              <li class="cartm">
                <CartButtonIndexComponent :type="type"></CartButtonIndexComponent>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import CartButtonIndexComponent from "@/components/Cart/Button/Index.vue";
import LayoutLogoComponent from "@/components/Layout/Logo.vue";
import ProductSearchComponent from "@/components/Product/Search.vue";
import WishlistButtonIndexComponent from "@/components/Wishlist/Button/Index.vue";

export default {
  name: 'MenuItemsDesktopComponent',
  components: {
    CartButtonIndexComponent,
    LayoutLogoComponent,
    ProductSearchComponent,
    WishlistButtonIndexComponent
  },
  props: [
    'menus',
    'token'
  ],
  data() {
    return {
      type: 'desktop',
    }
  }
}
</script>

<style scoped>

</style>
