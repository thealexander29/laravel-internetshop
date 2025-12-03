<template>
  <div class="show_image">
    <template v-if="type === 'index'">
      <router-link :to="routerLinkTo" class="d-block">
        <img :src="product.image_url"
             :alt="product.title"
             class="first-img"
        />
      </router-link>
    </template>
    <template v-else-if="type === 'main'">
      <router-link :to="routerLinkTo" class="d-block products-grid__image_holder">
        <img :src="product.image_url"
             :alt="product.title"
             class="products-grid-one__hover-img now-main"
        >
      </router-link>
    </template>
    <template v-else-if="type === 'new_background'">
      <img :src="product.image_url" :alt="product.title">
    </template>
    <template v-else-if="type === 'new'">
      <router-link :to="routerLinkTo" class="image d-block text-center">
        <img :src="product.image_url" :alt="product.title">
      </router-link>
    </template>
  </div>
</template>

<script>
export default {
  name: 'ProductImageShowComponent',
  props: [
    'product',
    'type'
  ],
  data() {
    return {
      routerLinkTo: {name: 'product.show', params: {sku: this.product.sku}},
    }
  }
}
</script>

<style scoped>
.products-three-single-img .first-img,
.product-grid-two__img .first-img {
  position: relative;
}
.products-three-single-img img,
.product-grid-two img,
.products-grid__image_holder img {
  width: 300px;
  height: 300px;
}
.products-three-single:hover .first-img,
.product-grid-two:hover .first-img,
.products-grid__image_holder:hover img {
  opacity: 0.3;
  visibility: visible;
}
</style>
