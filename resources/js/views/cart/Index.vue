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
      <div class="container" v-if="cartLoaded === false">
        <h4>Загрузка...</h4>
      </div>
      <div class="container" v-else-if="successOrder === false && cart">
        <div class="row wow fadeInUp animated">
          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="cart-table-box">
              <div class="table-outer">
                <table class="cart-table">
                  <thead class="cart-header">
                    <tr>
                      <th class="">Наименование</th>
                      <th class="price">Цена</th>
                      <th>Количество</th>
                      <th>Итого</th>
                      <th class="hide-me"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="cartItem in cart">
                      <td>
                        <div class="thumb-box">
                          <router-link :to="{name: 'product.show', params: {id: cartItem.product.id}}" class="thumb">
                            <img :src="cartItem.product.image_url" :alt="cartItem.product.title">
                          </router-link>
                          <router-link :to="{name: 'product.show', params: {id: cartItem.product.id}}" class="title">
                            <h5>{{ cartItem.product.title }}</h5>
                          </router-link>
                        </div>
                      </td>
                      <td>{{ cartItem.product.price ? '$ ' + cartItem.product.price : '' }}</td>
                      <td class="qty">
                        <div class="qtySelector text-center">
                          <span @click.prevent="minusProduct(cartItem.product)" class="decreaseQty"><i class="flaticon-minus"></i> </span>
                          <input type="number" class="qtyValue" :value="cartItem.quantity" min="1" :max="cartItem.product.count" />
                          <span @click.prevent="plusProduct(cartItem.product)" class="increaseQty"> <i class="flaticon-plus"></i> </span>
                        </div>
                      </td>
                      <td class="sub-total">{{ cartItem.product.price ? '$ ' + cartItem.product.price * cartItem.quantity : '' }}</td>
                      <td>
                        <div @click.prevent="removeProduct(cartItem.product)" class="remove"> <i class="flaticon-cross"></i> </div>
                      </td>
                    </tr>
                    <tr v-if="errors.cart">
                      <td colspan="4">
                        <span class="invalid-feedback"
                              role="alert"
                              style="display: block;"
                        >
                          <strong v-for="error in errors.cart">{{ error }}</strong>
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="row pt-120">
          <div class="col-xl-6 col-lg-7 wow fadeInUp animated">
            <div class="cart-total-box">
              <div class="inner-title">
                <h3>Оформление заказа</h3>
              </div>
            </div>
          </div>
        </div>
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
                        <ul class="shop-select-option-box-1">
                          <template v-for="shippingMethod in shippings">
                            <li v-if="shippingMethod.is_valid">
                              <input class="form-check-input"
                                     type="radio"
                                     v-model="shipping"
                                     :value="shippingMethod.id"
                                     :id="`shipping_${shippingMethod.id}`"
                                     @change="updateDelivery()"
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
                      <td class="shipping-cost">{{ delivery ? '$ ' + delivery + '.00' : '$0.00' }}</td>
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
                        <ul class="shop-select-option-box-1">
                          <template v-for="paymentMethod in payments">
                            <li v-if="paymentMethod.is_valid">
                              <input class="form-check-input"
                                     type="radio"
                                     v-model="payment"
                                     :value="paymentMethod.id"
                                     :id="`payment_${paymentMethod.id}`"
                                     @change="updatePayment()"
                              >
                              <label class="form-check-label" :for="`payment_${paymentMethod.id}`">
                                {{ paymentMethod.title }}
                              </label>
                            </li>
                          </template>
                        </ul>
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
                    <input type="text" v-model="contact_name">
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
                    <input type="text" v-model="contact_surname">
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
                    <input type="text" v-model="contact_patronymic">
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
                    <input type="email" v-model="contact_email">
                    <span v-if="errors.contact_email"
                          class="invalid-feedback"
                          role="alert"
                          style="display: block;"
                    >
                      <strong v-for="error in errors.contact_email">{{ error }}</strong>
                    </span>
                  </div>
                </li>
                <li v-if="need_address">
                  <div class="left">
                    <p>Адрес:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_address">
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
              <ul class="cart-check-out-list">
                <li>
                  <div class="left">
                    <p>Стоимость заказа</p>
                  </div>
                  <div class="right">
                    <p>{{ subtotal ? '$ ' + subtotal + '.00' : '$0.00' }}</p>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Доставка</p>
                  </div>
                  <div class="right">
                    <p>{{ delivery ? '$ ' + delivery + '.00' : '$0.00' }}</p>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Итого за заказ</p>
                  </div>
                  <div class="right">
                    <p>{{ total ? '$ ' + total + '.00' : '$0.00' }}</p>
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
      <div class="container" v-else-if="successOrder">
        <h4>Заказ успешно оформлен!</h4>
        <h5>Перейти в <router-link :to="{name: 'product.index'}"><span class="link">каталог</span></router-link></h5>
      </div>
      <div class="container" v-else>
        <h4>Корзина пуста</h4>
      </div>
    </section>
    <!--End cart area-->
  </main>
