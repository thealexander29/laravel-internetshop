<template>
  <template v-if="user && ordersLoaded">
    <template v-if="orders && orders.length > 0">
      <h4>
        <span>Заказы пользователя {{ user.name }}</span>
      </h4>
      <div class="col-lg-11">
        <div class="accordion mt-30" id="orders-list">
          <template v-for="order in orders">
            <OrderShowComponent :order="order"
                                :response="responses[order.id] ?? null"
                                :activeOrderId="activeOrderId"
                                @pay-order="(orderId) => payOrder(orderId)"
                                @click-order="(orderId) => clickOrder(orderId)"
                                @cancel-order="(orderId) => cancelOrder(orderId)"
            ></OrderShowComponent>
          </template>
        </div>
      </div>
    </template>
    <template v-else>
      <h4>
        <span>У Вас пока нет заказов</span>
      </h4>
      <h5>
        Перейти в <router-link :to="{name: 'category.index'}"><span>каталог</span></router-link>
      </h5>
    </template>
  </template>
  <template v-else>
    <h4>
      <span>Загрузка...</span>
    </h4>
  </template>
</template>

<script>
import OrderShowComponent from "@/components/Order/Show.vue";

export default {
  name: 'OrderIndexComponent',
  components: {
    OrderShowComponent
  },
  props: [
    'user'
  ],
  data() {
    return {
      ordersLoaded: false,
      orders: null,
      responses: [],
      activeOrderId: null,
    }
  },
  mounted() {
    this.getOrders();
  },
  methods: {
    getOrders() {
      this.ordersLoaded = false;
      axios.get('/api/orders')
      .then( res => {
        console.log(res);
        this.orders = res.data.data;
      })
      .catch(err => {
        console.log(err.response);
      })
      .finally(v => {
        this.enableButtons();
        this.ordersLoaded = true;
        $(document).trigger('changed');
      });
    },
    payOrder(orderId) {
      this.setOrderStatus(orderId, 'pay');
    },
    clickOrder(orderId) {
      this.setOrderStatus(orderId, 'click');
    },
    cancelOrder(orderId) {
      this.setOrderStatus(orderId, 'cancel');
    },
    setOrderStatus(orderId, action) {
      this.disableButtons();
      axios.patch(`/api/orders/${orderId}/${action}`, {})
      .then( res => {
        console.log(res);
        this.responses[orderId] = res.data;
      })
      .catch(err => {
        console.log(err.response);
        this.responses[orderId] = err.response.data;
      })
      .finally(v => {
        this.activeOrderId = orderId;
        this.getOrders();
      });
    },
    enableButtons() {
      $('input[type=submit]').prop('disabled', false);
    },
    disableButtons() {
      $('input[type=submit]').prop('disabled', true);
    }
  }
}
</script>

<style scoped>

</style>
