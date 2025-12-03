<template>
  <div class="row">
    <template v-for="product in products">
      <ProductItemListComponent :product="product"
                                :type="type"
                                @change-product="(sku) => $emit('change-product', sku)"
      ></ProductItemListComponent>
    </template>
  </div>
</template>

<script>
import ProductItemListComponent from "@/components/Product/Item/List.vue";

export default {
  name: 'ProductItemsListComponent',
  components: {
    ProductItemListComponent
  },
  props: [
    'products',
    'type'
  ]
}
</script>

<style scoped>

</style>
