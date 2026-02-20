import { createRouter, createWebHistory } from 'vue-router'
import App from "@/App.vue";

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/',
            name: 'main.index',
            component: () => import('../views/main/Index.vue'),
        },
        {
            path: '/category/:code',
            name: 'category.show',
            component: () => import('../views/category/Show.vue'),
        },
        {
            path: '/product/:sku',
            name: 'product.show',
            component: () => import('../views/product/Show.vue'),
        },
        {
            path: '/catalog',
            name: 'category.index',
            component: () => import('../views/category/Index.vue'),
        },
        {
            path: '/category',
            redirect: '/catalog',
        },
        {
            path: '/product',
            redirect: '/catalog',
        },
        {
            path: '/cart',
            name: 'cart.index',
            component: () => import('../views/cart/Index.vue'),
        },
        {
            path: '/wishlist',
            name: 'wishlist.index',
            component: () => import('../views/wishlist/Index.vue'),
        },
        {
            path: '/personal/orders',
            name: 'personal.orders',
            component: () => import('../views/personal/Orders.vue'),
        },
        {
            path: '/personal/edit',
            name: 'personal.edit',
            component: () => import('../views/personal/Edit.vue'),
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
        },
        {
            path: '/reset-password/:token',
            name: 'auth.password.reset',
            component: () => import('../views/auth/Password/Reset.vue'),
        },
        {
            path: '/verification/:id/:hash',
            name: 'auth.verification.verify',
            component: () => import('../views/auth/Verification/Verify.vue'),
        },
        {
            path: '/verification',
            name: 'auth.verification.notice',
            component: () => import('../views/auth/Verification/Notice.vue'),
        },
        {
            path: '/unsubscribe',
            name: 'subscription.delete',
            component: () => import('../views/subscription/Delete.vue'),
        },
        {
            path: '/404',
            name: 'error.404',
            component: () => import('../views/error/404.vue'),
        },
        {
            path: '/:catchAll(.*)',
            redirect: '/404',
        }
    ]
});

const authRoutes = [
    'personal.index',
    'cart.index',
    'auth.verification.verify',
    'auth.verification.notice'
];
const noAuthRoutes = [
    'auth.login',
    'auth.register',
    'auth.password.reset'
];

router.beforeEach((to, from, next) => {
    const token = App.methods.getToken();
    if (token && noAuthRoutes.includes(to.name)) {
        return next({name: 'personal.index'});
    }
    if (!token && authRoutes.includes(to.name)) {
        return next({name: 'auth.login'});
    }
    return next();
});

export default router
