<template>
  <div>
    <template v-if="title">
      <h4>
        <span>{{ title }}</span>
      </h4>
    </template>
    <form class="common-form">
      <template v-for="parameter in parameters">
        <component :is="parameter.component"
                   :form="form"
                   :parameter="parameter"
                   :errors="errors"
                   @change-form="(newForm) => $emit('change-form', newForm)"
        ></component>
      </template>
      <template v-if="errorFields">
        <template v-for="field in errorFields">
          <ErrorIndexComponent :errors="errors[field]"></ErrorIndexComponent>
        </template>
      </template>
      <InputSubmitComponent :submitText="submitText"
                            :successText="successText"
                            @submit-form="$emit('submit-form')"
      ></InputSubmitComponent>
    </form>
  </div>
</template>

<script>
import ErrorIndexComponent from "@/components/Error/Index.vue";
import InputCheckboxComponent from "@/components/Input/Checkbox.vue";
import InputEmailComponent from "@/components/Input/Email.vue";
import InputNumberComponent from "@/components/Input/Number.vue";
import InputPasswordComponent from "@/components/Input/Password.vue";
import InputSelectComponent from "@/components/Input/Select.vue";
import InputSubmitComponent from "@/components/Input/Submit.vue";
import InputTextComponent from "@/components/Input/Text.vue";

export default {
  name: 'FormIndexComponent',
  components: {
    ErrorIndexComponent,
    InputCheckboxComponent,
    InputEmailComponent,
    InputNumberComponent,
    InputPasswordComponent,
    InputSelectComponent,
    InputSubmitComponent,
    InputTextComponent
  },
  props: [
    'title',
    'submitText',
    'parameters',
    'form',
    'successText',
    'errorFields',
    'errors'
  ]
}
</script>

<style scoped>

</style>
