<template>
  <div class="short-by" v-if="sortList">
    <div class="select-box">
      <div class="sort-select">
        <select class="wide" name="sort" @click.prevent="applySort()">
          <template v-for="(sortTitle, sortValue) in sortList">
            <option :value="`${sortValue}`">{{ sortTitle }}</option>
          </template>
        </select>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductSortIndexComponent',
  data() {
    return {
      sortList: [],
    }
  },
  mounted() {
    this.getSortList();
  },
  methods: {
    applySort() {
      const sort = $('select[name="sort"]').val();
      if (sort) {
        this.sort = sort;
      }
      this.$emit('apply-sort', sort);
    },
    getSortList() {
      const component = this;
      $(document).on('click', '.nice-select .option:not(.disabled)', function(event) {
        $('select[name="sort"]').val($(this).attr('data-value'));
        component.applySort();
      });
      axios.get('/api/products/sorts')
      .then( res => {
        console.log(res);
        this.sortList = res.data ?? [];
      })
      .finally(v => {
        $('select').niceSelect('update');
        $(document).trigger('changed');
      })
    }
  }
}
</script>

<style scoped>

</style>
