<template>
  <div class="cart-total-box mt-30">
    <div class="table-outer">
      <table class="cart-table2">
        <thead class="cart-header clearfix">
        <tr>
          <th class="shipping-title" colspan="2">
            <h3>Доставка</h3>
          </th>
        </tr>
        </thead>
        <tbody>
        <tr>
          <td>Способ доставки</td>
          <td class="selact-box1">
            <ul class="shop-select-option-box-1" v-if="shippings">
              <template v-for="shippingMethod in shippings">
                <li>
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
            <ErrorIndexComponent :errors="errors.shipping_id"></ErrorIndexComponent>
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
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";

export default {
  name: 'OrderShippingComponent',
  components: {
    ErrorIndexComponent
  },
  props: [
    'shippings',
    'shipping',
    'totals',
    'errors'
  ],
  data() {
    return {
      shippingModel: this.shipping,
    }
  },
  methods: {
    changeShipping() {
      this.$emit('set-shipping', this.shippingModel);
    },
  }
}
</script>

<style scoped>
input {
  padding: 5px;
}
.shipping-title {
  padding-bottom: 17px;
}
.shipping-cost {
  padding-top: 20px;
  font-weight: bold;
}
</style>
