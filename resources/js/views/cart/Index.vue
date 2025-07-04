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
        <div class="row wow fadeInUp animated">
          <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="cart-table-box">
              <div class="table-outer">
                <table class="cart-table">
                  <thead class="cart-header">
                  <tr>
                    <th class="">Product Name</th>
                    <th class="price">Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th class="hide-me"></th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="product in products">
                    <td>
                      <div class="thumb-box">
                        <router-link :to="{name: 'products.show', params: {id: product.id}}" class="thumb">
                          <img :src="product.image_url" :alt="product.title">
                        </router-link>
                        <router-link :to="{name: 'products.show', params: {id: product.id}}" class="title">
                          <h5>{{ product.title }}</h5>
                        </router-link>
                      </div>
                    </td>
                    <td>{{ product.price ? '$ ' + product.price : '' }}</td>
                    <td class="qty">
                      <div class="qtySelector text-center">
                        <span @click.prevent="minusQty(product)" class="decreaseQty"><i class="flaticon-minus"></i> </span>
                        <input type="number" class="qtyValue" :value="product.qty" min="1" :max="product.count" />
                        <span @click.prevent="plusQty(product)" class="increaseQty"> <i class="flaticon-plus"></i> </span>
                      </div>
                    </td>
                    <td class="sub-total">{{ product.price ? '$ ' + product.price * product.qty : '' }}</td>
                    <td>
                      <div @click.prevent="removeProduct(product.id)" class="remove"> <i class="flaticon-cross"></i> </div>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-xl-12">
            <div class="cart-button-box">
              <div class="apply-coupon wow fadeInUp animated">
                <div class="apply-coupon-input-box mt-30 "> <input type="text" name="coupon-code"
                                                                   value="" placeholder="Coupon Code"> </div>
                <div class="apply-coupon-button mt-30"> <button class="btn--primary style2"
                                                                type="submit">Apply Coupon</button> </div>
              </div>
              <div class="cart-button-box-right wow fadeInUp animated"> <button class="btn--primary mt-30"
                                                                                type="submit">Continue Shopping</button> <button class="btn--primary mt-30"
                                                                                                                                 type="submit">Update Cart</button> </div>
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
            <div class="cart-check-out mt-30">
              <h3>Контактные данные</h3>
              <ul class="cart-check-out-list">
                <li>
                  <div class="left">
                    <p>ФИО:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_name">
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Email:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_email">
                  </div>
                </li>
                <li>
                  <div class="left">
                    <p>Адрес:</p>
                  </div>
                  <div class="right">
                    <input type="text" v-model="contact_address">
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
    </section>
    <!--End cart area-->
  </main>
</template>

<script>
export default {
  name: "Cart",
  mounted() {
    $(document).trigger('changed');
    this.getCartProducts();
    this.getTotal();
  },
  data() {
    return {
      products: [],
      subtotal: 0,
      delivery: 0,
      total: 0,
      contact_name: '',
      contact_email: '',
      contact_address: '',
    }
  },
  methods: {
    getCartProducts() {
      this.products = JSON.parse(localStorage.getItem('cart'));
      console.log(this.products);
    },
    minusQty(product) {
      if (Number(product.qty) <= 1) {
        return;
      }
      product.qty--;
      this.updateCart();
    },
    plusQty(product) {
      if (Number(product.qty) >= Number(product.count)) {
        return;
      }
      product.qty++;
      this.updateCart();
    },
    removeProduct(productId) {
      this.products = this.products.filter(product => {
        return product.id !== productId;
      });
      this.updateCart();
    },
    updateCart() {
      localStorage.setItem('cart', JSON.stringify(this.products));
      this.getTotal();
    },
    getSubtotal() {
      this.subtotal = 0;
      this.products.forEach((product, index) => {
        this.subtotal += Number(product.price) * Number(product.qty);
      });
    },
    getDelivery() {
      this.delivery = this.subtotal > 5000 ? this.subtotal / 10 : 0;
    },
    getTotal() {
      this.getSubtotal();
      this.getDelivery();
      this.total = this.subtotal + this.delivery;
    },
    storeOrder() {
      this.axios.post('/api/orders', {
        'products': JSON.stringify(this.products),
        'name': this.contact_name,
        'email': this.contact_email,
        'address': this.contact_address,
        'total_price': this.total
      })
      .then( res => {
        console.log(res);
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
