<template>
  <div class="row" v-if="pagination && pagination.last_page > 1">
    <div class="col-12 d-flex justify-content-center wow fadeInUp animated">
      <ul class="pagination text-center">
        <li class="next" v-if="pagination.current_page !== 1">
          <a href="#0"
             @click.prevent="applyPagination(pagination.current_page - 1)"
          ><i class="flaticon-left-arrows" aria-hidden="true"></i></a>
        </li>
        <li v-for="link in pagination.links">
          <template v-if="isShowNumber(link.label)">
            <a href="#0"
               @click.prevent="applyPagination(link.label)"
               :class="link.active ? 'active' : ''"
            >{{ link.label }}</a>
          </template>
          <template v-if="isShowDots(link.label)">
            <li><a href="#0">...</a></li>
          </template>
        </li>
        <li class="next" v-if="pagination.current_page !== pagination.last_page">
          <a href="#0"
             @click.prevent="applyPagination(pagination.current_page + 1)"
          ><i class="flaticon-next-1" aria-hidden="true"></i></a>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PaginationIndexComponent',
  props: [
    'pagination'
  ],
  data() {
    return {
      paginationStep: 3,
    }
  },
  methods: {
    applyPagination(page = 1) {
      this.$emit('apply-pagination', page);
    },
    isShowNumber(linkLabel) {
      linkLabel = Number(linkLabel);
      return linkLabel && Math.abs(this.pagination.current_page - linkLabel) < this.paginationStep
          || linkLabel === 1
          || linkLabel === this.pagination.last_page
    },
    isShowDots(linkLabel) {
      linkLabel = Number(linkLabel);
      return linkLabel
        && Math.abs(this.pagination.current_page - linkLabel) === this.paginationStep
        && (linkLabel > this.pagination.current_page
          || this.pagination.current_page - this.paginationStep !== 1)
        && (linkLabel < this.pagination.current_page
          || this.pagination.current_page + this.paginationStep !== this.pagination.last_page)
    }
  }
}
</script>

<style scoped>

</style>
