<template>
  <template v-if="type === 'wishlist'">
    <td>
      <p v-if="product.count" class="instock">В наличии: {{ product.count }}</p>
      <p v-else>Нет в наличии</p>
    </td>
  </template>
</template>

<script>
export default {
  name: 'ProductStockComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
