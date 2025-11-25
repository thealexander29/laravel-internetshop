<template>
  <div class="single-sidebar-box mt-30 wow fadeInUp animated" v-if="entityFilterList && entityFilterList.length > 1">
    <h4>{{ entityTitle }}</h4>
    <div class="checkbox-item">
      <form>
        <div v-for="entity in entityFilterList"
             class="form-group"
        >
          <input type="checkbox"
                 v-model="entityValue"
                 :id="`${entityName}-${entity.id}`"
                 :value="entity.id"
                 @change.prevent="changeValue"
          >
          <label :for="`${entityName}-${entity.id}`">{{ entity.title }}</label>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductFilterElementComponent',
  props: [
    'entityTitle',
    'entityName',
    'entityFilterList',
    'entityFilter'
  ],
  data() {
    return {
      entityValue: this.entityFilter,
    }
  },
  methods: {
    changeValue() {
      this.$emit('change-element', this.entityValue);
    }
  }
}
</script>

<style scoped>

</style>
