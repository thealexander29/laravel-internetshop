<template>
  <div class="cart-check-out mt-30">
    <h3>Итого</h3>
    <ul class="cart-check-out-list totals">
      <template v-for="totalField in totalFields">
        <li v-if="totalField.condition !== false">
          <div class="left">
            <p>{{ totalField.title }}</p>
          </div>
          <div class="right">
            <p :class="totalField.name">{{ totalField.value }}</p>
          </div>
        </li>
      </template>
      <li>
        <div class="left"></div>
        <div class="right">
          <button type="submit"
                  class="btn--primary style2"
                  @click.prevent="$emit('submit-order')"
          >Оформить заказ</button>
        </div>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  name: 'OrderSubmitComponent',
  props: [
    'totals'
  ],
  data() {
    return {
      totalFields: [
        {
          title: 'Стоимость заказа',
          name: 'subtotal',
          value: this.totals.print.subtotal,
        },
        {
          title: 'Размер скидки',
          name: 'discount',
          value: "- " + this.totals.print.discount,
          condition: this.totals.discount > 0,
        },
        {
          title: 'Стоимость доставки',
          name: 'delivery',
          value: this.totals.print.delivery,
        },
        {
          title: 'Итого за заказ',
          name: 'total',
          value: this.totals.print.total,
        }
      ]
    }
  }
}
</script>

<style scoped>
.totals .discount {
  color: var(--thm-black);
  font-weight: 500;
}
.totals .total {
  color: var(--thm-base);
  font-weight: 700;
}
</style>
