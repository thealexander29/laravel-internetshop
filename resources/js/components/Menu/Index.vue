<template>
  <ul :class="ulClassName ?? ''">
    <template v-for="menu in menus">
      <li :class="liClassName ?? ''">
        <a :href="menu.url">
          <span>{{ menu.title }}</span>
        </a>
      </li>
    </template>
  </ul>
</template>

<script>
export default {
  name: 'MenuIndexComponent',
  props: [
    'menus',
    'ulClassName',
    'liClassName'
  ]
}
</script>

<style scoped>

</style>
