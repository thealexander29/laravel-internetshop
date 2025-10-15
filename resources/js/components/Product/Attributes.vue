<template>
  <template v-if="type === 'show'">
    <ul class="shop-details-top-info">
      <li><span>ID:</span> {{ product.id }}</li>
      <li v-if="product.sku"><span>SKU:</span> {{ product.sku }}</li>
    </ul>
  </template>
</template>

<script>
export default {
  name: 'ProductAttributesComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
