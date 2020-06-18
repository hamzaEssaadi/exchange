<template>
    <div class="step-body">
        <h1>Step4</h1>
        <form action="">
            <input type="checkbox" v-model="pass"/>
            <input type="text" v-model="name4">

            <input type="file" accept="image/*" @change="selectImage">
            <div class="image">
                <img class="loader" :src="img" alt="">
            </div>


            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ex, sequi error. Aliquam assumenda dolor
                nostrum.</p>

            <button id="next" @click.prevent="validation" class="btn">Finish</button>
            <button id="back" @click.prevent="back" class="btn btn-white prev">Back</button>

        </form>
    </div>
</template>

<script>
    // import {Form} from 'vform'
    // import {objectToFormData} from 'object-to-formdata'


    export default {
        data() {
            return {
                pass: false,
                name4: '',
                img: '',
                // form: new Form(),
                fileData: ''
            }
        },
        methods: {
            selectImage(e) {
                this.fileData = e.target.files[0];
                // this.img = URL.createObjectURL(file);
            },
            validation() {
                if (!this.pass) {
                    alert('validation has beenn failed')
                } else {

                    // this.form.imageData = this.fileData;
                    // this.form.submit('post', window.url_api + '/store', {
                    //     // Transform form data to FormData
                    //     transformRequest: [function (data, headers) {
                    //         return objectToFormData(data)
                    //     }],
                    //
                    //     onUploadProgress: e => {
                    //         // Do whatever you want with the progress event
                    //         // console.log(e)
                    //     }
                    // })
                    //     .then(({data}) => {
                    //         this.img = data.image_path;
                    //     })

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

<style>
    input {
        display: block;
        margin: auto;
    }

    .image {
        width: 100px;
        height: 100px;
        background: red;
        margin: auto;
        position: relative;
    }
    .image img{
        width: 100%;
        height: 100%;
    }




</style>