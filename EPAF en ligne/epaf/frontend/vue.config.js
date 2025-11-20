const { createProxyMiddleware } = require('http-proxy-middleware')

module.exports = {
  devServer: {
     historyApiFallback: true,
    before: function(app) {
      app.use('/api', createProxyMiddleware({
        target: process.env.VUE_APP_API_URL,
        //target: 'https://epaf.guot.cg/api/public',
        changeOrigin: true
      }))

    }
  }
}