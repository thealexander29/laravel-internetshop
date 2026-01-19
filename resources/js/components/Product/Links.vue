<template>
  <template v-if="type === 'index' || type === 'main'">
    <ul>
      <li>
        <WishlistButtonToggleProductComponent :product="product"
                                              :type="'links'"
        ></WishlistButtonToggleProductComponent>
      </li>
      <li>
        <a @click.prevent="$emit('change-product', product.sku)"
           href="#view-popup"
           class="popup_link"
        >
          <i class="flaticon-eye"></i>
        </a>
      </li>
    </ul>
  </template>
</template>

<script>
import WishlistButtonToggleProductComponent from "@/components/Wishlist/Button/ToggleProduct.vue";

export default {
  name: 'ProductLinksComponent',
  components: {
    WishlistButtonToggleProductComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
