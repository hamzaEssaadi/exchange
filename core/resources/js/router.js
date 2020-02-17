import Vue from 'vue'
import VueRouter from 'vue-router'

Vue.use(VueRouter);
import Login from './components/auth/Login'
import Logout from './components/auth/Logout'
import App from './components/template/App'
import Client from './components/Clients/Index'
import Categories from './components/Categories/Index';

const routes = [
    {
        path: '/admin',
        component: App,
        name: 'app',
        meta: {requiresAuth: true},
        children:[
            {
                path: '/admin/categories',
                component:Categories,
                name:'categories',
                meta:{requiresAuth:true}
            },
            {
                path: '/admin/clients',
                component:Client,
                name:'client',
                meta:{requiresAuth:true}
            },
        ]
    },
    {
        path: '/admin/login',
        component: Login,
        name: 'login',
        meta: {requiresAuth: false}
    },
    {
        path: '/admin/logout',
        component: Logout,
        name: 'logout',
        meta: {requiresAuth: false}
    },

];
const router = new VueRouter({
    routes, // short for `routes: routes`,
    mode:'history'
});
router.beforeEach((to, from, next) => {
    // check if the route requires authentication and user is not logged in
    if (to.matched.some(route => route.meta.requiresAuth) && !User.loggedIn()) {
        // redirect to login page
        next({ name: 'login' });
        return
    }

    // if logged in redirect to dashboard
    if(to.path === '/login' && User.loggedIn()) {
        next({ name: 'app' });
        return
    }

    next()
});

export default router
