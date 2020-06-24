<template>
    <div class="container">
        <div class="stepper">
            <div class="header">
                <div class="step-icon" :class="{'active':currentStep==1}"><span class="step-count">1</span><span
                        class="step-title">Commencez par
                        l’essentiel</span></div>
                <div class="step-icon" :class="{'active':currentStep==2}"><span class="step-count">2</span><span
                        class="step-title">Décrivez-nous votre annonce</span></div>
                <div class="step-icon" :class="{'active':currentStep==3}"><span class="step-count">3</span><span
                        class="step-title">Photos</span></div>
                <div class="step-icon" :class="{'active':currentStep==4}"><span class="step-count">4</span><span
                        class="step-title">Vos informations</span></div>
            </div>
            <div class="body">
                <!-- <step1 v-if="currentStep==1"></step1>
                <step2 v-if="currentStep==2"></step2> -->
                <keep-alive>
                    <component :is="steps[currentStep-1]"></component>
                </keep-alive>
            </div>
        </div>
    </div>
</template>

<script>

    import Step1 from "./steps/Step1"
    import Step2 from "./steps/Step2"
    import Step3 from "./steps/Step3"
    import Step4 from './steps/Step4'

    export default {
        name: 'Stepper',
        components: {
            Step1, Step2, Step3, Step4
        },
        data() {
            return {
                currentStep: 4,
                steps: ['Step1', 'Step2', 'Step3', 'Step4'],
                advert: {
                    city: null,
                    category: null,
                    title: '',
                    description: '',
                    min: 0,
                    max: 0,
                    exchange_width: '',
                    photos:[]
                }

            }
        },
        created() {

            window.EventBus.$on('step-pass', (info) => {
                if (info.step === 1) {
                    this.advert.city = info.data.city;
                    this.advert.category = info.data.category;
                }
                else if (info.step === 2) {
                    this.advert.title = info.data.title;
                    this.advert.description = info.data.description;
                    this.advert.min = info.data.min;
                    this.advert.max = info.data.max;
                    this.advert.exchange_width = info.data.exchange_width;
                }
                else if(info.step===3){
                    this.advert.photos=info.data.photos;
                }
                this.currentStep++;
            });
            window.EventBus.$on('step-back', () => {
                this.currentStep--;
            })
        }
    }
</script>

<style>
    #stepper {
        font-family: Avenir, Helvetica, Arial, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-align: center;
        color: #2c3e50;
        margin-top: 60px;
    }

    .step-title {
        margin-top: 1rem;
        display: flex;
        justify-content: center;
        align-content: center;
    }

    .step-title h2 {
        font-size: 48px;
        font-weight: 200;
        text-transform: uppercase;
        align-self: center;
        padding-left: 20px;
    }
</style>
