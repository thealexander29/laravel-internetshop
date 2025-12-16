<template>
  <template v-if="menu.code">
    <router-link :to="{name: menu.entity + '.show', params: {code: menu.code}}">
      <slot />
    </router-link>
  </template>
  <template v-else>
    <a :href="menu.url">
      <slot />
    </a>
  </template>
</template>

<script>
export default {
  name: 'MenuUrlComponent',
  props: [
    'menu',
    'isChild'
  ]
}
</script>

<style scoped>

</style>
