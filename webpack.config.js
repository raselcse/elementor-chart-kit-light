const path = require('path');

module.exports = {
  mode: 'development',
  cache: false, 
  entry: {
    admin: path.resolve(__dirname, 'scripts/admin.js'),
    client: path.resolve(__dirname, 'scripts/client.js'),
    builderXAxis: path.resolve(__dirname, 'scripts/customFields/x_axis.js'),
    builderYAxis: path.resolve(__dirname, 'scripts/customFields/y_axis.js'),
    builderDbTable: path.resolve(__dirname, 'scripts/customFields/db_table.js'),
    builderDbClm: path.resolve(__dirname, 'scripts/customFields/db_column.js'),
    builderDbClm: path.resolve(__dirname, 'scripts/customFields/db_column.js'),
    builderColorRange: path.resolve(__dirname, 'scripts/customFields/color_scale.js'),
  },
  output: {
    path: path.resolve(__dirname, 'build'),
    filename: '[name].js',
    clean: true,
  },
  devtool: 'source-map', 
  devServer: {
    static: {
      directory: path.resolve(__dirname, 'build'),
    },
    port: 9632,
    // hot: true,
    // compress: true,
    // historyApiFallback: true,
    devMiddleware: {
      writeToDisk: true, // Forces files to be written to disk
    },
    allowedHosts: 'all',
  },
  
  module: {
    rules: [
    //   {
    //     test: /\.scss$/,
    //     use: ['style-loader', 'css-loader', 'sass-loader'],
    //   },
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-env'],
          },
        },
      },
    //   {
    //     test: /\.(png|svg|jpg|jpeg|gif)$/i,
    //     type: 'asset/resource',
    //   },
    ],
  },
  plugins: [
  ],
};
