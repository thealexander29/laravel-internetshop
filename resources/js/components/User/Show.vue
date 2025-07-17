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
      return {
        user: null,
      }
    },
    mounted() {
      this.getUser();
    },
    methods: {
      getUser() {
        this.getUserFromApi().then(result => this.user = result);
      },
      getUserFromApi() {
        const token = localStorage.getItem('access_token');
        return axios.get('/api/personal', {
          headers: {"Authorization" : `Bearer ${token}`}
        })
        .then( res => {
          console.log(res);
          return res.data.data;
        })
        .catch(err => {
          console.log(err.response);
        });
      }
    }
  }
</script>

<style scoped>

</style>
