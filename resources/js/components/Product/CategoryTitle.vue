<template>
  <template v-if="type === 'index'">
    <span>{{ product.category?.title }}</span>
  </template>
</template>

<script>
export default {
  name: 'ProductCategoryTitleComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
