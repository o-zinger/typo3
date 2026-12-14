const path = require('path');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');

module.exports = {
    mode: 'development',
    devtool: 'inline-source-map',
    watch: true,
    plugins: [new MiniCssExtractPlugin({
        filename: 'packages/typo3v13/Resources/Public/Css/dist/[name].css',
    })],
    entry: {
        Main: './packages/typo3v13/Resources/Private/TypeScript/Projekt.ts'
    },
    output: {
        filename: 'packages/typo3v13/Resources/Public/JavaScript/dist/[name].js',
        path: path.resolve(__dirname, '.'),
    },
    module: {
        rules: [
            {
                test: /\.tsx?$/,
                use: 'ts-loader'
            },
            {
                test: /\.(eot|gif|otf|png|svg|ttf|woff|woff2)(\?v=[0-9]\.[0-9]\.[0-9])?$/,
                loader: 'file-loader',
                options: {
                    outputPath: 'packages/typo3v13/Resources/Public/Images/dist',
                    publicPath: '../../Images/dist'
                },
            },
            {
                test: /\.css$/i,
                use: [MiniCssExtractPlugin.loader, 'css-loader',"postcss-loader"],
            },
            {
                test: /\.s[ac]ss$/i,
                use: [
                    MiniCssExtractPlugin.loader,
                    "css-loader",
                    "sass-loader",
                ],
            },
        ],
    },
    resolve: {
        extensions: ['.tsx', '.ts', '.js'],
    }
};