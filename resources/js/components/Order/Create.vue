<template>
  <div>
    <OrderTitleComponent :title="'Оформление заказа'"></OrderTitleComponent>
    <div class="row mt--30">
      <div class="col-xl-6 col-lg-7 wow fadeInUp animated">
        <div class="cart-total-box mt-30">
          <div class="table-outer">
            <table class="cart-table2">
              <thead class="cart-header clearfix">
              <tr>
                <th class="shipping-title" colspan="2"><h3>Доставка</h3></th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>Способ доставки</td>
                <td class="selact-box1">
                  <ul class="shop-select-option-box-1" v-if="shippings">
                    <template v-for="shippingMethod in shippings">
                      <li v-if="shippingMethod.is_valid">
                        <input class="form-check-input"
                               type="radio"
                               v-model="shippingModel"
                               :value="shippingMethod.id"
                               :id="`shipping_${shippingMethod.id}`"
                               @change.prevent="changeShipping()"
                        >
                        <label class="form-check-label" :for="`shipping_${shippingMethod.id}`">
                          {{ shippingMethod.title }}
                        </label>
                      </li>
                    </template>
                  </ul>
                  <span v-if="errors.shipping_id" class="invalid-feedback" role="alert" style="display: block;">
                    <strong v-for="error in errors.shipping_id">{{ error }}</strong>
                  </span>
                </td>
              </tr>
              <tr>
                <td class="shipping-cost">Стоимость доставки</td>
                <td class="shipping-cost">{{ totals.print.delivery }}</td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="cart-total-box mt-30">
          <div class="table-outer">
            <table class="cart-table2">
              <thead class="cart-header clearfix">
              <tr>
                <th class="payment-title" colspan="2"><h3>Оплата</h3></th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>Метод оплаты</td>
                <td class="selact-box1">
                  <ul class="shop-select-option-box-1" v-if="payments">
                    <template v-for="paymentMethod in payments">
                      <li v-if="paymentMethod.is_valid">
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
                  <span v-if="errors.payment_id" class="invalid-feedback" role="alert" style="display: block;">
                    <strong v-for="error in errors.payment_id">{{ error }}</strong>
                  </span>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-xl-6 col-lg-5 wow fadeInUp animated">
        <div class="cart-check-out cart-contact mt-30">
          <h3>Контактные данные</h3>
          <ul class="cart-check-out-list">
            <li>
              <div class="left">
                <p>Имя:</p>
              </div>
              <div class="right">
                <input type="text" v-model="contactName">
                <span v-if="errors.contact_name"
                      class="invalid-feedback"
                      role="alert"
                      style="display: block;"
                >
                  <strong v-for="error in errors.contact_name">{{ error }}</strong>
                </span>
              </div>
            </li>
            <li>
              <div class="left">
                <p>Фамилия:</p>
              </div>
              <div class="right">
                <input type="text" v-model="contactSurname">
                <span v-if="errors.contact_surname"
                      class="invalid-feedback"
                      role="alert"
                      style="display: block;"
                >
                  <strong v-for="error in errors.contact_surname">{{ error }}</strong>
                </span>
              </div>
            </li>
            <li>
              <div class="left">
                <p>Отчество:</p>
              </div>
              <div class="right">
                <input type="text" v-model="contactPatronymic">
                <span v-if="errors.contact_patronymic"
                      class="invalid-feedback"
                      role="alert"
                      style="display: block;"
                >
                  <strong v-for="error in errors.contact_patronymic">{{ error }}</strong>
                </span>
              </div>
            </li>
            <li>
              <div class="left">
                <p>Email:</p>
              </div>
              <div class="right">
                <input type="email" v-model="contactEmail">
                <span v-if="errors.contact_email"
                      class="invalid-feedback"
                      role="alert"
                      style="display: block;"
                >
                  <strong v-for="error in errors.contact_email">{{ error }}</strong>
                </span>
              </div>
            </li>
            <li v-if="contact.needAddress">
              <div class="left">
                <p>Адрес:</p>
              </div>
              <div class="right">
                <input type="text" v-model="contactAddress">
                <span v-if="errors.contact_address"
                      class="invalid-feedback"
                      role="alert"
                      style="display: block;"
                >
                  <strong v-for="error in errors.contact_address">{{ error }}</strong>
                </span>
              </div>
            </li>
            <li>
              <div class="left"></div>
              <div class="right"></div>
            </li>
          </ul>
        </div>
        <div class="cart-check-out mt-30">
          <h3>Итого</h3>
          <ul class="cart-check-out-list totals">
            <li>
              <div class="left">
                <p>Стоимость заказа</p>
              </div>
              <div class="right">
                <p>{{ totals.print.subtotal }}</p>
              </div>
            </li>
            <li v-if="totals.discount > 0">
              <div class="left">
                <p>Размер скидки</p>
              </div>
              <div class="right">
                <p class="discount">- {{ totals.print.discount }}</p>
              </div>
            </li>
            <li>
              <div class="left">
                <p>Стоимость доставки</p>
              </div>
              <div class="right">
                <p>{{ totals.print.delivery }}</p>
              </div>
            </li>
            <li>
              <div class="left">
                <p>Итого за заказ</p>
              </div>
              <div class="right">
                <p class="total">{{ totals.print.total }}</p>
              </div>
            </li>
            <li>
              <div class="left"></div>
              <div class="right">
                <button type="submit"
                        class="btn--primary style2"
                        @click.prevent="storeOrder()"
                >Оформить заказ</button>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import OrderTitleComponent from "@/components/Order/Title.vue";
export default {
  name: 'OrderCreateComponent',
  components: {
    OrderTitleComponent
  },
  props: [
    'cart',
    'cartComponent',
    'shippings',
    'payments',
    'shipping',
    'payment',
    'totals',
    'contact'
  ],
  data() {
    return {
      shippingModel: this.shipping,
      paymentModel: this.payment,
      contactName: this.contact.user.name,
      contactSurname: this.contact.user.surname,
      contactPatronymic: this.contact.user.patronymic,
      contactEmail: this.contact.user.email,
      contactAddress: this.contact.user.address,
      errors: {},
    }
  },
  methods: {
    changeShipping() {
      this.$emit('set-shipping', this.shippingModel);
    },
    changePayment() {
      this.$emit('set-payment', this.paymentModel);
    },
    storeOrder() {
      this.errors = {};
      this.$emit('set-errors', this.errors);
      axios.post('/api/orders', {
        'cart': this.cartComponent.getCart(),
        'shipping_id': this.shipping,
        'payment_id': this.payment,
        'contact_name': this.contactName,
        'contact_surname': this.contactSurname,
        'contact_patronymic': this.contactPatronymic,
        'contact_email': this.contactEmail,
        'contact_address': this.contact.needAddress ? this.contactAddress : ''
      })
      .then( res => {
        console.log(res);
        this.$emit('set-success-order', true);
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
        this.$emit('set-errors', this.errors);
      })
      .finally(v => {
        $(document).trigger('changed');
      });
    }
  }
}
</script>

<style scoped>
input {
  padding: 5px;
}
.shipping-title, .payment-title {
  padding-bottom: 17px;
}
.shipping-cost {
  padding-top: 20px;
  font-weight: bold;
}
.cart-contact .left {
  width: 20%;
}
.cart-contact .right {
  width: 80%;
}
.totals .discount {
  color: var(--thm-black);
  font-weight: 500;
}
.totals .total {
  color: var(--thm-base);
  font-weight: 700;
}
</style>
