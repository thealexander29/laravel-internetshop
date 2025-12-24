<template>
  <div>
    <h5>Состав заказа</h5>
    <table class="table order-product">
      <thead>
      <tr>
        <th scope="col">Продукт</th>
        <th scope="col">Цена</th>
        <th scope="col">Кол-во</th>
        <th scope="col">Итого</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="orderProduct in order.products">
        <td>
          <template v-if="orderProduct.product_active">
            <router-link :to="{name: 'product.show', params: {sku: orderProduct.product_sku}}">
              <img :src="orderProduct.image_url"
                   :alt="orderProduct.title"
                   width="60px"
                   height="60px"
              >
              <div>{{ orderProduct.title }}</div>
              <div class="sku">{{ orderProduct.sku }}</div>
            </router-link>
          </template>
          <template v-else>
            <img :src="orderProduct.image_url"
                 :alt="orderProduct.title"
                 width="60px"
                 height="60px"
            >
            <div>{{ orderProduct.title }}</div>
            <div class="sku">{{ orderProduct.sku }}</div>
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
  </div>
</template>

<script>
export default {
  name: 'OrderShowProductsComponent',
  props: [
    'order'
  ]
}
</script>

<style scoped>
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
