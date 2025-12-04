<template>
  <div v-if="bannersLoaded">
    <template v-if="type === 'main'">
      <BannerIndexMainComponent :banners="banners"></BannerIndexMainComponent>
    </template>
    <template v-if="type === 'section'">
      <BannerIndexSectionComponent :banners="banners"></BannerIndexSectionComponent>
    </template>
    <template v-if="type === 'tile'">
      <BannerIndexTileComponent :banners="banners"></BannerIndexTileComponent>
    </template>
    <template v-if="type === 'new_item'">
      <BannerIndexNewItemComponent :banners="banners"></BannerIndexNewItemComponent>
    </template>
    <template v-if="type === 'author'">
      <BannerIndexAuthorComponent :banners="banners"></BannerIndexAuthorComponent>
    </template>
    <template v-if="type === 'catalog'">
      <BannerIndexCatalogComponent :banners="banners"></BannerIndexCatalogComponent>
    </template>
  </div>
</template>

<script>
import BannerIndexAuthorComponent from "@/components/Banner/Index/Author.vue";
import BannerIndexCatalogComponent from "@/components/Banner/Index/Catalog.vue";
import BannerIndexMainComponent from "@/components/Banner/Index/Main.vue";
import BannerIndexNewItemComponent from "@/components/Banner/Index/NewItem.vue";
import BannerIndexSectionComponent from "@/components/Banner/Index/Section.vue";
import BannerIndexTileComponent from "@/components/Banner/Index/Tile.vue";

export default {
  name: 'BannerIndexComponent',
  components: {
    BannerIndexAuthorComponent,
    BannerIndexCatalogComponent,
    BannerIndexMainComponent,
    BannerIndexNewItemComponent,
    BannerIndexSectionComponent,
    BannerIndexTileComponent
  },
  props: [
    'type'
  ],
  data() {
    return {
      bannersLoaded: false,
      banners: null,
    }
  },
  mounted() {
    this.getBanners();
  },
  methods: {
    getBanners() {
      axios.post('/api/banners', {
        'type': this.type
      })
      .then(res => {
        console.log(res);
        this.banners = res.data.data ?? [];
        if (this.bannersLoaded === false) {
          this.bannersLoaded = true;
        }
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
