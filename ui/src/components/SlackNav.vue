<script setup>
// The tabs shared by the plugin's pages; each tab shows only when the viewer
// may open it (the server checks again).
import { computed } from 'vue';
import { t } from '../i18n.js';

const { Inertia: { Link } } = window.Inventoros;

const props = defineProps({
    current: { type: String, required: true },
    urls: { type: Object, required: true },
    can: { type: Object, default: () => ({ manage: false, viewLog: false }) },
});

const tabs = computed(() => [
    { key: 'settings', label: t('nav.channels'), show: props.can.manage },
    { key: 'rules', label: t('nav.rules'), show: props.can.manage },
    { key: 'log', label: t('nav.log'), show: props.can.viewLog || props.can.manage },
    { key: 'account', label: t('nav.account'), show: true },
].filter((tab) => tab.show));
</script>

<template>
    <nav class="slack-tabs" :aria-label="t('settings.title')">
        <Link
            v-for="tab in tabs"
            :key="tab.key"
            :href="urls[tab.key]"
            class="slack-tab ds-focus-ring"
            :class="{ 'slack-tab--current': tab.key === current }"
            :aria-current="tab.key === current ? 'page' : undefined"
        >
            {{ tab.label }}
        </Link>
    </nav>
</template>
