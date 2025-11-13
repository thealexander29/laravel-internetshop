<template>
  <div class="cart-total-box mt-30">
    <div class="table-outer">
      <table class="cart-table2">
        <thead class="cart-header clearfix">
        <tr>
          <th class="payment-title" colspan="2">
            <h3>Оплата</h3>
          </th>
        </tr>
        </thead>
        <tbody>
        <tr>
          <td>Метод оплаты</td>
          <td class="selact-box1">
            <ul class="shop-select-option-box-1" v-if="payments">
              <template v-for="paymentMethod in payments">
                <li>
                  <input class="form-check-input"
                         type="radio"
                         v-model="paymentModel"
                         :value="paymentMethod.id"
                         :id="`payment_${paymentMethod.id}`"
                         @change.prevent="changePayment()"
                  >
                  <label class="form-check-label" :for="`payment_${paymentMethod.id}`">
                    {{ paymentMethod.title }}
                  </label>
                </li>
              </template>
            </ul>
            <div v-else-if="shipping === null">
              Выберите метод доставки
            </div>
            <div v-else>
              Нет доступных методов оплаты
            </div>
            <ErrorIndexComponent :errors="errors.payment_id"></ErrorIndexComponent>
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'OrderPaymentComponent',
  components: {
    ErrorIndexComponent
  },
  props: [
    'payments',
    'payment',
    'shipping',
    'errors'
  ],
  data() {
    return {
      paymentModel: this.payment,
    }
  },
  methods: {
    changePayment() {
      this.$emit('set-payment', this.paymentModel);
    },
  }
}
</script>

<style scoped>
input {
  padding: 5px;
}
.payment-title {
  padding-bottom: 17px;
}
</style>
