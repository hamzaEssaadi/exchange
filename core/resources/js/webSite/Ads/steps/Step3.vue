<template>
    <div class="step-body">
        <h1>Step3</h1>
        <form action="">
            <input type="checkbox" v-model="pass" />
            <input type="text" v-model="name3">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex, sequi error. Aliquam assumenda dolor nostrum.</p>

            <button id="next" @click.prevent="validation" class="btn">Continuer</button>
            <button id="back" @click.prevent="back" class="btn btn-white prev">Back</button>

        </form>
    </div>
</template>

<script>
    export default {
        data(){
            return{
                pass:false,
                name3:''
            }
        },
        methods:{
            validation(){
                if(!this.pass){
                    alert('validation has beenn failed')
                }
                else{
                    window.EventBus.$emit('step-pass');
                }
            },
            back(){
                window.EventBus.$emit('step-back');
            }
        },
        computed:{
            isValid(){
                return this.pass;
            }
        }
    }
</script>

<style>
    input{
        display: block;
        margin: auto;

    }
</style>