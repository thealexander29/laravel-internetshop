<template>
  <div>
    <h4>Заказ успешно оформлен!</h4>
    <h5>
      Перейти в <router-link :to="{name: 'category.index'}"><span class="link">каталог</span></router-link>
    </h5>
  </div>
</template>

<script>
export default {
  name: 'OrderSuccessComponent',
}
</script>

<style scoped>
span.link {
  color: var(--thm-base);
}
</style>
