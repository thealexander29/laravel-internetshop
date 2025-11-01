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
                <td>
                  <div class="thumb-box">
                    <router-link :to="{name: 'product.show', params: {id: cartItem.product.id}}" class="thumb">
                      <img :src="cartItem.product.image_url" :alt="cartItem.product.title">
                    </router-link>
                    <router-link :to="{name: 'product.show', params: {id: cartItem.product.id}}" class="title">
                      <h5>{{ cartItem.product.title }}</h5>
                    </router-link>
                  </div>
                </td>
                <td>{{ cartItem.product.price ? '$ ' + cartItem.product.price : '' }}</td>
                <td class="qty">
                  <div class="qtySelector text-center">
                    <span @click.prevent="minusProduct(cartItem.product)" class="decreaseQty"><i class="flaticon-minus"></i> </span>
                    <input type="number" class="qtyValue" :value="cartItem.quantity" min="1" :max="cartItem.product.count" />
                    <span @click.prevent="plusProduct(cartItem.product)" class="increaseQty"> <i class="flaticon-plus"></i> </span>
                  </div>
                </td>
                <td class="sub-total">{{ cartItem.product.price ? '$ ' + cartItem.product.price * cartItem.quantity : '' }}</td>
                <td>
                  <div @click.prevent="removeProduct(cartItem.product)" class="remove"> <i class="flaticon-cross"></i> </div>
                </td>
              </tr>
              <tr v-if="errors.cart">
                <td colspan="4">
                  <span class="invalid-feedback"
                        role="alert"
                        style="display: block;"
                  >
                    <strong v-for="error in errors.cart">{{ error }}</strong>
                  </span>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import CartTitleComponent from "@/components/Cart/Title.vue";

export default {
  name: 'CartIndexComponent',
  components: {
    CartTitleComponent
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
