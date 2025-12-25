<template>
  <template v-if="orderProduct.discount > 0">
    <div class="sale">{{ orderProduct.total }}</div>
    <div><del>{{ orderProduct.sub_total }}</del></div>
  </template>
  <template v-else>
    <div>{{ orderProduct.total }}</div>
  </template>
</template>

<script>
export default {
  name: 'OrderProductTotalComponent',
  props: [
    'orderProduct'
  ]
}
</script>

<style scoped>

</style>
