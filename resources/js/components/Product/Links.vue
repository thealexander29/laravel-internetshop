<template>
  <template v-if="type === 'index' || type === 'main'">
    <ul>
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
export default {
  name: 'ProductLinksComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
