import Vue from 'vue';
import Vuex from 'vuex';
import createPersistedState from 'vuex-persistedstate'
Vue.use(Vuex);

export const store = new Vuex.Store({
    plugins: [createPersistedState()],
    state: {
        user:{},
        access_token:''
    },
    getters: {
        user: (state) => {
            return state.user;
        },
        access_token:(state)=>{
            return state.access_token;
        }
    },
    mutations: {
        setUser:(state,user)=>{
            state.user=user;
        },
        setAccessToken:(state,token)=>{
            state.access_token=token
        },
        logout:(state)=>{
            state.user={};
            state.access_token=''
        }
    },
    actions: {
        logout:(context)=>{
            context.commit('logout');
        }
    }
});
