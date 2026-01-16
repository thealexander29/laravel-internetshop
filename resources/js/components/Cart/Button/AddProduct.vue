<template>
  <template v-if="product.count > 0">
    <template v-if="type === 'show' || type === 'popup'">
      <button @click.prevent="addToCart(false)"
              :class="`btn--primary ${type === 'show' ? 'style2' : ''}`"
              type="submit"
      >{{ this.buttonText }}</button>
    </template>
    <template v-else-if="type === 'index'">
      <a @click.prevent="addToCart()"
         href="#"
         class="addcart btn--primary style2"
      >{{ this.buttonText }}</a>
    </template>
    <template v-else-if="type === 'main'">
      <a @click.prevent="addToCart()"
         href="#"
         class="products-grid__cart-btn btn--primary"
      >{{ this.buttonText }}</a>
    </template>
  </template>
</template>

<script>
import Cart from '@/cart.js';

export default {
  name: 'CartButtonAddProductComponent',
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
