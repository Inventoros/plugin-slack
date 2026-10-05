<script setup>
// Link the signed-in user's Slack account (confirmed by the Slack member in
// a direct message) so approval buttons act as this user.
import { t } from '../i18n.js';
import SlackNav from '../components/SlackNav.vue';

const {
    layouts: { AppLayout },
    Inertia: { Head, router, useForm },
    ui: { PageHeader, Button },
} = window.Inventoros;

const props = defineProps({
    title: { type: String, default: 'My Slack account' },
    connections: { type: Array, default: () => [] },
    links: { type: Array, default: () => [] },
    member: { type: String, default: '' },
    urls: { type: Object, required: true },
    can: { type: Object, default: () => ({ manage: false, viewLog: false }) },
});

const form = useForm({ connection_id: props.connections[0]?.id ?? null, member: props.member });

const submit = () => form.post(`${props.urls.actions}/links`, { preserveScroll: true });
const unlink = (link) => router.delete(`${props.urls.actions}/links/${link.id}`, { preserveScroll: true });
const when = (iso) => (iso ? new Date(iso).toLocaleString(document.documentElement.lang || undefined) : '');
</script>

<template>
    <Head :title="title" />
    <AppLayout>
        <div class="slack-page">
            <PageHeader :title="t('account.title')" :description="t('account.description')" />
            <SlackNav current="account" :urls="urls" :can="can" />

            <section class="slack-section" aria-labelledby="slack-links-title">
                <h2 id="slack-links-title" class="slack-section-title">{{ t('account.linked') }}</h2>
                <div class="slack-table-wrap">
                    <table v-if="links.length" class="slack-table">
                        <tbody>
                            <tr v-for="link in links" :key="link.id">
                                <td>{{ link.connection }}</td>
                                <td class="slack-mono">{{ link.slack_user_id }}</td>
                                <td class="slack-muted">{{ when(link.created_at) }}</td>
                                <td>
                                    <div class="slack-row-actions">
                                        <Button size="sm" variant="ghost" @click="unlink(link)">{{ t('account.unlink') }}</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="slack-empty">{{ t('account.none') }}</p>
                </div>
            </section>

            <section class="slack-section" aria-labelledby="slack-link-title">
                <h2 id="slack-link-title" class="slack-section-title">{{ t('account.link') }}</h2>
                <p class="slack-help">{{ t('account.how') }}</p>

                <p v-if="!connections.length" class="slack-notice">{{ t('account.noApps') }}</p>

                <form v-else class="slack-table-wrap slack-form" @submit.prevent="submit">
                    <div class="slack-grid">
                        <div class="slack-field">
                            <label for="slack-link-app">{{ t('account.app') }}</label>
                            <select id="slack-link-app" v-model="form.connection_id" class="slack-select" required>
                                <option v-for="connection in connections" :key="connection.id" :value="connection.id">
                                    {{ connection.name }}<template v-if="connection.team_name"> ({{ connection.team_name }})</template>
                                </option>
                            </select>
                            <span v-if="form.errors.connection_id" class="slack-field-error">{{ form.errors.connection_id }}</span>
                        </div>
                        <div class="slack-field">
                            <label for="slack-link-member">{{ t('account.member') }}</label>
                            <input id="slack-link-member" v-model="form.member" class="slack-input slack-mono" required pattern="[UW][A-Z0-9]{2,30}" placeholder="U0123ABCD" />
                            <span class="slack-field-help">{{ t('account.memberHelp') }}</span>
                            <span v-if="form.errors.member" class="slack-field-error">{{ form.errors.member }}</span>
                        </div>
                    </div>
                    <div class="slack-form-actions">
                        <Button type="submit" :loading="form.processing">{{ t('account.send') }}</Button>
                    </div>
                </form>
            </section>
        </div>
    </AppLayout>
</template>
