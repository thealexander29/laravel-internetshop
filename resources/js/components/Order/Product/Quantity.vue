<template>
  <span>{{ orderProduct.quantity }}</span>
</template>

<script>
export default {
  name: 'OrderProductQuantityComponent',
  props: [
    'orderProduct'
  ]
}
</script>

<style scoped>

</style>
