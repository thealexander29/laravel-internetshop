<template>
  <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mt-30 wow fadeInUp animated">
    <div class="footer-default__single-box">
      <div class="footer-title">
        <h4>Подписка на новости</h4>
      </div>
      <div class="footer-newsletter">
        <p class="text">Введите Email адрес для подписки на новости</p>
        <form action="#0" class="footer-default__subscrib-form">
          <div class="footer-input-box">
            <input type="email"
                   placeholder="Email адрес"
                   name="email"
            >
            <button type="submit" class="subscribe_btn">Подписаться</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'SubscribeFooterComponent'
}
</script>

<style scoped>

</style>
