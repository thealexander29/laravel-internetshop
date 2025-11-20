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
      <router-link :to="{name: 'product.show', params: {sku: product.sku}}">
        {{ product.title }}
      </router-link>
    </h5>
  </template>
  <template v-else-if="type === 'cart'">
    <td>
      <div class="thumb-box">
        <router-link :to="{name: 'product.show', params: {sku: product.sku}}" class="thumb">
          <img :src="product.image_url" :alt="product.title">
        </router-link>
        <router-link :to="{name: 'product.show', params: {sku: product.sku}}" class="title">
          <h5>{{ product.title }}</h5>
          <span class="sku">{{ product.sku }}</span>
        </router-link>
      </div>
    </td>
  </template>
</template>

<script>
export default {
  name: 'ProductTitleComponent',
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
