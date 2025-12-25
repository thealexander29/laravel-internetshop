<template>
  <template v-if="type === 'index' || type === 'show'">
    <template v-if="product.category">
      <template v-if="product.category.active">
        <CategoryUrlComponent :category="product.category">
          <span>{{ product.category.title }}</span>
        </CategoryUrlComponent>
      </template>
      <template v-else>
        <span>{{ product.category.title }}</span>
      </template>
    </template>
  </template>
</template>

<script>
import CategoryUrlComponent from "@/components/Category/Url.vue";

export default {
  name: 'ProductCategoryTitleComponent',
  components: {
    CategoryUrlComponent
  },
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
