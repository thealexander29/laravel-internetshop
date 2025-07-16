import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'main',
      component: () => import('../views/main/Index.vue'),
    },
    {
      path: '/products',
      name: 'products.index',
      component: () => import('../views/product/Index.vue'),
    },
    {
      path: '/products/:id',
      name: 'products.show',
      component: () => import('../views/product/Show.vue'),
    },
    {
      path: '/cart',
      name: 'cart.index',
      component: () => import('../views/cart/Index.vue'),
    },
    {
      path: '/personal',
      name: 'personal.index',
      component: () => import('../views/personal/Index.vue'),
    },
    {
      path: '/login',
      name: 'auth.login',
      component: () => import('../views/auth/Login.vue'),
    },
      {
          path: '/register',
          name: 'auth.register',
          component: () => import('../views/auth/Register.vue'),
      }
  ]
})

export default router
