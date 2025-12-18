<template>
  <section class="unsubscribe-page">
    <template v-if="success">
      <span class="text-success">Вы успешно отписаны</span>
    </template>
    <ErrorIndexComponent :errors="errors.code"></ErrorIndexComponent>
  </section>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'SubscriptionDelete',
  components: {
    ErrorIndexComponent,
  },
  data() {
    return {
      code: this.$route.query.code ?? '',
      success: false,
      errors: {},
    }
  },
  mounted() {
    this.unsubscribe();
  },
  methods: {
    unsubscribe() {
      if (this.code.length === 0) {
        this.getEmptyCodeError();
        return;
      }
      this.success = false;
      this.errors = {};
      axios.delete(`/api/subscriptions/${this.code}`)
      .then( res => {
        console.log(res);
        this.success = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    },
    getEmptyCodeError() {
      this.success = false;
      this.errors = {
        'code': [
          'Неверный код'
        ]
      };
    }
  }
}
</script>

<style scoped>
.unsubscribe-page {
  padding: 20px;
}
</style>
