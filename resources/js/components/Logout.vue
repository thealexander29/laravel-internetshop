<template>
  <button @click.prevent="logout" class="nav-link"><span>Выйти</span></button>
</template>

<script>
import router from "@/router";
export default {
  'name': 'LogoutComponent',
  methods: {
    logout() {
      const token = localStorage.getItem('access_token');
      axios.post('/api/logout', {}, {
        headers: {"Authorization" : `Bearer ${token}`}
      })
      .then( res => {
        console.log(res);
        if (localStorage.getItem('access_token')) {
          localStorage.removeItem('access_token');
        }
        router.push({'name': 'main.index'});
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
