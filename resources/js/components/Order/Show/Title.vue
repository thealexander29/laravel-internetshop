<template>
  <div>
    Заказ #{{ order.id }} - {{ order.order_status }}
  </div>
</template>

<script>
export default {
  name: 'OrderShowTitleComponent',
  props: [
    'order'
  ]
}
</script>

<style scoped>

</style>
