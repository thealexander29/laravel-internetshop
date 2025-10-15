<template>
  <div class="price" v-if="type === 'popup'">
    <h2 v-if="product.old_price">
      {{ product.print_price }} <del>{{ product.print_old_price }}</del>
    </h2>
    <h2 v-else>{{ product.print_price }}</h2>
    <h6 v-if="product.count">В наличии: {{ product.count }}</h6>
    <h6 v-else>Нет в наличии</h6>
  </div>
  <div class="shop-details-top-price-box" v-else-if="type === 'show'">
    <h3 v-if="product.old_price">{{ product.print_price }} <del>{{ product.print_old_price }}</del></h3>
    <h3 v-else>{{ product.print_price }}</h3>
  </div>
  <template v-else-if="type === 'index'">
    <p v-if="product.old_price">{{ product.print_price }} <del>{{ product.print_old_price }}</del></p>
    <p v-else>{{ product.price ? '$ ' + product.price : '' }}</p>
  </template>
</template>

<script>
export default {
  name: 'ProductPriceComponent',
  props: [
    'product',
    'type'
  ]
}
</script>

<style scoped>

</style>
