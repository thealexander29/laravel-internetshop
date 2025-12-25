<template>
  <router-link :to="{name: 'product.show', params: {sku: product.sku}}"
               :class="`${className ?? ''}`"
  >
    <slot />
  </router-link>
</template>

<script>
export default {
  name: 'ProductUrlComponent',
  props: [
    'product',
    'className'
  ]
}
</script>

<style scoped>

</style>
