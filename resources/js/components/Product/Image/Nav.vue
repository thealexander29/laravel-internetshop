<template>
  <li class="tab-nav popup-product-thumb" v-if="type === 'popup'">
    <a :href="`#tabb${imageUrl}`"><img class="image_nav" :src="imageUrl" alt=""></a>
  </li>
  <div v-else-if="type === 'show'">
    <span class="single-item"><img class="image_nav" :src="imageUrl" alt=""></span>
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
img.image_nav {
  width: 100px;
  height: 100px;
}
</style>
