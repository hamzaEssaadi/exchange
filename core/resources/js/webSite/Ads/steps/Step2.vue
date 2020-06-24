<template>
    <div class="step-body">
        <div class="step-title">
            <img src="/template/img/threeBalls.svg" alt="">
            <h2>Décrivez-nous votre annonce</h2>
        </div>
        <form action="">
            <div class="form-group">
                <label for="title" class="required">Titre de l'annonce</label>
                <input type="text" class="form-input" :class="{'form-input-error':form.errors.has('title')}" v-model="title" name="title" id="title">
                <has-error class="error-text" :form="form" field="title"></has-error>
            </div>
            <div class="form-group">
                <label for="exchange_width">Que voulez-vous à la place?</label>
                <input   type="text" v-model="exchange_width" class="form-input" id="exchange_width" name="exchange_width">
            </div>
            <div class="form-group" style="display: flex;flex-direction: column">
                <label for="description" class="required">Description de l'annonce</label>
                <textarea :class="{'form-input-error':form.errors.has('description')}"  v-model="description" style="resize: vertical" rows="10" type="text" class="form-input" id="description"
                          name="description"></textarea>
                <has-error class="error-text" :form="form" field="description"></has-error>
            </div>
            <div class="price">
                <div class="form-group">
                    <label for="min" class="required">Le prix minimum de votre pièce (DH)</label>
                    <input :class="{'form-input-error':form.errors.has('min')}" type="number" v-model="min" placeholder="0" class="form-input" id="min" name="min">
                    <has-error  class="error-text" :form="form" field="min"></has-error>
                </div>
                <div class="form-group">
                    <label for="max" class="required">Le prix maximum de votre pièce (DH)</label>
                    <input :class="{'form-input-error':form.errors.has('max')}" type="number" v-model="max" placeholder="0" class="form-input" id="max" name="max">
                    <has-error class="error-text" :form="form" field="max"></has-error>

                </div>
            </div>

        </form>
        <button id="next" @click.prevent="validation" class="btn">Continuer</button>
        <button id="back" @click.prevent="back" class="btn btn-white prev">Retour</button>

    </div>
</template>

<script>

    import {Form, HasError} from 'vform' ;
    export default {
        components:{Form,HasError},
        data() {
            return {
                title: '',
                exchange_width: '',
                min:0,
                max:0,
                description:'',
                form:new Form()
            }
        },
        methods: {
            validation() {
                this.form.title=this.title;
                this.form.exchange_width=this.exchange_width;
                this.form.min=this.min;
                this.form.max=this.max;
                this.form.description=this.description;
                this.form.post('/ad/step2').then(res=>{
                    EventBus.$emit('step-pass',{
                        step:2,
                        data:{
                            title:this.title,
                            description:this.description,
                            min:this.min,
                            max:this.max,
                            exchange_width: this.exchange_width
                        }
                    })
                }).catch(error=>console.log(error))
            },
            back() {
                window.EventBus.$emit('step-back');
            }
        },
        computed: {

        }
    }
</script>

<style scoped>
    .error-text{
        clear: both;
    }
    form {
        margin-top: 2rem;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        text-align: left;
        padding: 0 4rem;
        padding-bottom: 4rem;
    }

    .form-group *:nth-child(2) {
        float: left;
    }

    .price {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .form-group {
        margin: 0;
    }

    form .form-group {
        margin-bottom: .4rem;

    }


</style>