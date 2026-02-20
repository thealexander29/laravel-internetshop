<template>
  <div class="forgot-password">
    <a href="" @click.prevent="toggleForm">
      <span>Забыл пароль?</span>
    </a>
    <template v-if="showForm">
      <div class="mt-3">
        <FormIndexComponent :submitText="'Сбросить пароль'"
                            :parameters="parameters"
                            :form="form"
                            :errors="errors"
                            @change-form="(newForm) => setForm(newForm)"
                            @submit-form="sendForgotPassword"
        ></FormIndexComponent>
      </div>
    </template>
    <template v-if="success">
          <span class="text-success mt-3" style="display: block;">
            <strong>Письмо для сброса пароля успешно отправлено на введенный электронный адрес.</strong>
          </span>
    </template>
  </div>
</template>

<script>
import FormIndexComponent from "@/components/Form/Index.vue";

export default {
  name: 'AuthPasswordForgotComponent',
  components: {
    FormIndexComponent,
  },
  data() {
    return {
      showForm: false,
      parameters: [
        {
          name: 'email',
          type: 'email',
          placeholder: 'Email',
          component: 'InputEmailComponent'
        }
      ],
      form: {
        email: null,
      },
      errors: {},
      success: false,
    }
  },
  methods: {
    toggleForm() {
      this.showForm = this.showForm === false;
    },
    setForm(form) {
      this.form = form;
    },
    sendForgotPassword() {
      this.disableButton();
      this.success = false;
      this.errors = {};
      if (this.form.email === null) {
        this.errors.email = 'Не указан Email';
        this.enableButton();
        return;
      }
      axios.post('/api/auth/forgot-password', this.form)
      .then( res => {
        console.log(res);
        this.success = true;
        this.showForm = false;
      })
      .catch(err => {
        console.log(err.response);
        this.errors.email = err.response.data.message;
      })
      .finally(v => {
        this.enableButton();
      });
    },
    enableButton() {
      $('.forgot-password button[type=submit]').prop('disabled', false);
    },
    disableButton() {
      $('.forgot-password button[type=submit]').prop('disabled', true);
    }
  }
}
</script>

<style scoped>
.forgot-password a {
  color: var(--thm-black);
  font-weight: 500;
  margin-top: 10px;
}
</style>
