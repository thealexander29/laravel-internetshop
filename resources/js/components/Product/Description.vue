<template>
  <template v-if="type === 'popup' || type === 'index'">
    <p class="text">{{ product.description }}</p>
  </template>
</template>

<script>
export default {
  name: 'ProductDescriptionComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
