<template>
  <div v-if="type === 'popup'"
       :id="`tabb${imageUrl}`"
       class="tab-item popup-product-image"
  >
    <div class="popup-product-single-image">
      <img :src="imageUrl" alt="" />
    </div>
  </div>
  <div v-else-if="type === 'show'">
    <div class="single-item">
      <img :src="imageUrl" alt="" style="max-width: 500px;">
      <ProductBadgesComponent :product="product" :type="type"></ProductBadgesComponent>
    </div>
  </div>
</template>

<script>
import ProductBadgesComponent from "@/components/Product/Badges.vue";

export default {
  name: 'ProductImageSliderComponent',
  components: {ProductBadgesComponent},
  props: [
    'product',
    'imageUrl',
    'type'
  ]
}
</script>

<style scoped>
.popup-product-single-image img {
  width: 300px;
  height: 300px;
}
.slick-slide img {
  width: 500px;
  height: 500px;
}
</style>
