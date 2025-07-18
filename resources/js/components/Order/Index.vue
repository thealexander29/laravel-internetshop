<template>
  <template v-if="orders && orders.length > 0">
    <h4><span>Заказы<template v-if="user"> пользователя {{ user.name }}</template></span></h4>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Продукты</th>
          <th>Стоимость заказа</th>
          <th>Статус оплаты</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="order in orders">
          <th scope="row">{{ order.id }}</th>
          <td>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">Название</th>
                  <th scope="col">Цена</th>
                  <th scope="col">Количество</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="product in order.products">
                  <td>{{ product.id }}</td>
                  <td>{{ product.title }}</td>
                  <td>{{ product.price }}</td>
                  <td>{{ product.qty }}</td>
                </tr>
              </tbody>
            </table>
          </td>
          <td>{{ order.total_price }}</td>
          <td>{{ order.payment_status }}</td>
        </tr>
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
      const token = localStorage.getItem('access_token');
      axios.get('/api/orders', {
        headers: {"Authorization" : `Bearer ${token}`}
      })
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
    }
  }
}
</script>

<style scoped>

</style>
