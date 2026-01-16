<template>
  <div class="col-xl-4 col-lg-6 col-6">
    <div class="products-three-single w-100  mt-30">
      <div class="products-three-single-img">
        <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
        <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
        <WishlistButtonAddProductComponent :product="product"
                                           :type="'mobile'"
        ></WishlistButtonAddProductComponent>
        <CartButtonAddProductComponent :product="product"
                                       :type="type"
        ></CartButtonAddProductComponent>
        <div class="products-grid__usefull-links">
          <ProductLinksComponent :product="product"
                                 :type="type"
                                 @change-product="(sku) => $emit('change-product', sku)"
          ></ProductLinksComponent>
        </div>
      </div>
      <div class="products-three-single-content text-center">
        <ProductCategoryTitleComponent :product="product"
                                       :type="type"
        ></ProductCategoryTitleComponent>
        <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
        <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
      </div>
    </div>
  </div>
</template>

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import WishlistButtonAddProductComponent from "@/components/Wishlist/Button/AddProduct.vue";

export default {
  name: 'ProductItemGridIndexComponent',
  components: {
    CartButtonAddProductComponent,
    ProductBadgesComponent,
    ProductCategoryTitleComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductPriceComponent,
    ProductTitleComponent,
    WishlistButtonAddProductComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
