<template>
  <template v-if="type === 'index' || type === 'show'">
    <template v-if="product.category">
      <template v-if="product.category.active">
        <router-link :to="{name: 'category.show', params: {code: product.category.code}}">
          <span>{{ product.category.title }}</span>
        </router-link>
      </template>
      <template v-else>
        <span>{{ product.category.title }}</span>
      </template>
    </template>
  </template>
</template>

<script>
export default {
  name: 'ProductCategoryTitleComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
<script setup lang="ts">
</script>
