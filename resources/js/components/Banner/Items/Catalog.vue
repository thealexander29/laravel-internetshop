<template>
  <div>
    <template v-for="banner in banners">
      <section class="categories-one mt-60 mb-60 position-relative"
               :style="`--banner-catalog-background: url('${banner.image_url}');`"
      >
        <div class="container pt-120 pb-120 ">
          <div class="row justify-content-lg-between justify-content-center align-items-center">
            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-10 mt--30">
              <div class="categories-one__content mt-30 ">
                <div class="section-title categories-one__sec-title text-lg-start text-center">
                  <div class="tagline wow fadeInUp">
                    <h5>Магазинчик</h5>
                  </div>
                  <h2 class="title wow fadeInUp">{{ banner.title }}</h2>
                  <p v-html="banner.content"></p>
                  <div class="button-box wow fadeInUp">
                    <template v-if="banner.button_text">
                      <BannerUrlComponent :banner="banner" :className="'btn--primary style2'">
                        {{ banner.button_text }}
                      </BannerUrlComponent>
                    </template>
                  </div>
                </div>
              </div>
            </div>
            <CategoryMainComponent></CategoryMainComponent>
          </div>
        </div>
        <BannerItemsTileComponent :banners="bannersTile"></BannerItemsTileComponent>
      </section>
    </template>
  </div>
</template>

<script>
import BannerItemsTileComponent from "@/components/Banner/Items/Tile.vue";
import BannerUrlComponent from "@/components/Banner/Url.vue";
import CategoryMainComponent from "@/components/Category/Main.vue";

export default {
  name: 'BannerItemsCatalogComponent',
  components: {
    BannerItemsTileComponent,
    BannerUrlComponent,
    CategoryMainComponent
  },
  props: [
    'banners',
    'bannersTile',
  ]
}
</script>

<style scoped>
.categories-one::before {
  background-image: var(--banner-catalog-background);
}
.categories-one__content h2,
.categories-one__content h5 {
  color: var(--thm-white);
  text-shadow: 2px 2px 0 var(--thm-black);
}
.categories-one__content p {
  color: var(--thm-white);
  text-shadow: 1px 1px 0 var(--thm-black);
}
</style>
