<template>
  <li>
    <router-link :to="{name: routerLinkTo}">
      <i :class="`pe-2 ${isFirstLevel ? 'flaticon-home' : ''}`"></i>
      {{ title }}
    </router-link>
  </li>
  <li>
    <i class="flaticon-next"></i>
  </li>
</template>

<script>
export default {
  name: 'LayoutBreadcrumbParentComponent',
  props: [
    'routerLinkTo',
    'title',
    'isFirstLevel'
  ]
}
</script>

<style scoped>

</style>
