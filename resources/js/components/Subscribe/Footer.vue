<template>
  <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
    <div class="footer-default__single-box">
      <div class="footer-title">
        <h4>Подписка на новости</h4>
      </div>
      <div class="footer-newsletter">
        <p class="text">Введите Email адрес для подписки на новости</p>
        <form class="footer-default__subscrib-form">
          <div class="footer-input-box">
            <input type="email"
                   placeholder="Email адрес"
                   v-model="email"
            >
            <button type="submit"
                    class="subscribe_btn"
                    @click.prevent="subscribe"
            >Подписаться</button>
          </div>
          <template v-if="success">
            <span class="text-success">Вы успешно подписаны</span>
          </template>
          <ErrorIndexComponent :errors="errors.email"></ErrorIndexComponent>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'SubscribeFooterComponent',
  components: {
    ErrorIndexComponent,
  },
  data() {
    return {
      email: null,
      subscriptionType: 'news',
      success: false,
      errors: {},
    }
  },
  methods: {
    subscribe() {
      this.success = false;
      this.errors = {};
      axios.post('/api/subscriptions', {
        'email': this.email,
        'type': this.subscriptionType,
      })
      .then( res => {
        console.log(res);
        this.email = null;
        this.success = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
