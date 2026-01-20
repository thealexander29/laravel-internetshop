<template>
  <template v-if="user && subscriptions">
    <div class="mb-5">
      <h4>
        <span>Управление подпиской</span>
      </h4>
      <template v-for="(subscriptionTitle, subscriptionKey) in user.subscription_types">
        <h5>
          <span>{{ subscriptionTitle }}</span>:
          <template v-if="this.subscriptions[subscriptionKey]">
            <a @click.prevent="unsubscribe(this.subscriptions[subscriptionKey].code)"
               href=""
               class="subscribe-link"
            >
              Отписаться
            </a>
          </template>
          <template v-else>
            <a @click.prevent="subscribe(subscriptionKey)"
               href=""
               class="subscribe-link"
            >
              Подписаться
            </a>
          </template>
        </h5>
      </template>
    </div>
  </template>
</template>

<script>
  export default {
    name: 'UserSubscriptionsComponent',
    props: [
      'user'
    ],
    data() {
      return {
        subscriptions: this.user.subscriptions,
        errors: {},
      }
    },
    methods: {
      getSubscriptions() {
        axios.get('/api/personal')
        .then( res => {
          console.log(res);
          this.subscriptions = res.data.data.subscriptions;
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      },
      subscribe(type) {
        this.errors = {};
        axios.post('/api/subscriptions', {
          'email': this.user.email,
          'type': type,
        })
        .then( res => {
          console.log(res);
          this.getSubscriptions();
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        })
      },
      unsubscribe(code) {
        this.success = false;
        this.errors = {};
        axios.delete(`/api/subscriptions/${code}`)
        .then( res => {
          console.log(res);
          this.getSubscriptions();
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        })
      }
    }
  }
</script>

<style scoped>
.subscribe-link {
  color: var(--thm-base);
}
</style>
