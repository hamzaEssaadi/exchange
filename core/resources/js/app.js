require('./bootstrap');
window.Vue = require('vue');
require('admin-lte');
import VueRouter from 'vue-router';
Vue.use(VueRouter);
import {store} from './store'
import User from './Helpers/User';
window.User=User;
import router from './router';
import 'admin-lte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min'
import 'admin-lte/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css'
import * as uiv from 'uiv'
Vue.use(uiv);
// import CkEditor from '@ckeditor/ckeditor5-vue';
import CkEditor from 'ckeditor/ckeditor.js';

Vue.use(CkEditor);
window.EventBus=new Vue();
window.moment=require('moment');
import 'toastr/build/toastr.min.css'
window.toastr = require('toastr/build/toastr.min');
window.toastr.options.closeButton=true;
import VueLoading from 'vuejs-loading-plugin'
// using default options
Vue.use(VueLoading);

// overwrite defaults
Vue.use(VueLoading, {
    dark: true, // default false
    text: 'Ladataan', // default 'Loading'
    loading: true, // default false
    // customLoader: myVueComponent, // replaces the spinner and text with your own
    background: 'rgb(255,255,255)', // set custom background
    // classes: ['myclass'] // array, object or string
});


const app = new Vue({
    el: '#app',
    router,
    store
});
