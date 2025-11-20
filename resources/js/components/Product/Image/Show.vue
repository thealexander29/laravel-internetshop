<template>
  <template v-if="type === 'index'">
    <router-link :to="{name: 'product.show', params: {sku: product.sku}}" class="d-block">
      <img :src="product.image_url"
           class="first-img"
           alt=""
      />
    </router-link>
  </template>
</template>

<script>
export default {
  name: 'ProductImageShowComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>
.product-grid-two__img .first-img, .products-three-single-img .first-img {
  position: relative;
}
.products-three-single-img img, .product-grid-two img {
  width: 300px;
  height: 300px;
}
.product-grid-two:hover .first-img, .products-three-single:hover .first-img {
  opacity: 0.3;
  visibility: visible;
}
</style>
