<template>
  <div class="col-lg-6" v-if="type === 'popup'">
    <div class="quick-view__left-content">
      <div class="tabs">
        <div class="popup-product-thumb-box" v-if="product.product_images.length > 0">
          <ul>
            <ProductImageNavComponent :imageUrl="product.image_url"
                                      :type="type"
            ></ProductImageNavComponent>
            <template v-for="productImage in product.product_images">
              <ProductImageNavComponent :imageUrl="productImage.url"
                                        :type="type"
              ></ProductImageNavComponent>
            </template>
          </ul>
        </div>
        <div class="popup-product-main-image-box">
          <ProductImageSliderComponent :product="product"
                                       :imageUrl="product.image_url"
                                       :type="type"
          ></ProductImageSliderComponent>
          <template v-for="productImage in product.product_images">
            <ProductImageSliderComponent :product="product"
                                         :imageUrl="productImage.url"
                                         :type="type"
            ></ProductImageSliderComponent>
          </template>
          <template v-if="product.product_images.length > 0">
            <button class="prev">
              <i class="flaticon-back"></i>
            </button>
            <button class="next">
              <i class="flaticon-next"></i>
            </button>
          </template>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-6 col-lg-6 mt-30 wow fadeInUp animated" v-else-if="type === 'show'">
    <div class="single-product-box one">
      <div class="big-product single-product-one slider-for">
        <ProductImageSliderComponent :product="product"
                                     :imageUrl="product.image_url"
                                     :type="type"
        ></ProductImageSliderComponent>
        <template v-for="productImage in product.product_images">
          <ProductImageSliderComponent :product="product"
                                       :imageUrl="productImage.url"
                                       :type="type"
          ></ProductImageSliderComponent>
        </template>
      </div>
      <div class="navholder" v-if="product.product_images.length > 0">
        <div class="product-slicknav single-product-one-nav slider-nav">
          <ProductImageNavComponent :imageUrl="product.image_url"
                                    :type="type"
          ></ProductImageNavComponent>
          <template v-for="productImage in product.product_images">
            <ProductImageNavComponent :imageUrl="productImage.url"
                                      :type="type"
            ></ProductImageNavComponent>
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ProductImageSliderComponent from "@/components/Product/Image/Slider.vue";
import ProductImageNavComponent from "@/components/Product/Image/Nav.vue";

export default {
  name: 'ProductImageIndexComponent',
  components: {ProductImageSliderComponent, ProductImageNavComponent},
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
