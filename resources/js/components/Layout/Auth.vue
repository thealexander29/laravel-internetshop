<template>
  <ul class="page-dropdown-menu">
    <li class="dropdown-list">
      <router-link v-if="token" :to="{name: 'personal.index'}">
        <span>Профиль</span>
      </router-link>
      <router-link v-else :to="{name: 'auth.login'}">
        <span>Авторизоваться</span>
      </router-link>
    </li>
  </ul>
</template>

<script>
export default {
  name: 'LayoutAuthComponent',
  props: [
    'token'
  ]
}
</script>

<style scoped>

</style>
