<template>
  <div>
    <OrderTitleComponent :title="'Оформление заказа'"></OrderTitleComponent>
    <div class="row mt--30">
      <div class="col-xl-6 col-lg-7 wow fadeInUp animated">
        <OrderShippingComponent :shippings="shippings"
                                :shipping="shipping"
                                :totals="totals"
                                :errors="errors"
                                @set-shipping="(newShipping) => setShipping(newShipping)"
        ></OrderShippingComponent>
        <OrderPaymentComponent :payments="payments"
                               :payment="payment"
                               :shipping="shipping"
                               :errors="errors"
                               @set-payment="(newPayment) => setPayment(newPayment)"
        ></OrderPaymentComponent>
      </div>
      <div class="col-xl-6 col-lg-5 wow fadeInUp animated">
        <OrderContactComponent :contact="contact"
                               :needAddress="needAddress"
                               :errors="errors"
                               @set-contact="(newContact) => setContact(newContact)"
        ></OrderContactComponent>
        <OrderSubmitComponent :totals="totals"
                              @submit-order="storeOrder()"
        ></OrderSubmitComponent>
      </div>
    </div>
  </div>
</template>

<script>
import OrderContactComponent from "@/components/Order/Contact.vue";
import OrderPaymentComponent from "@/components/Order/Payment.vue";
import OrderShippingComponent from "@/components/Order/Shipping.vue";
import OrderSubmitComponent from "@/components/Order/Submit.vue";
import OrderTitleComponent from "@/components/Order/Title.vue";

export default {
  name: 'OrderCreateComponent',
  components: {
    OrderContactComponent,
    OrderPaymentComponent,
    OrderShippingComponent,
    OrderSubmitComponent,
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
    'user',
    'needAddress'
  ],
  data() {
    return {
      contact: {
        name: this.user.name,
        surname: this.user.surname,
        patronymic: this.user.patronymic,
        email: this.user.email,
        address: this.user.address,
      },
      errors: {},
    }
  },
  methods: {
    setShipping(shipping) {
      this.$emit('set-shipping', shipping);
    },
    setPayment(payment) {
      this.$emit('set-payment', payment);
    },
    setContact(contact) {
      this.contactModel = contact;
    },
    storeOrder() {
      this.errors = {};
      this.$emit('set-errors', this.errors);
      axios.post('/api/orders', {
        'cart': this.cartComponent.getCart(),
        'shipping_id': this.shipping,
        'payment_id': this.payment,
        'contact_name': this.contact.name,
        'contact_surname': this.contact.surname,
        'contact_patronymic': this.contact.patronymic,
        'contact_email': this.contact.email,
        'contact_address': this.needAddress ? this.contact.address : ''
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

</style>
