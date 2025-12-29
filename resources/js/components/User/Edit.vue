<template>
  <FormIndexComponent :title="'Редактировать данные пользователя'"
                      :submitText="'Редактировать'"
                      :parameters="parameters"
                      :form="form"
                      :successText="success.user"
                      :errors="errors"
                      @change-form="(newForm) => setForm(newForm)"
                      @submit-form="updateUser"
  ></FormIndexComponent>
  <div class="mb-4"></div>
  <FormIndexComponent :title="'Изменить пароль'"
                      :submitText="'Изменить пароль'"
                      :parameters="parametersPassword"
                      :form="formPassword"
                      :successText="success.user_password"
                      :errors="errors"
                      @change-form="(newForm) => setFormPassword(newForm)"
                      @submit-form="updateUserPassword"
  ></FormIndexComponent>
</template>

<script>
  import FormIndexComponent from "@/components/Form/Index.vue";

  export default {
    name: 'UserEditComponent',
    components: {
      FormIndexComponent
    },
    props: [
      'user'
    ],
    data() {
      return {
        parameters: [
          {
            name: 'name',
            type: 'text',
            placeholder: 'Имя',
            component: 'InputTextComponent'
          },
          {
            name: 'surname',
            type: 'text',
            placeholder: 'Фамилия',
            component: 'InputTextComponent'
          },
          {
            name: 'patronymic',
            type: 'text',
            placeholder: 'Отчество',
            component: 'InputTextComponent'
          },
          {
            name: 'email',
            type: 'email',
            placeholder: 'Email',
            component: 'InputEmailComponent'
          },
          {
            name: 'age',
            type: 'number',
            placeholder: 'Возраст',
            component: 'InputNumberComponent'
          },
          {
            name: 'gender',
            type: 'select',
            placeholder: 'Пол',
            values: this.user.genders,
            component: 'InputSelectComponent'
          },
          {
            name: 'address',
            type: 'text',
            placeholder: 'Адрес',
            component: 'InputTextComponent'
          },
        ],
        parametersPassword: [
          {
            name: 'password',
            type: 'password',
            placeholder: 'Новый пароль',
            component: 'InputPasswordComponent'
          },
          {
            name: 'password_confirmation',
            type: 'password',
            placeholder: 'Подтверждение пароля',
            component: 'InputPasswordComponent'
          },
          {
            name: 'old_password',
            type: 'text',
            placeholder: 'Текущий пароль',
            component: 'InputPasswordComponent'
          },
        ],
        form: {
          name: this.user.name,
          surname: this.user.surname,
          patronymic: this.user.patronymic,
          email: this.user.email,
          age: this.user.age,
          gender: this.user.gender ? this.user.gender : 0,
          address: this.user.address,
        },
        formPassword: {
          password: null,
          password_confirmation: null,
          old_password: null,
        },
        errors: {},
        success: {},
      }
    },
    methods: {
      setGender() {
        const gender = $('.gender-select .option.selected').attr('data-value');
        if (gender) {
          this.form.gender = gender;
        }
      },
      updateUser() {
        this.success = {};
        this.setGender();
        axios.patch('/api/personal', this.form)
        .then( res => {
          console.log(res);
          this.errors = {};
          this.success.user = 'Данные пользователя успешно изменены';
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      },
      updateUserPassword() {
        this.success = {};
        axios.patch('/api/personal/password', this.formPassword)
        .then( res => {
          console.log(res);
          this.formPassword.password = null;
          this.formPassword.password_confirmation = null;
          this.formPassword.oldPassword = null;
          this.errors = {};
          this.success.user_password = 'Пароль успешно изменен';
        })
        .catch(err => {
          console.log(err.response);
          this.errors = err.response.data.errors;
        })
        .finally(v => {
          $(document).trigger('changed');
        });
      },
      setForm(form) {
        this.form = form;
      },
      setFormPassword(form) {
        this.formPassword = form;
      }
    }
  }
</script>

<style>
.nice-select.form-control {
  height: 60px;
  width: 100%;
  background-color: #f3f3f3;
  color: var(--thm-gray);
  font-size: 14px;
  font-weight: 300;
  padding: 0 30px;
  margin-bottom: 30px;
}
.nice-select.form-control span {
  margin: 10px 0;
}
</style>
