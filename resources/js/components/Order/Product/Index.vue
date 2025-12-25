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
          <template v-if="orderProduct.product.active">
            <ProductUrlComponent :product="orderProduct.product">
              <ProductImageShowComponent :product="orderProduct" :type="type"></ProductImageShowComponent>
              <ProductTitleComponent :product="orderProduct" :type="type"></ProductTitleComponent>
            </ProductUrlComponent>
          </template>
          <template v-else>
            <ProductImageShowComponent :product="orderProduct" :type="type"></ProductImageShowComponent>
            <ProductTitleComponent :product="orderProduct" :type="type"></ProductTitleComponent>
          </template>
        </td>
        <td>
          <ProductPriceComponent :product="orderProduct" :type="type"></ProductPriceComponent>
        </td>
        <td>
          <OrderProductQuantityComponent :orderProduct="orderProduct"></OrderProductQuantityComponent>
        </td>
        <td>
          <OrderProductTotalComponent :orderProduct="orderProduct"></OrderProductTotalComponent>
        </td>
      </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import OrderProductQuantityComponent from "@/components/Order/Product/Quantity.vue";
import OrderProductTotalComponent from "@/components/Order/Product/Total.vue";
import ProductImageShowComponent from "@/components/Product/Image/Show.vue";
import ProductPriceComponent from "@/components/Product/Price.vue";
import ProductTitleComponent from "@/components/Product/Title.vue";
import ProductUrlComponent from "@/components/Product/Url.vue";

export default {
  name: 'OrderProductIndexComponent',
  components: {
    OrderProductQuantityComponent,
    OrderProductTotalComponent,
    ProductImageShowComponent,
    ProductPriceComponent,
    ProductTitleComponent,
    ProductUrlComponent
  },
  props: [
    'order'
  ],
  data() {
    return {
      type: 'order',
    }
  }
}
</script>

<style>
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
