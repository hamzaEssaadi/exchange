const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.setPublicPath('../');
mix.js('resources/js/app.js', 'js')
    .sass('resources/sass/app.scss', 'css').
     js('resources/js/webSite/Ads/stepper.js', 'template/js/pages').
     sass('resources/sass/webSite/stepper.scss', 'template/css/pages');