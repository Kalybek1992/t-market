const mix = require('laravel-mix');

mix.js('becLaravel/resources/js/DynamicProductImage.js', 'public/js')
    .postCss('becLaravel/resources/css/products.css', 'public/css');

