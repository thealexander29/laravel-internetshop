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
      <router-link :to="{name: 'product.show', params: {id: product.id}}">
        {{ product.title }}
      </router-link>
    </h5>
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

</style>
