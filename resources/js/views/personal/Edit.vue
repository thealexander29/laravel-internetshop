<template>
  <PersonalIndexComponent :activeTab="'edit'"></PersonalIndexComponent>
</template>

<script>
import PersonalIndexComponent from "@/components/Personal/Index.vue";

export default {
  name: 'PersonalEditView',
  components: {
    PersonalIndexComponent
  }
}
</script>

<style scoped>

</style>
