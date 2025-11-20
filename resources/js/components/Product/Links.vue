<template>
  <template v-if="type === 'index'">
    <ul>
      <li>
        <a @click.prevent="$emit('change-product', product.sku)"
           href="#popup"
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
