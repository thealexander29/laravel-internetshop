<template>
  <div class="accordion-item wow fadeInUp animated">
    <h2 class="accordion-header"
        :id="`heading${order.id}`"
    >
      <button class="accordion-button collapsed"
              type="button"
              data-bs-toggle="collapse"
              :data-bs-target="`#collapse${order.id}`"
              :aria-expanded="activeOrderId === order.id"
              :aria-controls="`collapse${order.id}`"
      >
        <OrderShowTitleComponent :order="order"></OrderShowTitleComponent>
      </button>
    </h2>
    <div :id="`collapse${order.id}`"
         :class="`accordion-collapse collapse ${activeOrderId === order.id ? 'show' : ''}`"
         :aria-labelledby="`heading${order.id}`"
         data-bs-parent="#orders-list"
    >
      <div class="accordion-body">
        <template v-if="response">
          <OrderShowResponseComponent :response="response"></OrderShowResponseComponent>
        </template>
        <OrderShowButtonsComponent :order="order"
                                   @pay-order="(orderId) => $emit('pay-order', orderId)"
                                   @click-order="(orderId) => $emit('click-order', orderId)"
                                   @cancel-order="(orderId) => $emit('cancel-order', orderId)"
        ></OrderShowButtonsComponent>
        <TableRowsComponent :rows="rows"
                            :tableClass="'table table-hover text-nowrap'"
        ></TableRowsComponent>
        <OrderProductIndexComponent :order="order"></OrderProductIndexComponent>
      </div>
    </div>
  </div>
</template>

<script>
import OrderProductIndexComponent from "@/components/Order/Product/Index.vue";
import OrderShowButtonsComponent from "@/components/Order/Show/Buttons.vue";
import OrderShowResponseComponent from "@/components/Order/Show/Response.vue";
import OrderShowTitleComponent from "@/components/Order/Show/Title.vue";
import TableRowsComponent from "@/components/Table/Rows.vue";

export default {
  name: 'OrderShowComponent',
  components: {
    OrderProductIndexComponent,
    OrderShowButtonsComponent,
    OrderShowResponseComponent,
    OrderShowTitleComponent,
    TableRowsComponent
  },
  props: [
    'order',
    'response',
    'activeOrderId'
  ],
  data() {
    return {
      rows: null,
    }
  },
  mounted() {
    this.fillRows();
  },
  methods: {
    fillRows() {
      this.rows = [
        {
          title: 'ID заказа',
          value: this.order.id,
          isStrongValue: true
        },
        {
          title: 'Дата создания',
          value: this.order.date_added
        },
        {
          title: 'Способ доставки',
          value: this.order.shipping_title
        },
        {
          title: 'Способ оплаты',
          value: this.order.payment_title
        },
        {
          title: 'Статус заказа',
          value: this.order.order_status
        },
        {
          title: 'Статус оплаты',
          value: this.order.payment_status
        },
        {
          title: 'Стоимость товаров',
          value: this.order.sub_total
        },
        {
          title: 'Размер скидки',
          value: this.order.discount
        },
        {
          title: 'Стоимость доставки',
          value: this.order.delivery
        },
        {
          title: 'Стоимость заказа',
          value: this.order.total,
          isStrongValue: true
        }
      ];
    }
  }
}
</script>

<style scoped>

</style>
