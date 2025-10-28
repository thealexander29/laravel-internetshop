<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated">
    <h4>Цена</h4>
    <div class="slider-box">
      <div id="price-range" class="slider"></div>
      <div class="output-price">
        <label for="priceRange">Price:</label>
        <input type="text" id="priceRange" readonly>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterPriceComponent',
  methods: {
    getFilterPrice(minPrice, maxPrice) {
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
    }
  }
}
</script>

<style scoped>

</style>
