<template>
    <div class="step-body">
        <div class="step-title">
            <img src="/template/img/threeBalls.svg" alt="">
            <h2>Vos informations</h2>
        </div>
        <facebook-login
                v-if="!isLogged"
                class="btn-facebook"
                appId="2510020932661572"
                @login="login"
                @logout="logout"
                :loginLabel="'utilisez votre compte facebook'"
                :logoutLabel="'se déconnecter de facebook'"
                @sdk-loaded="sdkLoaded">
        </facebook-login>

        <div class="or">
            <div class="line"></div>
            <div class="txt">OU BIEN</div>
            <div class="line"></div>
        </div>

        <div class="form" style="margin-top: 1rem">
            <div class="form-group">
                <label for="nom" class="required">Le nom complet</label>
                <input class="form-input" :disabled="isConnected || isLogged" v-model="name" type="text" placeholder="Nom et Prénom"
                       name="nom" id="nom">
            </div>
            <div class="form-group">
                <label for="email" class="required">E-mail</label>
                <input class="form-input" type="email" :disabled="isConnected || isLogged" v-model="email" name="email"
                       placeholder="example@domain.com" id="email">
            </div>
            <div class="form-group">
                <label for="tel" class="required">Télephone</label>
                <input class="form-input" v-model="tel" type="text" placeholder="06XXXXXXXX" name="tel" id="tel">
            </div>
            <div class="form-group" :style="{visibility:isConnected || isLogged?'hidden':'visible'}">
                <label for="password" class="required">Mote de pass</label>
                <input class="form-input" type="password" name="password" id="password">
            </div>
            <div class="form-group">
                <label for="address" class="required">Adresse</label>
                <textarea class="form-input" name="address" id="address" v-model="address"></textarea>
            </div>
        </div>

        <button id="next" @click.prevent="validation" class="btn">Finish</button>
        <button id="back" @click.prevent="back" class="btn btn-white prev">Back</button>
    </div>
</template>

<script>
    import {Form, HasError} from 'vform'
    import FacebookLogin from 'facebook-login-vuejs';

    export default {
        components: {Form, HasError, FacebookLogin},
        data() {
            return {
                isConnected: false,
                FB: null,
                isLogged: false,
                name: '',
                email: '',
                user: {},
                tel:'',
                address:''
            }
        },
        methods: {
            getUserData() {
                this.FB.api('/me', 'GET', {fields: 'id,name,email'},
                    userInformation => {
                        this.personalID = userInformation.id;
                        this.email = userInformation.email;
                        this.name = userInformation.name;
                    }
                )
            },
            sdkLoaded(payload) {
                this.isConnected = payload.isConnected;
                this.FB = payload.FB;
                if(this.isConnected)
                    this.getUserData();
            },
            login() {
                this.isConnected = true;
                this.getUserData();
            },
            logout() {
                this.isConnected = false;
                this.email = '';
                this.name = ''
            },
            validation() {

            },
            back() {
                window.EventBus.$emit('step-back');
            },
        },
        created() {
            this.isLogged = window.isLogged;
            if (this.isLogged){
                this.name=user.name;
                this.email=user.email;
                this.tel=user.tel;
                this.address=user.address;
            }
        },

    }
</script>

<style>

    textarea {
        resize: vertical;
    }

    .form-input::placeholder {
        color: gray;
    }

    .form {
        text-align: left;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        padding-bottom: 3rem;
    }


    .btn-facebook {
        margin-top: 0;
        cursor: pointer;
    }

    .btn-facebook button {
        background-color: #1877F2;
        border-radius: 7px;
        background-image: none !important;
        padding: 1rem;
    }

    .btn-facebook button img {
        width: 19px;
        margin: 5px;
    }


    .or {
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .or .line {
        width: 40%;
        height: 1px;
        border: 1px solid lightgray;
        margin: 0 1rem;
    }

    .or .txt {
        font-size: 18px;
    }


</style>