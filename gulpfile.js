const { src, dest, pipe, series } = require('gulp');
const zip = require('gulp-zip');
const clean = require('gulp-clean');

function clean_files() {
    return src([
        '**/.git',
    ])
    .pipe(clean());
} 

const ignode_files = [
    '**/**/*',
    '!scripts/**',
    '!**/.gitignore',
    '!**/.git',
    '!node_modules/**',
    '!build/*.js.map',
    '!**/package.json', 
    '!**/package-lock.json', 
    '!**/gulpfile.js',
    '!production/**',
]

function make_zip() {
    return src([ 
        ...ignode_files]
    ) 
    .pipe(zip('elementor-chart-kit.zip'))
    .pipe(dest('production/web'));
}
function make_zip_marketplace() {
    return src([ 
        ...ignode_files,
        '!admin/license/**']
    ) // Here I'm excluding .min.js files
    .pipe(zip('elementor-chart-kit.zip'))
    .pipe(dest('production/marketplace'));
}

exports.default = series(
    clean_files,
    make_zip,
    make_zip_marketplace
);