<template>
  <template v-if="type === 'popup'">
    <div class="price">
      <h2 v-if="product.old_price">
        {{ product.print_price }} <del>{{ product.print_old_price }}</del>
      </h2>
      <h2 v-else>{{ product.print_price }}</h2>
      <h6 v-if="product.count">В наличии: {{ product.count }}</h6>
      <h6 v-else>Нет в наличии</h6>
    </div>
  </template>
  <template v-else-if="type === 'show'">
    <div class="shop-details-top-price-box">
      <h3 v-if="product.old_price">{{ product.print_price }} <del>{{ product.print_old_price }}</del></h3>
      <h3 v-else>{{ product.print_price }}</h3>
    </div>
  </template>
  <template v-else-if="type === 'index' || type === 'main'">
    <p v-if="product.old_price">{{ product.print_price }} <del>{{ product.print_old_price }}</del></p>
    <p v-else>{{ product.price ? '$ ' + product.price : '' }}</p>
  </template>
  <template v-else-if="type === 'cart'">
    <td>
      <span class="cart-price" v-if="product.old_price">
        {{ product.print_price }} <del>{{ product.print_old_price }}</del>
      </span>
      <span class="cart-price" v-else>{{ product.print_price }}</span>
    </td>
  </template>
  <template v-else-if="type === 'wishlist'">
    <td>
      <p class="price wishlist-price" v-if="product.old_price">
        {{ product.print_price }} <del>{{ product.print_old_price }}</del>
      </p>
      <p class="price wishlist-price" v-else>{{ product.print_price }}</p>
    </td>
  </template>
  <template v-else-if="type === 'order'">
    <template v-if="product.old_price">
      <div class="sale">{{ product.price }}</div>
      <div>
        <del>{{ product.old_price }}</del>
      </div>
    </template>
    <template v-else>
      <div>{{ product.price }}</div>
    </template>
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
.cart-price, .wishlist-price {
  color: var(--thm-base);
  font-size: 16px;
  line-height: 28px;
  font-weight: 500;
  letter-spacing: 0.04em;
}
.cart-price del, .wishlist-price del {
 color: var(--thm-gray);
  font-weight: 300;
 font-size: 16px;
}
</style>
