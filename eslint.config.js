import pluginVue from "eslint-plugin-vue";
import {
    defineConfigWithVueTs,
    vueTsConfigs,
} from "@vue/eslint-config-typescript";
import prettier from "eslint-config-prettier";
import globals from "globals";

export default defineConfigWithVueTs(
    {
        ignores: [
            "vendor/**",
            "node_modules/**",
            "public/**",
            "storage/**",
            "bootstrap/cache/**",
        ],
    },
    pluginVue.configs["flat/recommended"],
    vueTsConfigs.recommended,
    prettier,
    {
        languageOptions: {
            globals: { ...globals.browser },
        },
        rules: {
            "vue/multi-word-component-names": "off",
            "vue/block-lang": ["error", { script: { lang: "ts" } }],
            "vue/define-props-declaration": ["error", "type-based"],
            "vue/define-emits-declaration": ["error", "type-based"],
            "@typescript-eslint/no-explicit-any": "warn",
            "@typescript-eslint/no-unused-vars": [
                "warn",
                { argsIgnorePattern: "^_" },
            ],
            "@typescript-eslint/consistent-type-imports": "error",
            "no-console": ["warn", { allow: ["warn", "error"] }],
        },
    },
);
