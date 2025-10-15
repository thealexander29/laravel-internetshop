<template>
  <template v-if="type === 'popup'">
    <div class="add-product" v-if="product.count">
      <div class="button-group">
        <div class="qtySelector text-center">
          <span class="decreaseQty"><i class="flaticon-minus"></i></span>
          <input type="number" class="qtyValue" value="1" min="1" :max="product.count" />
          <span class="increaseQty"> <i class="flaticon-plus"></i></span>
        </div>
        <CartAddProductComponent :product="product" :type="type"></CartAddProductComponent>
      </div>
    </div>
  </template>
  <template v-else-if="type === 'show'">
    <div class="product-quantity">
      <div class="product-quantity-box d-flex align-items-center flex-wrap">
        <div class="qty mr-2" v-if="product.count">
          <div class="qtySelector text-center">
            <span class="decreaseQty"><i class="flaticon-minus"></i> </span>
            <input type="number" class="qtyValue" value="1" min="1" :max="product.count" />
            <span class="increaseQty"> <i class="flaticon-plus"></i> </span>
          </div>
        </div>
        <div v-if="product.count" class="product-quantity-check">
          <i class="flaticon-select"></i>
          <p>В наличии: {{ product.count }}</p>
        </div>
        <div v-else>
          <p>Нет в наличии</p>
        </div>
      </div>
    </div>
    <div class="shop-details-top-cart-box-btn" v-if="product.count">
      <CartAddProductComponent :product="product" :type="type"></CartAddProductComponent>
    </div>
  </template>
</template>

<script>
import CartAddProductComponent from "@/components/Cart/AddProduct.vue";

export default {
  name: 'ProductAddToCartComponent',
  components: {CartAddProductComponent},
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>
.shop-details-top-cart-box-btn, .product-quantity {
  margin: 20px 0;
}
</style>
