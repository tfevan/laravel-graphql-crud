import { provideApolloClient } from "@vue/apollo-composable";
import { createApp } from "vue";
import App from "@/App.vue";
import { apolloClient } from "@/lib/apollo";

provideApolloClient(apolloClient);

createApp(App).mount("#app");
