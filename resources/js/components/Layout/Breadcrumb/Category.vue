<template>
  <li>
    <CategoryUrlComponent :category="category">
      <i class="pe-2"></i>
      {{ category.title }}
    </CategoryUrlComponent>
  </li>
  <li>
    <i class="flaticon-next"></i>
  </li>
</template>

<script>
import CategoryUrlComponent from "@/components/Category/Url.vue";

export default {
  name: 'LayoutBreadcrumbCategoryComponent',
  components: {
    CategoryUrlComponent
  },
  props: [
    'category'
  ]
}
</script>

<style scoped>

</style>
