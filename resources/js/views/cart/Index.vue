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
      <div class="container" v-if="successOrder === false && cartItems">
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
                  <tr v-for="cartItem in cartItems">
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
                <h3>Cart Totals</h3>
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
                    <th colspan="1" class="shipping-title">Shipping</th>
                    <th class="price">{{ delivery ? '$ ' + delivery + '.00' : '$0.00' }}</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr>
                    <td class="shipping"> Shipping </td>
                    <td class="selact-box1">
                      <ul class="shop-select-option-box-1">
                        <li>
                          <input type="checkbox" name="free_shipping" id="option_1" checked="">
                          <label for="option_1"><span></span>Free Shipping</label>
                        </li>
                        <li>
                          <input type="checkbox" name="flat_rate" id="option_2">
                          <label for="option_2"><span></span>Flat Rate</label>
                        </li>
                        <li>
                          <input type="checkbox" name="local_pickup" id="option_3">
                          <label for="option_3"><span></span>Local Pickup</label>
                        </li>
                      </ul>
                      <div class="inner-text">
                        <p>Shipping options will be updated during checkout</p>
                      </div>
                      <h4>Calculate Shipping</h4>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <h4 class="total">Total</h4>
                    </td>
                    <td class="subtotal">{{ delivery ? '$ ' + delivery + '.00' : '$0.00' }}</td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-lg-5 wow fadeInUp animated">
            <div class="cart-check-out mt-30">
              <h3>Check Out</h3>
              <ul class="cart-check-out-list">
                <li>
                  <div class="left">
                    <p>Subtotal</p>
                  </div>
                  <div class="right">
                    <p>{{ subtotal ? '$ ' + subtotal + '.00' : '$0.00' }}</p>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Shipping</p>
                  </div>
                  <div class="right">
                    <p>{{ delivery ? '$ ' + delivery + '.00' : '$0.00' }}</p>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Total Price:</p>
                  </div>
                  <div class="right">
                    <p>{{ total ? '$ ' + total + '.00' : '$0.00' }}</p>
                  </div>
                </li>
              </ul>
            </div>
            <div class="cart-check-out cart-contact mt-30">
              <h3>Контактные данные</h3>
              <ul class="cart-check-out-list">
                <li>
                  <div class="left">
                    <p>Имя:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_name">
                    <span v-if="errors.name" class="invalid-feedback" role="alert" style="display: block;">
                      <strong v-for="error in errors.name">{{ error }}</strong>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Фамилия:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_surname">
                    <span v-if="errors.surname" class="invalid-feedback" role="alert" style="display: block;">
                      <strong v-for="error in errors.surname">{{ error }}</strong>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Отчество:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_patronymic">
                    <span v-if="errors.patronymic" class="invalid-feedback" role="alert" style="display: block;">
                      <strong v-for="error in errors.patronymic">{{ error }}</strong>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Email:</p>
                  </div>
                  <div class="right">
                    <input type="email" v-model="contact_email">
                    <span v-if="errors.email" class="invalid-feedback" role="alert" style="display: block;">
                      <strong v-for="error in errors.email">{{ error }}</strong>
                    </span>
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Адрес:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_address">
                    <span v-if="errors.address" class="invalid-feedback" role="alert" style="display: block;">
                      <strong v-for="error in errors.address">{{ error }}</strong>
                    </span>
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
    this.getCartItems();
    this.getUser();
  },
  data() {
    return {
      cartItems: null,
      subtotal: 0,
      delivery: 0,
      total: 0,
      contact_name: null,
      contact_surname: null,
      contact_patronymic: null,
      contact_email: null,
      contact_address: null,
      errors: {},
      successOrder: false,
    }
  },
  methods: {
    getCartItems() {
      Cart.getCount() > 0 ? this.loadCartItems() : this.clearCartItems();
    },
    loadCartItems() {
      axios.post('/api/cart', {
        'items': Cart.getCart()
      })
      .then( res => {
        console.log(res.data.data);
        this.cartItems = res.data.data.items;
        this.getTotal();
      });
    },
    clearCartItems() {
      this.cartItems = null;
      this.getTotal();
    },
    minusProduct(product) {
      Cart.minusProduct(product);
      this.updateCart();
    },
    plusProduct(product) {
      Cart.plusProduct(product);
      this.updateCart();
    },
    removeProduct(product) {
      Cart.removeProduct(product);
      this.updateCart();
    },
    updateCart() {
      this.getCartItems();
      this.getTotal();
    },
    getSubtotal() {
      this.subtotal = 0;
      if (this.cartItems) {
        this.cartItems.forEach((cartItem) => {
          this.subtotal += Number(cartItem.product.price) * Number(cartItem.quantity);
        });
      }
    },
    getDelivery() {
      this.delivery = this.subtotal > 5000 ? this.subtotal / 10 : 0;
    },
    getTotal() {
      this.getSubtotal();
      this.getDelivery();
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
        'products': JSON.stringify(Cart.getCart()),
        'name': this.contact_name,
        'surname': this.contact_surname,
        'patronymic': this.contact_patronymic,
        'email': this.contact_email,
        'address': this.contact_address,
        'total_price': this.total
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
