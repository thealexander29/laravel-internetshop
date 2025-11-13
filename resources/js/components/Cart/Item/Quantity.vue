<template>
  <td class="qty">
    <div class="qtySelector text-center">
      <span @click.prevent="minusProduct(cartItemModel.product)" class="decreaseQty">
        <i class="flaticon-minus"></i>
      </span>
      <input type="number"
             class="qtyValue"
             min="1"
             :max="cartItemModel.product.count"
             v-model="cartItemModel.quantity"
             @change.prevent="changeProductQuantity"
      >
      <span @click.prevent="plusProduct(cartItemModel.product)" class="increaseQty">
        <i class="flaticon-plus"></i>
      </span>
    </div>
  </td>
</template>

<script>
export default {
  name: 'CartItemQuantityComponent',
  props: [
    'cartItem'
  ],
  data() {
    return {
      cartItemModel: this.cartItem,
    }
  },
  methods: {
    minusProduct(product) {
      --this.cartItemModel.quantity;
      this.changeProductQuantity();
    },
    plusProduct(product) {
      ++this.cartItemModel.quantity;
      this.changeProductQuantity();
    },
    changeProductQuantity() {
      console.log();
      this.$emit('change-product-quantity', this.cartItemModel.product, this.cartItemModel.quantity);
    }
  }
}
</script>

<style scoped>

</style>
