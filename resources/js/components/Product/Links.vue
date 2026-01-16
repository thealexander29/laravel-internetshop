<template>
  <template v-if="type === 'index' || type === 'main'">
    <ul>
      <li>
        <WishlistButtonAddProductComponent :product="product"
                                           :type="'links'"
        ></WishlistButtonAddProductComponent>
      </li>
      <li>
        <a @click.prevent="$emit('change-product', product.sku)"
           href="#view-popup"
           class="popup_link"
        >
          <i class="flaticon-eye"></i>
          <span>Быстрый просмотр</span>
        </a>
      </li>
    </ul>
  </template>
</template>

<script>
import WishlistButtonAddProductComponent from "@/components/Wishlist/Button/AddProduct.vue";

export default {
  name: 'ProductLinksComponent',
  components: {
    WishlistButtonAddProductComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
