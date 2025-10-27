<template>
  <div class="shop-grid-sidebar">
    <button class="remove-sidebar d-lg-none d-block">
      <i class="flaticon-cross"> </i>
    </button>
    <div class="sidebar-holder">
      <div class="single-sidebar-box mt-30 wow fadeInUp animated ">
        <h4>Категория</h4>
        <div class="checkbox-item">
          <form>
            <div v-for="category in filterList.categories"
                 class="form-group"
            >
              <input type="checkbox"
                     v-model="filter.categories"
                     :id="`category-${category.id}`"
                     :value="category.id"
              >
              <label :for="`category-${category.id}`">{{ category.title }}</label>
            </div>
          </form>
        </div>
      </div>
      <div class="single-sidebar-box mt-30 wow fadeInUp animated">
        <h4>Цвет</h4>
        <ul class="color-option">
          <li v-for="color in filterList.colors">
            <a href="#0"
               class="color-option-single"
               :style="`background: #${color.title};`"
               @click.prevent="toggleColor(color.id)"
            >
              <span>{{ color.title }}</span>
              <div class="selected-color" v-if="filter.colors.includes(color.id)">✓</div>
            </a>
          </li>
        </ul>
      </div>
      <div class="single-sidebar-box mt-30 wow fadeInUp animated">
        <h4>Теги</h4>
        <ul class="popular-tag">
          <li v-for="tag in filterList.tags">
            <a href="#0"
               @click.prevent="toggleTag(tag.id)"
               :class="filter.tags.includes(tag.id) ? 'selected-tag' : ''"
            >{{ tag.title }}</a>
          </li>
        </ul>
      </div>
      <div class="single-sidebar-box mt-30 wow fadeInUp animated pb-0 border-bottom-0 ">
        <h4>Цена</h4>
        <div class="slider-box">
          <div id="price-range" class="slider"></div>
          <div class="output-price">
            <label for="priceRange">Price:</label>
            <input type="text" id="priceRange" readonly>
          </div>
          <button class="filterbtn"
                  type="submit"
                  @click.prevent="filterProducts"
          >Фильтровать</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterIndexComponent',
  data() {
    return {
      filterList: [],
      filter: {
        'categories': [],
        'colors': [],
        'prices': [],
        'tags': [],
      },
    }
  },
  mounted() {
    this.getFilterList();
  },
  methods: {
    getFilterList() {
      axios.get('/api/products/filters')
      .then( res => {
        console.log(res);
        this.filterList = res.data ?? [];
        this.filterPrice(this.filterList.price.min, this.filterList.price.max);
      })
      .finally(v => {
        $(document).trigger('changed');
      })
    },
    toggleColor(id) {
      if (this.filter.colors.includes(id)) {
        this.filter.colors = this.filter.colors.filter(elem => {
          return elem !== id;
        });
      } else {
        this.filter.colors.push(id);
      }
    },
    toggleTag(id) {
      if (this.filter.tags.includes(id)) {
        this.filter.tags = this.filter.tags.filter(elem => {
          return elem !== id;
        });
      } else {
        this.filter.tags.push(id);
      }
    },
    filterPrice(minPrice, maxPrice) {
      const $priceRangeSlide = $("#price-range");
      const $priceRangeText = $("#priceRange");
      if ($priceRangeSlide.length === 0) {
        return;
      }
      $priceRangeSlide.slider({
        range: true,
        min: minPrice,
        max: maxPrice,
        values: [minPrice, maxPrice],
        slide: function (event, ui) {
          $priceRangeText.val(ui.values[0] + ' - ' + ui.values[1]);
        }
      });
      $priceRangeText.val($priceRangeSlide.slider('values', 0) + ' - ' + $priceRangeSlide.slider('values', 1));
    },
    updateFilterPrices() {
      const priceRange = $("#priceRange").val();
      this.filter.prices = priceRange.replace(/[\s+]|[$]/g, '').split('-');
    },
    filterProducts() {
      this.updateFilterPrices();
      this.$emit('apply-filter', this.filter);
    }
  }
}
</script>

<style scoped>
.selected-color {
  color: var(--thm-base);
  background-color: var(--thm-gray);
  width: 15px;
}
.selected-tag {
  color: #ffffff;
  background-color: var(--thm-base);
}
</style>
