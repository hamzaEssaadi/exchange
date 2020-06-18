require('../../bootstrap');
window.Vue = require('vue');
window.EventBus=new Vue();
import Stepper from './Stepper.vue';

new Vue({
    render: h => h(Stepper),
}).$mount('#stepper');
