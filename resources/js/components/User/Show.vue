<template>
  <template v-if="user_name">
    <h4><span>Добро пожаловать, {{ user_name }}</span></h4>
    <h5>В личном кабинете Вы можете <span>посмотреть историю заказов</span> и <span>отредактировать данные пользователя</span></h5>
  </template>
</template>

<script>
  export default {
    'name': 'UserShowComponent',
    data() {
      return {
        user_name: null,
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
          this.user_name = res.data.data.name;
        });
      }
    }
  }
</script>

<style scoped>

</style>
