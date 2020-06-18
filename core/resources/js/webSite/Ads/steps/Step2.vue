<template>
    <div class="step-body">
        <div class="step-title">
            <img src="/template/img/threeBalls.svg" alt="">
            <h2>Décrivez-nous votre annonce</h2>
        </div>
        <form action="">
            <div class="form-group">
                <label for="title" class="required">Titre de l'annonce</label>
                <input type="text" class="form-input" name="title" id="title">
            </div>
            <div class="form-group">
                <label for="exchange_width" >Que voulez-vous à la place?</label>
                <input type="text" class="form-input" id="exchange_width" name="exchange_width">
            </div>
            <div class="form-group">
                <label for="description" class="required" >Description de votre annonce</label>
                <textarea style="resize: vertical"  rows="10" type="text" class="form-input" id="description" name="description"></textarea>
            </div>
            <div class="price">
                <div class="form-group">
                    <label for="min" class="required">Le prix minimum de votre pièce (DH)</label>
                    <input type="number" placeholder="0" class="form-input" id="min" name="min">
                </div>
                <div class="form-group">
                    <label for="max" class="required">Le prix maximum de votre pièce (DH)</label>
                    <input type="number"  placeholder="0" class="form-input" id="max" name="max">
                </div>
            </div>

        </form>
        <button id="next" @click.prevent="validation" class="btn">Continuer</button>
        <button id="back" @click.prevent="back" class="btn btn-white prev">Back</button>

    </div>
</template>

<script>
    export default {
        data() {
            return {
                pass: false,
                name2: ''
            }
        },
        methods: {
            validation() {
                if (!this.pass) {
                    alert('validation has beenn failed')
                } else {
                    window.EventBus.$emit('step-pass');
                }
            },
            back() {
                window.EventBus.$emit('step-back');
            }
        },
        computed: {
            isValid() {
                return this.pass;
            }
        }
    }
</script>

<style scoped>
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

    .price{
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .form-group{
        margin: 0;
    }

    form  .form-group{
        margin-bottom: .4rem;
    }
</style>