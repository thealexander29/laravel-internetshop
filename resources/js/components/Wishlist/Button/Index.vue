<template>
  <template v-if="type === 'desktop'">
    <router-link :to="{name: 'wishlist.index'}"
                 class="number"
    >
      <i class="flaticon-heart"></i>
    </router-link>
  </template>
  <template v-else-if="type === 'mobile'">
    <ul class="page-dropdown-menu">
      <li class="dropdown-list">
        <router-link :to="{name: 'wishlist.index'}"
                     class="number"
        >
          <span>Избранное</span>
        </router-link>
      </li>
    </ul>
  </template>
</template>

<script>
export default {
  name: 'WishlistButtonIndexComponent',
  props: [
    'type'
  ]
}
</script>

<style scoped>

</style>
