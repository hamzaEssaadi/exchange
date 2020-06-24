<template>
    <div class="step-body">
        <div class="step-title">
            <img src="/template/img/threeBalls.svg" alt="">
            <h2>Photos</h2>
        </div>
        <div class="photo-area">
            <h6>Maximum (6 photos)</h6>
            <div class="photos-list">
                <div class="photo-item" :class="{'featured-photo':photo.featured}" v-for="photo in photos">
                    <img :src="photo.path"
                         alt="">
                    <img @click="deleteImage(photo.path)" src="/template/img/icons/close-icon.svg" class="close-icon"
                         alt="">
                    <div class="action" @click="makeFeatured(photo)">
                        <img v-if="photo.featured" src="/template/img/icons/check.svg" style="width: 36px;height: 36px" alt="">
                        <img v-else src="/template/img/icons/circle.svg" style="width: 36px;height: 36px" alt="">
                        <p>Photo principal</p>
                    </div>
                </div>
                <div class="photo-uploader" :class="{'loading':form.busy}" v-if="canAddNewPhoto">
                    <input type="file" :disabled="form.busy"  accept="image/*" id="uploader" @change="selectImage">
                    <div class="lds-dual-ring" style="display: none"></div>
                    <has-error class="error-text" :form="form" field="imageData"></has-error>
                </div>
            </div>

        </div>
        <button id="next" @click.prevent="validation" class="btn">Continuer</button>
        <button id="back" @click.prevent="back" class="btn btn-white prev">Retour</button>
    </div>
</template>

<script>
    import {Form, HasError} from 'vform' ;
    import objectToFormData from 'object-to-formdata';


    export default {
        components: {Form, HasError},
        data() {
            return {
                photos: [],
                photo: {
                    path: '',
                    featured: false
                },
                form: new Form()
            }
        },
        methods: {
            selectImage(e) {
                this.form.imageData = e.target.files[0];
                this.form.submit('post', '/ad/upload-temporary', {
                    // Transform form data to FormData
                    transformRequest: [function (data, headers) {
                        return objectToFormData(data)
                    }],

                    onUploadProgress: e => {
                        // Do whatever you want with the progress event
                        // console.log(e)
                    }
                })
                    .then((res) => {
                        this.photos.push({
                            'path': res.data,
                            'featured': !this.isExistFeatured,
                            'name': res.data.replace(/^.*[\\\/]/, '')
                        });
                    }).catch(error => console.log(error))
            },
            validation() {
                this.form.clear();
                this.form.photos=this.photos;
                this.form.post('/ad/step3').then(res=>{
                    EventBus.$emit('step-pass',{
                        step:3,
                        data:{
                            photos: this.photos
                        }
                    })
                }).catch(error=>console.log(error));
            },
            back() {
                window.EventBus.$emit('step-back');
            },
            deleteImage(path) {
                this.form.name = path.replace(/^.*[\\\/]/, '');
                this.form.delete('/ad/delete-photo').then(res => {
                    let deletedPhoto = this.photos.find(photo => photo.name === res.data);
                    deletedPhoto = typeof deletedPhoto === 'undefined' ? null : deletedPhoto;
                    if (deletedPhoto) {
                        let index = this.photos.indexOf(deletedPhoto);
                        if (index > -1) {
                            this.photos.splice(index, 1);
                            this.makeFeatured();
                        }
                    }
                }).catch(error => console.log(error))
            },
            makeFeatured(photo=null){
                if(photo){
                    this.photos.map(pht=>{
                        pht.featured=false;
                    });
                    photo.featured=true;
                }
                else if(this.photos.length > 0) {
                    if (this.photos.filter(photo => photo.featured).length === 0) {
                        this.photos[0].featured = true;
                    }
                }
            }
        },
        computed: {
            canAddNewPhoto() {
                return this.photos.length < 6 ;
            },
            isExistFeatured() {
                return 0 < this.photos.filter((photo) => photo.featured).length;
            }
        }
    }
</script>

<style>

    .featured-photo {
        border: 3px solid #1844FC;
        border-radius: 6px;
    }

    .photo-item {
        margin-top: 6px;
        width: 165px;
        height: 170px;
        margin-right: 10px;
        position: relative;
    }

    .photo-item .action {
        position: absolute;
        color: white;
        bottom: 3px;
        left: 0;
        text-align: center;
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    .photo-item .action p{
        padding: 0;
        margin: 0;
        font-size: 15px;
    }

    .photo-item .close-icon {
        position: absolute;
        right: 3px;
        top: 3px;
        width: 25px;
        height: 25px;
        border-radius: 5px;
        cursor: pointer;
    }

    .photo-item img {
        width: 100%;
        height: 100%;
    }

    .photos-list {
        display: flex;
        /*justify-content: space-around;*/
        flex-wrap: wrap;
    }

    #uploader {
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .photos-list {
        margin-top: 2rem;
    }

    .photo-uploader {
        margin-top: 6px;
        width: 165px;
        height: 170px;
        background-color: #e4e4e7;
        position: relative;
        cursor: pointer;
        background-image: url('/template/img/icons/camera-plus.svg');
        background-repeat: no-repeat;
        background-position: center;
        background-size: 50px 50px;
    }

    .photo-uploader i {
        position: absolute;
        display: block;
        left: 50%;
        top: 50%;
        color: #1844FC;
        font-size: 40px;
        transform: translate(-50%, -50%);
    }

    .photo-uploader i span {
        display: block;
        font-size: 18px;
        margin-top: 10px;
    }

    .photo-area {
        padding-bottom: 5rem;
        margin: 0 3rem;
    }

    h6 {
        margin-top: 1rem;
        font-weight: 200;
    }

    .loading{
        background-image:  none ;
    }

    .loading .lds-dual-ring{
        display: block !important;
        position: absolute;
        margin: auto;
        top: 46%;
        left: 43%;
        transform: translate(-50%,-50%);
    }



















    .lds-dual-ring {
        display: inline-block;
        width: 40px;
        height: 40px;
    }
    .lds-dual-ring:after {
        content: " ";
        display: block;
        width: 32px;
        height: 32px;
        margin: 8px;
        border-radius: 50%;
        border: 6px solid #1844FC;
        border-color: #1844FC transparent #1844FC transparent;
        animation: lds-dual-ring 1.2s linear infinite;
    }
    @keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

</style>