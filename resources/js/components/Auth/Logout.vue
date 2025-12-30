<template>
  <button @click.prevent="logout" class="nav-link">
    <span>Выйти</span>
  </button>
</template>

<script>
import router from "@/router";
import App from "@/App.vue";

export default {
  name: 'AuthLogoutComponent',
  components: {
    App,
  },
  methods: {
    logout() {
      axios.post('/api/auth/logout', {})
      .then( res => {
        console.log(res);
        App.methods.removeToken();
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
