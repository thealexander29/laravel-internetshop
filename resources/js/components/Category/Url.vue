<template>
  <router-link :to="{name: 'category.show', params: {code: category.code}}"
               :class="`${className ?? ''}`"
  >
    <slot />
  </router-link>
</template>

<script>
export default {
  name: 'CategoryUrlComponent',
  props: [
    'category',
    'className'
  ]
}
</script>

<style scoped>

</style>
