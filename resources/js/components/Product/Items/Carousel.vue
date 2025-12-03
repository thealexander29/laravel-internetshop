<template>
  <div class="catagory-slider">
    <template v-for="product in products">
      <ProductItemGridMainComponent :product="product"
                                :type="type"
                                @change-product="(sku) => $emit('change-product', sku)"
      ></ProductItemGridMainComponent>
    </template>
  </div>
</template>

<script>
import ProductItemGridMainComponent from "@/components/Product/Item/GridMain.vue";

export default {
  name: 'ProductItemsCarouselComponent',
  components: {
    ProductItemGridMainComponent
  },
  props: [
    'products',
    'type'
  ]
}
</script>

<style scoped>

</style>
