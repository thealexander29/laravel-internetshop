<template>
  <template v-if="type === 'wishlist'">
    <td>
      <div class="wishlist-thumb">
        <ProductUrlComponent :product="product">
          <img :src="product.image_url" :alt="product.title">
        </ProductUrlComponent>
      </div>
    </td>
  </template>
  <div v-else class="show_image">
    <template v-if="type === 'index'">
      <ProductUrlComponent :product="product"
                           :className="'d-block'"
      >
        <img :src="product.image_url"
             :alt="product.title"
             class="first-img"
        />
      </ProductUrlComponent>
    </template>
    <template v-else-if="type === 'main'">
      <ProductUrlComponent :product="product"
                           :className="'d-block products-grid__image_holder'"
      >
        <img :src="product.image_url"
             :alt="product.title"
             class="products-grid-one__hover-img now-main"
        >
      </ProductUrlComponent>
    </template>
    <template v-else-if="type === 'new_background'">
      <img :src="product.image_url" :alt="product.title">
    </template>
    <template v-else-if="type === 'new'">
      <ProductUrlComponent :product="product"
                           :className="'image d-block text-center'"
      >
        <img :src="product.image_url" :alt="product.title">
      </ProductUrlComponent>
    </template>
    <template v-else-if="type === 'order'">
      <img :src="product.image_url"
           :alt="product.title"
           width="60px"
           height="60px"
      >
    </template>
  </div>
</template>

<script>
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'ProductImageShowComponent',
  components: {
    ProductUrlComponent
  },
  props: [
    'product',
    'type'
  ]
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
