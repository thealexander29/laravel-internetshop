<template>
  <div class="footer_bottom position-relative">
    <div class="container">
      <div class="footer_bottom_content">
        <div class="copyright wow fadeInUp animated">
          <p>
            © 2025-{{ new Date().getFullYear() }}
            <router-link :to="{name: 'main.index'}">Магазинчик</router-link> Все права защищены.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'LayoutCopyrightComponent'
}
</script>

<style scoped>

</style>
