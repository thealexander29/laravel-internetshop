<template>
  <section class="banner-one wow fadeInUp ">
    <!-- Banner Carousel -->
    <div class="banner-one__slider slick"
         :data-slick="`${JSON.stringify(slick)}`"
    >
      <template v-for="banner in banners">
        <div class="banner-one__single-slide d-flex align-items-center"
             :style="`background-image: url('${banner.image_url}');`"
        >
          <div class="container">
            <div class="row">
              <div class="col-xxl-6 col-md-8">
                <div class="banner-one__single-content">
                  <div class="banner-one__inner-title">
                    <template v-if="banner.button_url">
                      <a :href="`${banner.button_url}`" class="d-block subtitle wow animated fadeInUp">
                        <h4>{{ banner.title }}</h4>
                      </a>
                    </template>
                    <template v-else>
                      <h4>{{ banner.title }}</h4>
                    </template>
                    <div class="title wow animated fadeInUp">
                      <h2 v-html="banner.content"></h2>
                    </div>
                  </div>
                  <div v-if="banner.button_text"
                       class="banner-one__button-box wow animated fadeInUp"
                  >
                    <BannerUrlComponent :banner="banner" :className="'btn--secondary style2'">
                      {{ banner.button_text }}
                    </BannerUrlComponent>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>
    </div>
  </section>
</template>

<script>
import BannerUrlComponent from "@/components/Banner/Url.vue";

export default {
  name: 'BannerItemsMainComponent',
  components: {
    BannerUrlComponent
  },
  props: [
    'banners',
  ],
  data() {
    return {
      slick: {
        'dots': true,
        'infinite': true,
        'speed': 300,
        'slidesToShow': 1,
        'slidesToScroll': 1,
        'arrows': true,
        'autoplay': true,
        'autoplaySpeed': 5000,
        'fade': true,
        'pauseOnHover': false
      },
    }
  },
  mounted() {
    $(document).trigger('changed');
  }
}
</script>

<style>
.banner-one .banner-one__inner-title h2, .banner-one .banner-one__inner-title h4 {
  color: var(--thm-white);
  text-shadow: 2px 2px 0 var(--thm-black);
}
.banner-one .banner-one__inner-title h2 span {
  color: var(--thm-base);
}
</style>
