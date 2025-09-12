<template>
  <template v-if="orders && orders.length > 0">
    <h4><span>Заказы<template v-if="user"> пользователя {{ user.name }}</template></span></h4>
    <table class="table table-striped order-list">
      <thead>
        <tr>
          <th>ID заказа</th>
          <th>Дата создания</th>
          <th>Продукты</th>
          <th>Информация о заказе</th>
          <th>Стоимость заказа</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <template v-for="order in orders">
          <tr>
            <th scope="row">{{ order.id }}</th>
            <td>
              <strong>{{ order.date_added }}</strong>
            </td>
            <td>
              <div v-for="product in order.products">
                <router-link :to="{name: 'product.show', params: {id: product.id}}" class="order-product">
                  <span>{{ product.title }} ({{ product.quantity }}): {{ product.total }}</span>
                </router-link>
              </div>
            </td>
            <td>
              <div>Способ доставки: <strong>{{ order.shipping_title }}</strong></div>
              <div>Способ оплаты: <strong>{{ order.payment_title }}</strong></div>
              <div>Статус заказа: <strong>{{ order.order_status }}</strong></div>
              <div>Статус оплаты: <strong>{{ order.payment_status }}</strong></div>
            </td>
            <td>
              <strong>{{ order.total_price }}</strong>
            </td>
            <td>
              <div class="mb-3" v-if="order.can_pay">
                <form method="post">
                  <input type="submit" class="btn btn-success" value="Оплатить" @click.prevent="payOrder(order.id)">
                </form>
              </div>
              <div class="mb-3" v-if="order.can_click">
                <form method="post">
                  <input type="submit" class="btn btn-warning" value="Доставить" @click.prevent="clickOrder(order.id)">
                </form>
              </div>
              <div class="mb-3" v-if="order.can_cancel">
                <form method="post">
                  <input type="submit" class="btn btn-danger" value="Отменить" @click.prevent="cancelOrder(order.id)">
                </form>
              </div>
            </td>
          </tr>
        </template>
      </tbody>
    </table>
  </template>
  <template v-else>
    <h4><span>У Вас пока нет заказов</span></h4>
    <h5>Перейти в <router-link :to="{name: 'product.index'}"><span>каталог</span></router-link></h5>
  </template>
</template>

<script>
export default {
  'name': 'OrderIndexComponent',
  data() {
    return {
      orders: [],
    }
  },
  props: [
    'user'
  ],
  mounted() {
    this.getOrders();
  },
  methods: {
    getOrders() {
      axios.get('/api/orders')
      .then( res => {
        console.log(res);
        this.orders = res.data.data;
      })
      .catch(err => {
        console.log(err.response);
      })
      .finally(v => {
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
      axios.patch(`/api/order/${orderId}/${action}`, {})
      .then( res => {
        console.log(res);
        const currentOrder = res.data.data;
        this.orders.forEach((order, index) => {
          if (order.id === currentOrder.id) {
            this.orders[index] = currentOrder;
          }
        });
      })
      .catch(err => {
        console.log(err.response);
      })
      .finally(v => {
        $(document).trigger('changed');
      });
    }
  }
}
</script>

<style scoped>
.order-list {
  text-align: center;
  vertical-align: middle;
}
.order-product {
  color: var(--thm-black);
}
</style>
