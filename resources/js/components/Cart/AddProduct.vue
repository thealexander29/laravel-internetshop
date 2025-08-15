<template>
  <button v-if="type === 'show' || type ==='popup'" @click.prevent="addToCart(product, false)"
          :class="`btn--primary ${type === 'show' ? 'style2' : ''}`"
          type="submit"
  >Add to Cart</button>
  <a v-if="type === 'list'" @click.prevent="addToCart(product)"
     href="#"
     class="addcart btn--primary style2"
  >Add To Cart</a>
</template>

<script>
import Cart from '@/components/Cart/cart.js';
export default {
  name: 'AddProductComponent',
  props: [
    'product',
    'type'
  ],
  methods: {
    addToCart(product, isSingle = true) {
      let quantity = isSingle ? 1 : this.getQuantity();
      if (Cart.hasInCart(product)) {
        Cart.plusProduct(product, quantity);
        return;
      }
      Cart.addProduct(product, quantity);
    },
    getQuantity() {
      let quantityElement = $('.qtyValue');
      const quantity = Number(quantityElement.val() ?? 1);
      quantityElement.val(1);
      return quantity;
    }
  }
}
</script>

<style scoped>

</style>
