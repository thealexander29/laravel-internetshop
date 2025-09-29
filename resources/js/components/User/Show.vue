<template>
  <template v-if="userName">
    <h4><span>Добро пожаловать, {{ userName }}</span></h4>
    <h5 v-if="userBalance !== null">Ваш баланс: <span>{{ userBalance }}</span>.</h5>
    <h5>В личном кабинете Вы можете <span>посмотреть историю заказов</span> и <span>отредактировать данные пользователя</span>.</h5>
  </template>
</template>

<script>
  export default {
    'name': 'UserShowComponent',
    data() {
      return {
        userName: null,
        userBalance: null,
      }
    },
    mounted() {
      this.getUser();
    },
    methods: {
      getUser() {
        return axios.get('/api/personal')
        .then( res => {
          console.log(res);
          this.userName = res.data.data.name;
          this.userBalance = res.data.data.balance;
        });
      }
    }
  }
</script>

<style scoped>

</style>
