<template>
  <template v-if="user">
    <h4><span>Добро пожаловать, {{ user.name }}</span></h4>
    <h5>В личном кабинете Вы можете <span>посмотреть историю заказов</span> и <span>отредактировать данные пользователя</span></h5>
  </template>
</template>

<script>
  export default {
    'name': 'UserShowComponent',
    data() {
      return {}
    },
    props: [
      'user'
    ]
  }
</script>

<style scoped>

</style>
