<template>
  <template v-if="type === 'desktop'">
    <router-link :to="{name: 'cart.index'}"
                 class="number cart-icon"
    >
      <i class="flaticon-shopping-cart"></i>
    </router-link>
  </template>
  <template v-else-if="type === 'mobile'">
    <div class="cart-holder">
      <router-link :to="{name: 'cart.index'}"
                   class="cart cart-icon position-relative"
      >
        <i class="flaticon-shopping-cart"></i>
      </router-link>
    </div>
  </template>
</template>

<script>
export default {
  name: 'CartButtonIndexComponent',
  props: [
    'type'
  ]
}
</script>

<style scoped>

</style>
