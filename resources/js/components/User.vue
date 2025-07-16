<template>
</template>

<script>
  export default {
    'name': 'user',
    methods: {
      getUser() {
        axios.get('/api/personal')
        .then( res => {
          console.log(res);
        })
        .catch(err => {
          console.log(err);
        })
      }
    }
  }
</script>

<style scoped>

</style>
