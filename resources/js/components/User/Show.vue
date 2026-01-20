<template>
  <template v-if="user">
    <div class="mb-5">
      <h4>
        <span>Добро пожаловать, {{ user.name }}</span>
      </h4>
      <template v-if="user.balance">
        <h5>
          Ваш баланс: <span>{{ user.balance }}</span>.
        </h5>
      </template>
      <h5>
        В личном кабинете Вы можете <span>посмотреть историю заказов</span> и <span>отредактировать данные пользователя</span>.
      </h5>
    </div>
    <UserSubscriptionsComponent :user="user"></UserSubscriptionsComponent>
  </template>
</template>

<script>
  import UserSubscriptionsComponent from "@/components/User/Subscriptions.vue";

  export default {
    name: 'UserShowComponent',
    components: {
      UserSubscriptionsComponent
    },
    props: [
      'user'
    ]
  }
</script>

<style scoped>

</style>
