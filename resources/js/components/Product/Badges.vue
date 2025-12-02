<template>
  <div>
    <template v-if="type === 'show'">
      <div class="ptag badges">
        <span v-if="product.sale" class="green">{{ product.print_sale }}</span>
        <span v-if="product.new" class="red">NEW</span>
        <span v-if="product.hit" class="yellow">HIT</span>
      </div>
    </template>
    <template v-else-if="type === 'index' || type === 'main'">
      <div class="products-grid-one__badge-box badges">
        <span v-if="product.sale" class="badge green">{{ product.print_sale }}</span>
        <span v-if="product.new" class="badge red">NEW</span>
        <span v-if="product.hit" class="badge yellow">HIT</span>
      </div>
    </template>
  </div>
</template>

<script>
export default {
  name: 'ProductBadgesComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>
.single-product-box.one .big-product .ptag.badges span {
  color: white;
}
.badges .red {
  background: red;
}
.badges .yellow {
  background: gold;
}
.badges .green {
  background: green;
}
</style>
