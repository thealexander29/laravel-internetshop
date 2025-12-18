<template>
  <template v-if="order">
    <h4><span>Заказ #{{ order.id }}</span></h4>
    <div class="message mb-3" v-if="response">
      <div :class="`${response.status === 'ok' ? 'text-success' : 'text-danger'}`">
        <strong>{{ response.message }}</strong>
      </div>
    </div>
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex p-3">
          <div class="me-3">
            <form method="post">
              <input type="submit" class="btn btn-secondary" value="Вернуться" @click.prevent="showOrderList()">
            </form>
          </div>
          <div class="me-3" v-if="order.can_pay">
            <form method="post">
              <input type="submit" class="btn btn-success" value="Оплатить" @click.prevent="payOrder(order.id)">
            </form>
          </div>
          <div class="me-3" v-if="order.can_click">
            <form method="post">
              <input type="submit" class="btn btn-warning" value="Доставить" @click.prevent="clickOrder(order.id)">
            </form>
          </div>
          <div class="me-3" v-if="order.can_cancel">
            <form method="post">
              <input type="submit" class="btn btn-danger" value="Отменить" @click.prevent="cancelOrder(order.id)">
            </form>
          </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
          <table class="table table-hover text-nowrap">
            <tbody>
            <tr>
              <td>ID заказа</td>
              <td><strong>{{ order.id }}</strong></td>
            </tr>
            <tr>
              <td>Дата создания</td>
              <td>{{ order.date_added }}</td>
            </tr>
            <tr>
              <td>Продукты</td>
              <td>
                <table class="table order-product">
                  <thead>
                  <tr>
                    <th scope="col">Название</th>
                    <th scope="col">Изображение</th>
                    <th scope="col">Цена</th>
                    <th scope="col">Количество</th>
                    <th scope="col">Итого</th>
                  </tr>
                  </thead>
                  <tbody>
                    <tr v-for="orderProduct in order.products">
                      <td>
                        <template v-if="orderProduct.product_active">
                          <router-link :to="{name: 'product.show', params: {sku: orderProduct.product_sku}}">
                            <div>{{ orderProduct.title }}</div>
                            <div class="sku">{{ orderProduct.sku }}</div>
                          </router-link>
                        </template>
                        <template v-else>
                          <div>{{ orderProduct.title }}</div>
                          <div class="sku">{{ orderProduct.sku }}</div>
                        </template>
                      </td>
                      <td>
                        <template v-if="orderProduct.product_active">
                          <router-link :to="{name: 'product.show', params: {sku: orderProduct.product_sku}}">
                            <img :src="orderProduct.image_url"
                                 :alt="orderProduct.title"
                                 width="60px"
                                 height="60px"
                            >
                          </router-link>
                        </template>
                        <template v-else>
                          <img :src="orderProduct.image_url"
                               :alt="orderProduct.title"
                               width="60px"
                               height="60px"
                          >
                        </template>
                      </td>
                      <td>
                        <template v-if="orderProduct.old_price">
                          <div class="sale">{{ orderProduct.price }}</div>
                          <div><del>{{ orderProduct.old_price }}</del></div>
                        </template>
                        <template v-else>
                          <div>{{ orderProduct.price }}</div>
                        </template>
                      </td>
                      <td>{{ orderProduct.quantity }}</td>
                      <td>
                        <template v-if="orderProduct.discount > 0">
                          <div class="sale">{{ orderProduct.total }}</div>
                          <div><del>{{ orderProduct.sub_total }}</del></div>
                        </template>
                        <template v-else>
                          <div>{{ orderProduct.total }}</div>
                        </template>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
            </tr>
            <tr>
              <td>Способ доставки</td>
              <td>{{ order.shipping_title }}</td>
            </tr>
            <tr>
              <td>Способ оплаты</td>
              <td>{{ order.payment_title }}</td>
            </tr>
            <tr>
              <td>Статус заказа</td>
              <td>{{ order.order_status }}</td>
            </tr>
            <tr>
              <td>Статус оплаты</td>
              <td>{{ order.payment_status }}</td>
            </tr>
            <tr>
              <td>Стоимость товаров</td>
              <td>{{ order.sub_total }}</td>
            </tr>
            <tr>
              <td>Размер скидки</td>
              <td>{{ order.discount }}</td>
            </tr>
            <tr>
              <td>Стоимость доставки</td>
              <td>{{ order.delivery }}</td>
            </tr>
            <tr>
              <td>Стоимость заказа</td>
              <td><strong>{{ order.total }}</strong></td>
            </tr>
            </tbody>
          </table>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
    </div>
  </template>
  <template v-else-if="orders && orders.length > 0">
    <h4><span>Заказы<template v-if="user"> пользователя {{ user.name }}</template></span></h4>
    <table class="table table-striped order-list">
      <thead>
        <tr>
          <th>ID заказа</th>
          <th>Дата создания</th>
          <th>Статус заказа</th>
          <th>Статус оплаты</th>
          <th>Стоимость заказа</th>
          <th>Действие</th>
        </tr>
      </thead>
      <tbody>
        <template v-for="order in orders">
          <tr>
            <th scope="row">{{ order.id }}</th>
            <td>{{ order.date_added }}</td>
            <td>{{ order.order_status }}</td>
            <td>{{ order.payment_status }}</td>
            <td><strong>{{ order.total_price }}</strong></td>
            <td>
              <div>
                <form method="post">
                  <input type="submit" class="btn btn-primary" value="Подробнее" @click.prevent="showOrder(order)">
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
    <h5>Перейти в <router-link :to="{name: 'category.index'}"><span>каталог</span></router-link></h5>
  </template>
</template>

<script>
export default {
  'name': 'OrderIndexComponent',
  data() {
    return {
      orders: [],
      order: null,
      response: null,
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
    showOrderList() {
      this.order = null;
    },
    showOrder(order) {
      this.response = null;
      this.order = order;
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
      const $buttons = $('input[type=submit]');
      $buttons.prop('disabled', true);
      axios.patch(`/api/orders/${orderId}/${action}`, {})
      .then( res => {
        console.log(res);
        this.response = res.data;
      })
      .catch(err => {
        console.log(err.response);
        this.response = err.response.data;
      })
      .finally(v => {
        this.getOrders();
        if (this.order !== null) {
          this.order = this.response.order;
        }
        $buttons.prop('disabled', false);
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
.order-product th, .order-product tr {
  border-width: 1px;
}
.order-product a {
  color: var(--thm-black);
}
.order-product .sku {
  color: var(--thm-gray);
}
.order-product .sale {
  color: var(--thm-base);
}
</style>
