<template>
  <section class="gallary-one pt-60 pb-60">
    <div class="container auto-container">
      <div class="row mt--30 justify-content-center">
        <template v-for="banner in banners">
          <div class="col-lg-3 col-sm-6 col-10 mt-30">
            <div class="gallary-one__single wow fadeInUp animated"
                 data-wow-delay="0.2s"
            >
              <div class="gallary-one__single-thumb">
                <img :src="`${banner.image_url}`"
                     :alt="`${banner.title}`"
                >
              </div>
              <div class="gallary-one__single-content">
                <h3>
                  <BannerUrlComponent :banner="banner" :className="''">
                    {{ banner.title }}
                  </BannerUrlComponent>
                </h3>
                <p v-html="banner.content"></p>
              </div>
            </div>
          </div>
        </template>
      </div>
    </div>
  </section>
</template>

<script>
import BannerUrlComponent from "@/components/Banner/Url.vue";

export default {
  name: 'BannerItemsSectionComponent',
  components: {
    BannerUrlComponent
  },
  props: [
    'banners',
  ]
}
</script>

<style scoped>
.gallary-one__single-thumb img {
  width: 400px;
  height: 400px;
}
</style>
