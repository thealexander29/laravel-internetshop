<template>
  <template v-if="product.count > 0">
    <template v-if="tagName === 'button'">
      <button @click.prevent="addToCart(isSingle ?? true)"
              :class="buttonClassName ?? ''"
              type="submit"
      >{{ this.buttonText }}</button>
    </template>
    <template v-else-if="tagName === 'a'">
      <a @click.prevent="addToCart(isSingle ?? true)"
         href="#"
         :class="aClassName ?? ''"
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
    'tagName',
    'buttonClassName',
    'aClassName',
    'isSingle'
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
      const quantity = Number(quantityElement ? quantityElement.val() : 1);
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
