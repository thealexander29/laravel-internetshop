<template>
  <template v-if="pageLoaded">
    <div class="verify">
      <template v-if="success">
        <div>
          <span class="text-success">
            <strong>Вы успешно подтвердили электронный адрес.</strong>
          </span>
        </div>
        <div>
          <strong>
            Перейти в <router-link :to="{name: 'personal.index'}"><span>личный кабинет</span></router-link>.
          </strong>
        </div>
      </template>
    </div>
  </template>
  <template v-else>
    <span>Загрузка...</span>
  </template>
</template>

<script>
import router from "@/router";

export default {
  name: 'AuthVerificationVerifyComponent',
  data() {
    return {
      pageLoaded: false,
      success: false,
      error: null,
    }
  },
  mounted() {
    if (this.hasVerifyParams()) {
      this.verifyEmail();
    } else {
      router.push({'name': 'auth.verification.notice'});
    }
  },
  methods: {
    hasVerifyParams() {
      return this.$route.params.id && this.$route.params.hash;
    },
    verifyEmail() {
      axios.get(this.getVerifyUrl())
      .then( res => {
        console.log(res);
        this.success = true;
        this.pageLoaded = true;
      })
      .catch(err => {
        router.push({'name': 'auth.verification.notice'});
      })
    },
    getVerifyUrl() {
      const verifyQuery = new URLSearchParams(this.$route.query).toString();
      return `/api/email/verify/${this.$route.params.id}/${this.$route.params.hash}?${verifyQuery}`;
    }
  }
}
</script>

<style scoped>
.verify a {
  color: var(--thm-base);
}
</style>
