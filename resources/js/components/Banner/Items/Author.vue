<template>
  <div>
    <template v-for="banner in banners">
      <section class="feature-aurthor mt-60 mb-60">
        <div class="feature-aurthor__bg jarallax"
             data-jarallax
             data-speed="0.3"
             data-imgPosition="50% 50%"
             :style="`background-image: url('${banner.image_url}');`"
        ></div>
        <div class="container">
          <div class="row">
            <div class="col-xxl-4 col-lg-6 col-md-8">
              <div class="feature-aurthor__content wow fadeInLeft animated" data-wow-delay="0.3s">
                <h6>Об авторе</h6>
                <h3>{{ banner.title }}</h3>
                <p v-html="banner.content"></p>
              </div>
            </div>
          </div>
        </div>
      </section>
    </template>
  </div>
</template>

<script>
export default {
  name: 'BannerItemsAuthorComponent',
  props: [
    'banners',
  ]
}
</script>

<style>
.feature-aurthor p span {
  color: var(--thm-base);
}
</style>
