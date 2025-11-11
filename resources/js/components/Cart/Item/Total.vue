<template>
  <td class="sub-total">
    <p class="total-price" v-if="cartItem.sub_total > cartItem.total">
      {{ cartItem.print_total }} <del>{{ cartItem.print_sub_total }}</del>
    </p>
    <p class="total-price" v-else>{{ cartItem.print_total }}</p>
  </td>
</template>

<script>
export default {
  name: 'CartItemTotalComponent',
  props: [
    'cartItem'
  ]
}
</script>

<style scoped>
.total-price {
  color: var(--thm-base);
  font-size: 16px;
  line-height: 28px;
  font-weight: 500;
  letter-spacing: 0.04em;
}
.total-price del {
  color: var(--thm-gray);
  font-weight: 300;
  font-size: 16px;
}
</style>
