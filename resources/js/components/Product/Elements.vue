<template>
  <template v-if="type === 'show'">
    <ul class="shop-details-top-category-tags">
      <li v-if="product.category">
        Категория:
        <ProductCategoryTitleComponent :product="product"
                                       :type="type"
        ></ProductCategoryTitleComponent>
      </li>
      <li v-if="product.tags.length > 0">
        Теги: <span><template v-for="tag in product.tags">{{ tag.title }}&nbsp;</template></span>
      </li>
    </ul>
  </template>
</template>

<script>
import ProductCategoryTitleComponent from "@/components/Product/CategoryTitle.vue";

export default {
  name: 'ProductElementsComponent',
  components: {
    ProductCategoryTitleComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
