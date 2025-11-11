<template>
  <div>
    <CartTitleComponent :title="'Корзина'"></CartTitleComponent>
    <div class="row wow fadeInUp animated">
      <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
        <div class="cart-table-box">
          <div class="table-outer">
            <table class="cart-table">
              <thead class="cart-header">
              <tr>
                <th class="">Наименование</th>
                <th class="price">Цена</th>
                <th>Количество</th>
                <th>Итого</th>
                <th class="hide-me"></th>
              </tr>
              </thead>
              <tbody>
              <tr v-for="cartItem in cart">
                <ProductTitleComponent :product="cartItem.product" :type="type"></ProductTitleComponent>
                <ProductPriceComponent :product="cartItem.product" :type="type"></ProductPriceComponent>
                <CartItemQuantityComponent :cartItem="cartItem"
                                           @minus-product="(product) => minusProduct(product)"
                                           @plus-product="(product) => plusProduct(product)"
                ></CartItemQuantityComponent>
                <CartItemTotalComponent :cartItem="cartItem"></CartItemTotalComponent>
                <CartItemRemoveComponent :cartItem="cartItem"
                                         @remove-product="(product) => removeProduct(product)"
                ></CartItemRemoveComponent>
              </tr>
              <CartErrorsComponent :errors="errors"></CartErrorsComponent>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import CartErrorsComponent from "@/components/Cart/Errors.vue";
import CartItemRemoveComponent from "@/components/Cart/Item/Remove.vue";
import CartItemTotalComponent from "@/components/Cart/Item/Total.vue";
import CartItemQuantityComponent from "@/components/Cart/Item/Quantity.vue";
import CartTitleComponent from "@/components/Cart/Title.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";

export default {
  name: 'CartIndexComponent',
  components: {
    CartErrorsComponent,
    CartItemRemoveComponent,
    CartItemTotalComponent,
    CartItemQuantityComponent,
    CartTitleComponent,
    ProductPriceComponent,
    ProductTitleComponent
  },
  props: [
    'cart',
    'errors'
  ],
  data() {
    return {
      type: 'cart',
    }
  },
  methods: {
    minusProduct(product) {
      this.$emit('minus-product', product);
    },
    plusProduct(product) {
      this.$emit('plus-product', product);
    },
    removeProduct(product) {
      this.$emit('remove-product', product);
    }
  }
}
</script>

<style scoped>
input {
  padding: 5px;
}
</style>
