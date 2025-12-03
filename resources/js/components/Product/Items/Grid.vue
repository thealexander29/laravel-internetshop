<template>
  <div class="row">
    <template v-for="product in products">
      <ProductItemGridIndexComponent :product="product"
                                :type="type"
                                @change-product="(sku) => $emit('change-product', sku)"
      ></ProductItemGridIndexComponent>
    </template>
  </div>
</template>

<script>
import ProductItemGridIndexComponent from "@/components/Product/Item/GridIndex.vue";

export default {
  name: 'ProductItemsGridComponent',
  components: {
    ProductItemGridIndexComponent
  },
  props: [
    'products',
    'type'
  ]
}
</script>

<style scoped>

</style>
