<template>
  <template v-if="type === 'popup'">
    <h3>{{ product.title }}</h3>
  </template>
  <template v-else-if="type === 'show'">
    <div class="shop-details-top-title">
      <h3>{{ product.title }}</h3>
    </div>
  </template>
  <template v-else-if="type === 'index'">
    <h5>
      <ProductUrlComponent :product="product">
        {{ product.title }}
      </ProductUrlComponent>
    </h5>
  </template>
  <template v-else-if="type === 'main'">
    <h5 class="product_name">
      <ProductUrlComponent :product="product">
        {{ product.title }}
      </ProductUrlComponent>
    </h5>
  </template>
  <template v-else-if="type === 'cart'">
    <td>
      <div class="thumb-box">
        <ProductUrlComponent :product="product"
                             :className="'thumb'"
        >
          <img :src="product.image_url" :alt="product.title">
        </ProductUrlComponent>
        <ProductUrlComponent :product="product"
                             :className="'title'"
        >
          <h5>{{ product.title }}</h5>
          <span class="sku">{{ product.sku }}</span>
        </ProductUrlComponent>
      </div>
    </td>
  </template>
  <template v-else-if="type === 'wishlist'">
    <td>
      <ProductUrlComponent :product="product">
        <h5>{{ product.title }}</h5>
        <span class="sku">{{ product.sku }}</span>
      </ProductUrlComponent>
    </td>
  </template>
  <template v-else-if="type === 'new'">
    <ProductUrlComponent :product="product">
      <h6>
        {{ product.title }} <span>{{ product.print_price }}</span>
      </h6>
    </ProductUrlComponent>
  </template>
  <template v-else-if="type === 'search'">
    <ProductUrlComponent :product="product"
                         @click="$emit('hide-products')"
    >
      <img :src="product.image_url"
           :alt="product.title"
           width="50px"
           height="50px"
      >
      <span class="m-2">{{ product.title }}</span>
    </ProductUrlComponent>
  </template>
  <template v-else-if="type === 'order'">
    <div>{{ product.title }}</div>
    <div class="sku">{{ product.sku }}</div>
  </template>
</template>

<script>
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'ProductTitleComponent',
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
.sku {
  font-size: 14px;
  color: var(--thm-gray);
}
</style>
