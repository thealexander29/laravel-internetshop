<template>
  <div class="products-grid-one">
    <div class="products-grid-one__product-image">
      <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
      <WishlistButtonToggleProductComponent :product="product"
                                            :type="'icon'"
      ></WishlistButtonToggleProductComponent>
      <ProductImageShowComponent :product="product" :type="type"></ProductImageShowComponent>
      <div class="products-grid__usefull-links">
        <ProductLinksComponent :product="product"
                               :type="type"
                               @change-product="(sku) => $emit('change-product', sku)"
        ></ProductLinksComponent>
      </div>
    </div>
    <div class="products-grid__content">
      <CartButtonAddProductComponent :product="product"
                                     :tagName="'a'"
                                     :aClassName="'products-grid__cart-btn btn--primary'"
      ></CartButtonAddProductComponent>
      <ProductReviewCountComponent :product="product" :type="type"></ProductReviewCountComponent>
      <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
      <div class="price d-flex align-content-center justify-content-center">
        <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
      </div>
    </div>
  </div>
</template>

<script>
import CartButtonAddProductComponent from "@/components/Cart/Button/AddProduct.vue";
import ProductBadgesComponent from "@/components/Product/Badges.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductLinksComponent from "@/components/Product/Links.vue";
import ProductReviewCountComponent from "@/components/ProductReview/Count.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import WishlistButtonToggleProductComponent from "@/components/Wishlist/Button/ToggleProduct.vue";

export default {
  name: 'ProductItemGridMainComponent',
  components: {
    CartButtonAddProductComponent,
    ProductBadgesComponent,
    ProductImageShowComponent,
    ProductLinksComponent,
    ProductReviewCountComponent,
    ProductPriceComponent,
    ProductTitleComponent,
    WishlistButtonToggleProductComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
