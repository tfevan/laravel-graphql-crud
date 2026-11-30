import { provideApolloClient } from '@vue/apollo-composable'
import { createPinia } from 'pinia'
import { createApp } from 'vue'
import App from '@/App.vue'
import { apolloClient } from '@/lib/apollo'
import { router } from '@/router'

provideApolloClient(apolloClient)

createApp(App).use(createPinia()).use(router).mount('#app')
