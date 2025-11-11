<template>
  <td class="qty">
    <div class="qtySelector text-center">
      <span @click.prevent="minusProduct(cartItem.product)" class="decreaseQty"><i class="flaticon-minus"></i></span>
      <input type="number" class="qtyValue" :value="cartItem.quantity" min="1" :max="cartItem.product.count" />
      <span @click.prevent="plusProduct(cartItem.product)" class="increaseQty"> <i class="flaticon-plus"></i></span>
    </div>
  </td>
</template>

<script>
export default {
  name: 'CartItemQuantityComponent',
  props: [
    'cartItem'
  ],
  methods: {
    minusProduct(product) {
      this.$emit('minus-product', product);
    },
    plusProduct(product) {
      this.$emit('plus-product', product);
    }
  }
}
</script>

<style scoped>

</style>
