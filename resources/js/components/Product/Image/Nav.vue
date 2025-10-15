<template>
  <li class="tab-nav popup-product-thumb" v-if="type === 'popup'">
    <a :href="`#tabb${imageUrl}`"><img :src="imageUrl" alt="" /></a>
  </li>
  <div v-else-if="type === 'show'">
    <span class="single-item"><img :src="imageUrl" alt=""></span>
  </div>
</template>

<script>
export default {
  name: 'ProductImageNavComponent',
  props: [
    'imageUrl',
    'type'
  ]
}
</script>

<style scoped>

</style>
