<template>
  <template v-if="user">
    <h4>
      <span>Добро пожаловать, {{ user.name }}</span>
    </h4>
    <template v-if="user.balance">
      <h5>Ваш баланс: <span>{{ user.balance }}</span>.</h5>
    </template>
    <h5>В личном кабинете Вы можете <span>посмотреть историю заказов</span> и <span>отредактировать данные пользователя</span>.</h5>
  </template>
</template>

<script>
  export default {
    name: 'UserShowComponent',
    props: [
      'user'
    ]
  }
</script>

<style scoped>

</style>
