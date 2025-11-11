<template>
  <td>
    <div @click.prevent="removeProduct(cartItem.product)" class="remove"><i class="flaticon-cross"></i></div>
  </td>
</template>

<script>
export default {
  name: 'CartItemRemoveComponent',
  props: [
    'cartItem'
  ],
  methods: {
    removeProduct(product) {
      this.$emit('remove-product', product);
    }
  }
}
</script>

<style scoped>

</style>
