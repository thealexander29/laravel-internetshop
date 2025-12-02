<template>
  <div id="view-popup" class="product-gird__quick-view-popup mfp-hide">
    <div v-if="product" class="container">
      <div class="row justify-content-between align-items-center">
        <ProductImageIndexComponent :product="product" :type="type"></ProductImageIndexComponent>
        <div class="col-lg-6">
          <div class="popup-right-content">
            <ProductTitleComponent :product="product" :type="type"></ProductTitleComponent>
            <ProductReviewCountComponent :product="product" :type="type"></ProductReviewCountComponent>
            <ProductDescriptionComponent :product="product" :type="type"></ProductDescriptionComponent>
            <ProductPriceComponent :product="product" :type="type"></ProductPriceComponent>
            <ProductGroupIndexComponent :product="product"
                                        :type="type"
                                        @change-product="(sku) => $emit('change-popup-product', sku)"
            ></ProductGroupIndexComponent>
            <ProductAddToCartComponent :product="product" :type="type"></ProductAddToCartComponent>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ProductAddToCartComponent from "@/components/Product/AddToCart.vue";
import ProductDescriptionComponent from "@/components/Product/Description.vue";
import ProductGroupIndexComponent from "@/components/Product/Group/Index.vue";
import ProductImageIndexComponent from "@/components/Product/Image/Index.vue";
import ProductReviewCountComponent from "@/components/ProductReview/Count.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'ProductPopupComponent',
  components: {
    ProductAddToCartComponent,
    ProductDescriptionComponent,
    ProductGroupIndexComponent,
    ProductImageIndexComponent,
    ProductReviewCountComponent,
    ProductPriceComponent,
    ProductTitleComponent
  },
  props: [
    'product'
  ],
  data() {
    return {
      type: 'popup',
    }
  }
}
</script>

<style scoped>

</style>
