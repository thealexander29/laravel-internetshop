<template>
  <template v-if="product.count > 0">
    <button v-if="type === 'show' || type === 'popup'"
            @click.prevent="addToCart(false)"
            :class="`btn--primary ${type === 'show' ? 'style2' : ''}`"
            type="submit"
    >{{ this.buttonText }}</button>
    <a v-if="type === 'index'"
       @click.prevent="addToCart()"
       href="#"
       class="addcart btn--primary style2"
    >{{ this.buttonText }}</a>
  </template>
</template>

<script>
import Cart from '@/cart.js';
export default {
  name: 'AddProductComponent',
  props: [
    'product',
    'type'
  ],
  data() {
    return {
      buttonText: 'В корзину',
    }
  },
  mounted() {
    this.updateButtonText();
  },
  methods: {
    addToCart(isSingle = true) {
      this.setLoadButtonText();
      let quantity = isSingle ? 1 : this.getQuantity();
      if (Cart.hasInCart(this.product)) {
        Cart.plusProduct(this.product, quantity);
      } else {
        Cart.addProduct(this.product, quantity);
      }
      this.updateButtonText();
    },
    getQuantity() {
      let quantityElement = $('.qtyValue');
      const quantity = Number(quantityElement.val() ?? 1);
      quantityElement.val(1);
      return quantity;
    },
    setLoadButtonText() {
      this.buttonText = 'Загрузка...';
    },
    updateButtonText() {
      const productQuantity = Cart.getProductQuantity(this.product);
      this.buttonText = productQuantity > 0 ? 'В корзине: ' + productQuantity : 'В корзину';
    }
  }
}
</script>

<style scoped>

</style>
