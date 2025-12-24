<template>
  <template v-if="order.can_pay || order.can_click || order.can_cancel">
    <div class="card-header d-flex p-3">
      <div class="me-3" v-if="order.can_pay">
        <form method="post">
          <input type="submit"
                 class="btn btn-success"
                 value="Оплатить"
                 @click.prevent="$emit('pay-order', order.id)"
          >
        </form>
      </div>
      <div class="me-3" v-if="order.can_click">
        <form method="post">
          <input type="submit"
                 class="btn btn-warning"
                 value="Доставить"
                 @click.prevent="$emit('click-order', order.id)"
          >
        </form>
      </div>
      <div class="me-3" v-if="order.can_cancel">
        <form method="post">
          <input type="submit"
                 class="btn btn-danger"
                 value="Отменить"
                 @click.prevent="$emit('cancel-order', order.id)"
          >
        </form>
      </div>
    </div>
  </template>
</template>

<script>
export default {
  name: 'OrderShowButtonsComponent',
  props: [
    'order'
  ]
}
</script>

<style scoped>

</style>
