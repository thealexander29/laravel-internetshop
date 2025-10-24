<template>
  <template v-if="type === 'show'">
    <ul class="shop-details-top-category-tags">
      <li v-if="product.category">
        Категория: <span>{{ product.category.title }}</span>
      </li>
      <li v-if="product.tags.length > 0">
        Теги: <span><template v-for="tag in product.tags">{{ tag.title }}&nbsp;</template></span>
      </li>
    </ul>
  </template>
</template>

<script>
export default {
  name: 'ProductElementsComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
