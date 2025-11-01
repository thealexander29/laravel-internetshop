<template>
  <main class="overflow-hidden ">
    <!--Start Breadcrumb Style2-->
    <section class="breadcrumb-area" style="background-image: url(http://laravel-internetshop/assets/images/inner-pages/breadcum-bg.png);">
      <div class="container">
        <div class="row">
          <div class="col-xl-12">
            <div class="breadcrumb-content text-center wow fadeInUp animated">
              <h2>Cart</h2>
              <div class="breadcrumb-menu">
                <ul>
                  <li><a href="index.html"><i class="flaticon-home pe-2"></i>Home</a></li>
                  <li> <i class="flaticon-next"></i> </li>
                  <li class="active">Cart</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Breadcrumb Style2-->
    <!--Start cart area-->
    <section class="cart-area pt-120 pb-120">
      <div class="container">
        <CartTitleComponent v-if="cartLoaded === false"
                            :title="loadText"
        ></CartTitleComponent>
        <template v-else-if="successOrder === false && cart">
          <CartIndexComponent :cart="cart"
                              :errors="errors"
                              @minus-product="(product) => minusProduct(product)"
                              @plus-product="(product) => plusProduct(product)"
                              @remove-product="(product) => removeProduct(product)"
          ></CartIndexComponent>
          <OrderCreateComponent v-if="orderLoaded && contactLoaded"
                                :cart="cart"
                                :cartComponent="cartComponent"
                                :shippings="shippings"
                                :payments="payments"
                                :shipping="shipping"
                                :payment="payment"
                                :totals="totals"
                                :contact="contact"
                                @set-shipping="(newShipping) => setShipping(newShipping)"
                                @set-payment="(newPayment) => setPayment(newPayment)"
                                @set-success-order="(newSuccessOrder) => setSuccessOrder(newSuccessOrder)"
                                @set-errors="(newErrors) => setErrors(newErrors)"
          ></OrderCreateComponent>
          <OrderTitleComponent v-else
                               :title="loadText"
          ></OrderTitleComponent>
        </template>
        <OrderSuccessComponent v-else-if="successOrder"></OrderSuccessComponent>
        <CartTitleComponent v-else
                            :title="emptyText"
        ></CartTitleComponent>
      </div>
    </section>
    <!--End cart area-->
  </main>
</template>

<script>
import Cart from "@/cart.js";
import CartIndexComponent from "@/components/Cart/Index.vue";
import CartTitleComponent from "@/components/Cart/Title.vue";
import OrderCreateComponent from "@/components/Order/Create.vue";
import OrderSuccessComponent from "@/components/Order/Success.vue";
import OrderTitleComponent from "@/components/Order/Title.vue";

export default {
  name: 'CartIndex',
  components: {
    CartIndexComponent,
    CartTitleComponent,
    OrderCreateComponent,
    OrderSuccessComponent,
    OrderTitleComponent
  },
  mounted() {
    $(document).trigger('changed');
    this.getCart();
    this.getUser();
  },
  data() {
    return {
      loadText: 'Загрузка...',
      emptyText: 'Корзина пуста',
      cartLoaded: false,
      orderLoaded: false,
      contactLoaded: false,
      cart: null,
      cartComponent: Cart,
      totals: {
        subtotal: 0,
        delivery: 0,
        total: 0,
      },
      shippings: null,
      payments: null,
      shipping: null,
      payment: null,
      contact: {
        user: null,
        needAddress: false,
      },
      successOrder: false,
      errors: {},
    }
  },
  methods: {
    getCart() {
      this.orderLoaded = false;
      Cart.getCount() > 0 ? this.loadCart() : this.clearCart();
    },
    loadCart() {
      axios.post('/api/cart', {
        'cart': Cart.getCart()
      })
      .then( res => {
        console.log(res.data.data);
        this.cart = res.data.data.cart ?? null;
        this.updateCart();
      });
    },
    clearCart() {
      this.cart = null;
      this.updateCart();
    },
    updateCart() {
      this.getShippings();
      this.updateSubtotal();
      this.cartLoaded = true;
    },
    minusProduct(product) {
      Cart.minusProduct(product);
      this.getCart();
    },
    plusProduct(product) {
      Cart.plusProduct(product);
      this.getCart();
    },
    removeProduct(product) {
      Cart.removeProduct(product);
      this.getCart();
    },
    getDefaultElement(elements) {
      let defaultElement = null;
      elements.forEach((element) => {
        if (element.is_valid && (element.is_default === true || defaultElement === null)) {
          defaultElement = element.id;
        }
      });
      return defaultElement;
    },
    getShippings() {
      axios.post('/api/shippings', {
        'cart': Cart.getCart()
      })
      .then( res => {
        console.log(res);
        this.shippings = res.data.data ?? [];
        this.shipping = this.getDefaultElement(this.shippings);
        this.updateShipping();
      });
    },
    getPayments() {
      axios.post('/api/payments', {
        'cart': Cart.getCart(),
        'shipping_id': this.shipping
      })
      .then( res => {
        console.log(res);
        this.payments = res.data.data ?? [];
        this.payment = this.getDefaultElement(this.payments);
        this.updatePayment();
      });
    },
    updateSubtotal() {
      this.totals.subtotal = 0;
      if (this.cart) {
        this.cart.forEach((cartItem) => {
          this.totals.subtotal += Number(cartItem.product.price) * Number(cartItem.quantity);
        });
      }
      this.getTotal();
    },
    setShipping(shipping) {
      this.shipping = shipping;
      this.updateShipping();
    },
    updateShipping() {
      this.totals.delivery = 0;
      if (this.shippings) {
        this.shippings.forEach((shipping) => {
          if (shipping.id === this.shipping) {
            this.totals.delivery = Number(shipping.cost);
            this.contact.needAddress = shipping.need_address;
          }
        });
      }
      this.getPayments();
      this.getTotal();
    },
    setPayment(payment) {
      this.payment = payment;
      this.updatePayment();
    },
    updatePayment() {
      this.getTotal();
      if (this.orderLoaded === false) {
        this.orderLoaded = true;
      }
    },
    getTotal() {
      this.totals.total = this.totals.subtotal + this.totals.delivery;
    },
    getUser() {
      axios.get('/api/personal')
      .then( res => {
        console.log(res);
        if (res.data.data === undefined) {
          return;
        }
        this.contact.user = res.data.data;
        this.contactLoaded = true;
      });
    },
    setSuccessOrder(successOrder) {
      Cart.clearCart();
      this.successOrder = successOrder;
    },
    setErrors(errors) {
      this.errors = errors;
    }
  }
}
</script>

<style scoped>

</style>
