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
      <router-link :to="routerLinkTo">
        {{ product.title }}
      </router-link>
    </h5>
  </template>
  <template v-else-if="type === 'main'">
    <h5 class="product_name">
      <router-link :to="routerLinkTo">
        {{ product.title }}
      </router-link>
    </h5>
  </template>
  <template v-else-if="type === 'cart'">
    <td>
      <div class="thumb-box">
        <router-link :to="routerLinkTo" class="thumb">
          <img :src="product.image_url" :alt="product.title">
        </router-link>
        <router-link :to="routerLinkTo" class="title">
          <h5>{{ product.title }}</h5>
          <span class="sku">{{ product.sku }}</span>
        </router-link>
      </div>
    </td>
  </template>
  <template v-else-if="type === 'new'">
    <router-link :to="routerLinkTo">
      <h6>{{ product.title }} <span>{{ product.print_price }}</span></h6>
    </router-link>
  </template>
  <template v-else-if="type === 'search'">
    <router-link :to="routerLinkTo"
                 @click="$emit('hide-products')"
    >
      <img :src="product.image_url"
           :alt="product.title"
           width="50px"
           height="50px"
      >
      <span class="m-2">{{ product.title }}</span>
    </router-link>
  </template>
</template>

<script>
export default {
  name: 'ProductTitleComponent',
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
.sku {
  font-size: 14px;
  color: var(--thm-gray);
}
</style>