</template>

<script>
import Cart from "@/cart.js";
export default {
  name: 'CartIndex',
  mounted() {
    $(document).trigger('changed');
    this.getCart();
    this.getUser();
  },
  data() {
    return {
      cartLoaded: false,
      cart: null,
      subtotal: 0,
      delivery: 0,
      total: 0,
      shippings: null,
      payments: null,
      shipping: null,
      payment: null,
      contact_name: null,
      contact_surname: null,
      contact_patronymic: null,
      contact_email: null,
      contact_address: null,
      need_address: false,
      errors: {},
      successOrder: false,
    }
  },
  methods: {
    getCart() {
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
      this.updateSubtotal();
      this.cartLoaded = true;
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
    getShippings() {
      axios.post('/api/shippings', {
        'cart': Cart.getCart()
      })
      .then( res => {
        console.log(res);
        this.shippings = res.data.data ?? [];
        let defaultShipping = null;
        let needDefaultShipping = true;
        this.shippings.forEach((shipping) => {
          if (shipping.is_valid && (shipping.is_default === true || defaultShipping === null)) {
            defaultShipping = shipping.id;
          }
        });
        if (needDefaultShipping) {
          this.shipping = defaultShipping;
        }
        this.updateDelivery();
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
        let defaultPayment = null;
        let needDefaultPayment = true;
        this.payments.forEach((payment) => {
          if (payment.is_valid && (payment.is_default === true || defaultPayment === null)) {
            defaultPayment = payment.id;
          }
        });
        if (needDefaultPayment) {
          this.payment = defaultPayment;
        }
        this.updatePayment();
      });
    },
    updateSubtotal() {
      this.subtotal = 0;
      if (this.cart) {
        this.cart.forEach((cartItem) => {
          this.subtotal += Number(cartItem.product.price) * Number(cartItem.quantity);
        });
      }
      this.getTotal();
    },
    updateDelivery() {
      this.delivery = 0;
      if (this.shippings) {
        this.shippings.forEach((shipping) => {
          if (shipping.id === this.shipping) {
            this.delivery = Number(shipping.cost);
            this.need_address = shipping.need_address;
          }
        });
      }
      this.getPayments();
      this.getTotal();
    },
    updatePayment() {
      this.getTotal();
    },
    getTotal() {
      this.total = this.subtotal + this.delivery;
    },
    getUser() {
      axios.get('/api/personal')
      .then( res => {
        console.log(res);
        if (res.data.data === undefined) {
          return;
        }
        const user = res.data.data;
        this.contact_name = user.name;
        this.contact_surname = user.surname;
        this.contact_patronymic = user.patronymic;
        this.contact_email = user.email;
        this.contact_address = user.address;
      });
    },
    storeOrder() {
      this.errors = {};
      axios.post('/api/orders', {
        'cart': Cart.getCart(),
        'shipping_id': this.shipping,
        'payment_id': this.payment,
        'contact_name': this.contact_name,
        'contact_surname': this.contact_surname,
        'contact_patronymic': this.contact_patronymic,
        'contact_email': this.contact_email,
        'contact_address': this.need_address ? this.contact_address : ''
      })
      .then( res => {
        console.log(res);
        Cart.clearCart();
        this.successOrder = true;
      })
      .catch(err => {
        console.log(err.response);
        this.errors = err.response.data.errors;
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
  span.link {
    color: var(--thm-base);
  }
  .cart-contact .left {
    width: 20%;
  }
  .cart-contact .right {
    width: 80%;
  }
</style>
