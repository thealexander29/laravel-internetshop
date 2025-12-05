<template>
  <div class="container auto-container">
    <div class="row">
      <template v-for="banner in banners">
        <div class="col-lg-6">
          <div class="categories-one__feature-box wow fadeInRight animated mt-30">
            <div class="categories-one__feature-thumb"
                 :style="`background-image: url('${banner.image_url}');`"
            ></div>
            <div class="categories-one__feature-content">
              <span>{{ banner.title }}</span>
              <BannerUrlComponent :banner="banner" :className="'d-block'">
                <h2 v-html="banner.content"></h2>
              </BannerUrlComponent>
              <template v-if="banner.button_text">
                <BannerUrlComponent :banner="banner" :className="'button'">
                  {{ banner.button_text }}
                </BannerUrlComponent>
              </template>
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import BannerUrlComponent from "@/components/Banner/Url.vue";

export default {
  name: 'BannerItemsTileComponent',
  components: {
    BannerUrlComponent
  },
  props: [
    'banners',
  ]
}
</script>

<style>
.categories-one__feature-box .categories-one__feature-content span,
.categories-one__feature-box .categories-one__feature-content h2,
.categories-one__feature-box .categories-one__feature-content a {
  color: var(--thm-white);
  text-shadow: 2px 2px 0 var(--thm-black);
}
</style>
