<template>
  <main class="overflow-hidden ">
    <LayoutBreadcrumbPageComponent></LayoutBreadcrumbPageComponent>
    <!--Start Wishlist-->
    <section class="wishlist pt-120 pb-120">
      <div class="container">
        <div class="row">
          <div class="col-xl-12 wow fadeInUp animated">
            <div class="wishlist-table-box">
              <div class="wishlist-table-outer">
                <template v-if="wishlistLoaded">
                  <template v-if="wishlist">
                    <WishlistIndexComponent :wishlist="wishlist"
                                            :wishlistComponent="wishlistComponent"
                    ></WishlistIndexComponent>
                  </template>
                  <WishlistTitleComponent v-else
                                          :title="emptyText"
                  ></WishlistTitleComponent>
                </template>
                <WishlistTitleComponent v-else
                                        :title="loadText"
                ></WishlistTitleComponent>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--End Wishlist-->
  </main>
</template>

<script>
import Wishlist from "@/wishlist.js";
import LayoutBreadcrumbPageComponent from "@/components/Layout/Breadcrumb/Page.vue";
import WishlistIndexComponent from "@/components/Wishlist/Index.vue";
import WishlistTitleComponent from "@/components/Wishlist/Title.vue";

export default {
  name: 'WishlistIndex',
  components: {
    LayoutBreadcrumbPageComponent,
    WishlistIndexComponent,
    WishlistTitleComponent
  },
  mounted() {
    $(document).trigger('changed');
    this.getWishlist();
  },
  data() {
    return {
      loadText: 'Загрузка...',
      emptyText: 'Список избранного пуст',
      wishlistLoaded: false,
      wishlist: null,
      wishlistComponent: Wishlist,
    }
  },
  methods: {
    getWishlist() {
      Wishlist.getCount() > 0 ? this.loadWishlist() : this.clearWishlist();
    },
    loadWishlist() {
      axios.post('/api/wishlist', {
        'wishlist': Wishlist.getWishlist()
      })
      .then( res => {
        const data = res.data.data;
        console.log(data);
        this.wishlist = data.wishlist ?? null;
        this.updateWishlist();
      });
    },
    clearWishlist() {
      this.wishlist = null;
      this.updateWishlist();
    },
    updateWishlist() {
      if (this.wishlistLoaded === false) {
        this.wishlistLoaded = true;
      }
    }
  }
}
</script>

<style scoped>

</style>
