<template>
  <table class="wishlist-table">
    <thead class="wishlist-header">
    <tr>
      <th>Изображение</th>
      <th>Наименование</th>
      <th>Цена</th>
      <th>Наличие</th>
      <th>Корзина</th>
      <th>Действие</th>
    </tr>
    </thead>
    <tbody>
    <tr v-for="wishlistItem in wishlist">
      <ProductImageShowComponent :product="wishlistItem.product" :type="type"></ProductImageShowComponent>
      <ProductTitleComponent :product="wishlistItem.product" :type="type"></ProductTitleComponent>
      <ProductPriceComponent :product="wishlistItem.product" :type="type"></ProductPriceComponent>
      <ProductStockComponent :product="wishlistItem.product" :type="type"></ProductStockComponent>
      <ProductAddToCartComponent :product="wishlistItem.product" :type="type"></ProductAddToCartComponent>
      <WishlistButtonToggleProductComponent :product="wishlistItem.product"
                                            :type="'remove'"
      ></WishlistButtonToggleProductComponent>
    </tr>
    </tbody>
  </table>
</template>

<script>
import ProductAddToCartComponent from "@/components/Product/AddToCart.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductStockComponent from "@/components/Product/Stock.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import WishlistButtonToggleProductComponent from "@/components/Wishlist/Button/ToggleProduct.vue";

export default {
  name: 'WishlistIndexComponent',
  components: {
    ProductAddToCartComponent,
    ProductImageShowComponent,
    ProductPriceComponent,
    ProductStockComponent,
    ProductTitleComponent,
    WishlistButtonToggleProductComponent
  },
  props: [
    'wishlist',
    'wishlistComponent'
  ],
  data() {
    return {
      type: 'wishlist',
    }
  }
}
</script>

<style scoped>

</style>
