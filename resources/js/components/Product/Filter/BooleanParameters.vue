<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated">
    <h4>Параметры</h4>
    <div class="checkbox-item">
      <form>
        <div v-for="(parameterTitle, parameterName) in parametersList"
             class="form-group"
        >
          <input type="checkbox"
                 v-model="filterModel[parameterName]"
                 :id="`filter-${parameterName}`"
                 :value="true"
                 @change.prevent="changeValue"
          >
          <label :for="`filter-${parameterName}`">{{ parameterTitle }}</label>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterBooleanParametersComponent',
  props: [
    'parametersList',
    'filter'
  ],
  data() {
    return {
      filterModel: this.filter,
    }
  },
  methods: {
    changeValue() {
      this.$emit('change-boolean-parameters', this.filterModel);
    }
  }
}
</script>

<style scoped>

</style>
