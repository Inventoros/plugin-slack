<script setup>
// Slack apps (bot token, signing secret) and channels (incoming webhooks or
// bot channels). Secrets are write-only here: the page only ever receives
// masked values.
import { computed, ref } from 'vue';
import { t } from '../i18n.js';
import SlackNav from '../components/SlackNav.vue';

const {
    layouts: { AppLayout },
    Inertia: { Head, router, useForm },
    ui: { PageHeader, Button, Badge, Modal },
} = window.Inventoros;

const props = defineProps({
    title: { type: String, default: 'Slack' },
    connections: { type: Array, default: () => [] },
    channels: { type: Array, default: () => [] },
    limited: { type: Object, default: () => ({}) },
    urls: { type: Object, required: true },
    can: { type: Object, default: () => ({ manage: true, viewLog: true }) },
});

const when = (iso) => (iso ? new Date(iso).toLocaleString(document.documentElement.lang || undefined) : t('common.never'));
const limitedEvents = computed(() => Object.keys(props.limited).map((type) => t(`events.${type}`)).join(', '));
const connectionName = (id) => props.connections.find((c) => c.id === id)?.name ?? '';
const botConnections = computed(() => props.connections.filter((c) => c.has_bot_token));

// ----- connections -----
const connectionModal = ref(false);
const editingConnection = ref(null);
const connectionForm = useForm({ name: '', bot_token: '', signing_secret: '', interactive: false });

const openConnection = (connection = null) => {
    editingConnection.value = connection;
    connectionForm.clearErrors();
    connectionForm.name = connection?.name ?? '';
    connectionForm.bot_token = '';
    connectionForm.signing_secret = '';
    connectionForm.interactive = connection?.interactive ?? false;
    connectionModal.value = true;
};

const saveConnection = () => {
    const options = { preserveScroll: true, onSuccess: () => { connectionModal.value = false; } };
    if (editingConnection.value) {
        connectionForm.put(`${props.urls.actions}/connections/${editingConnection.value.id}`, options);
    } else {
        connectionForm.post(`${props.urls.actions}/connections`, options);
    }
};

const verifyConnection = (connection) => router.post(`${props.urls.actions}/connections/${connection.id}/verify`, {}, { preserveScroll: true });
const deleteConnection = (connection) => {
    if (window.confirm(t('common.confirmDelete', { name: connection.name }))) {
        router.delete(`${props.urls.actions}/connections/${connection.id}`, { preserveScroll: true });
    }
};

// ----- channels -----
const channelModal = ref(false);
const editingChannel = ref(null);
const channelForm = useForm({ name: '', kind: 'webhook', webhook_url: '', connection_id: null, slack_channel: '', rate_per_minute: 20, is_active: true });

const openChannel = (channel = null) => {
    editingChannel.value = channel;
    channelForm.clearErrors();
    channelForm.name = channel?.name ?? '';
    channelForm.kind = channel?.kind ?? 'webhook';
    channelForm.webhook_url = '';
    channelForm.connection_id = channel?.connection_id ?? null;
    channelForm.slack_channel = channel?.slack_channel ?? '';
    channelForm.rate_per_minute = channel?.rate_per_minute ?? 20;
    channelForm.is_active = channel?.is_active ?? true;
    channelModal.value = true;
};

const saveChannel = () => {
    const options = { preserveScroll: true, onSuccess: () => { channelModal.value = false; } };
    if (editingChannel.value) {
        channelForm.put(`${props.urls.actions}/channels/${editingChannel.value.id}`, options);
    } else {
        channelForm.post(`${props.urls.actions}/channels`, options);
    }
};

const testChannel = (channel) => router.post(`${props.urls.actions}/channels/${channel.id}/test`, {}, { preserveScroll: true });
const deleteChannel = (channel) => {
    if (window.confirm(t('common.confirmDelete', { name: channel.name }))) {
        router.delete(`${props.urls.actions}/channels/${channel.id}`, { preserveScroll: true });
    }
};

const health = (channel) => {
    if (channel.consecutive_failures > 0) {
        return { variant: 'danger', label: t('settings.failing', { count: channel.consecutive_failures }) };
    }
    if (channel.last_success_at) {
        return { variant: 'success', label: t('settings.healthy') };
    }
    return { variant: 'neutral', label: t('settings.unused') };
};

const copy = (text) => navigator.clipboard?.writeText(text);
</script>

<template>
    <Head :title="title" />
    <AppLayout>
        <div class="slack-page">
            <PageHeader :title="t('settings.title')" :description="t('settings.description')" />
            <SlackNav current="settings" :urls="urls" :can="can" />

            <div v-if="limitedEvents" class="slack-notice" role="status">
                <strong>{{ t('limited.title') }}</strong>
                {{ t('limited.body', { events: limitedEvents }) }}
            </div>

            <section class="slack-section" aria-labelledby="slack-channels-title">
                <div class="slack-section-head">
                    <div>
                        <h2 id="slack-channels-title" class="slack-section-title">{{ t('settings.channels') }}</h2>
                        <p class="slack-help">{{ t('settings.channelsHelp') }}</p>
                    </div>
                    <Button @click="openChannel()">{{ t('settings.addChannel') }}</Button>
                </div>

                <div class="slack-table-wrap">
                    <table v-if="channels.length" class="slack-table">
                        <thead>
                            <tr>
                                <th>{{ t('settings.name') }}</th>
                                <th>{{ t('settings.target') }}</th>
                                <th>{{ t('settings.rate') }}</th>
                                <th>{{ t('settings.health') }}</th>
                                <th>{{ t('settings.rulesCount') }}</th>
                                <th><span class="slack-visually-hidden">{{ t('common.edit') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="channel in channels" :key="channel.id">
                                <td>
                                    <div>{{ channel.name }}</div>
                                    <div class="slack-muted">
                                        {{ channel.kind === 'bot' ? t('settings.kindBot') : t('settings.kindWebhook') }}
                                        <span v-if="!channel.is_active"> · {{ t('common.inactive') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span v-if="channel.kind === 'bot'" class="slack-mono">{{ channel.slack_channel }} · {{ connectionName(channel.connection_id) }}</span>
                                    <span v-else class="slack-mono">{{ channel.webhook_mask }}</span>
                                </td>
                                <td>{{ channel.rate_per_minute }}</td>
                                <td>
                                    <Badge :variant="health(channel).variant" size="sm" dot>{{ health(channel).label }}</Badge>
                                    <div v-if="channel.last_success_at" class="slack-muted">{{ t('settings.lastSuccess', { when: when(channel.last_success_at) }) }}</div>
                                    <div v-if="channel.last_error && channel.consecutive_failures" class="slack-error">{{ channel.last_error }}</div>
                                </td>
                                <td>{{ channel.rules_count }}</td>
                                <td>
                                    <div class="slack-row-actions">
                                        <Button size="sm" variant="secondary" @click="testChannel(channel)">{{ t('settings.sendTest') }}</Button>
                                        <Button size="sm" variant="ghost" @click="openChannel(channel)">{{ t('common.edit') }}</Button>
                                        <Button size="sm" variant="ghost" @click="deleteChannel(channel)">{{ t('common.delete') }}</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="slack-empty">{{ t('settings.noChannels') }}</p>
                </div>
            </section>

            <section class="slack-section" aria-labelledby="slack-apps-title">
                <div class="slack-section-head">
                    <div>
                        <h2 id="slack-apps-title" class="slack-section-title">{{ t('settings.connections') }}</h2>
                        <p class="slack-help">{{ t('settings.connectionsHelp') }}</p>
                    </div>
                    <Button variant="secondary" @click="openConnection()">{{ t('settings.addConnection') }}</Button>
                </div>

                <div class="slack-table-wrap">
                    <table v-if="connections.length" class="slack-table">
                        <thead>
                            <tr>
                                <th>{{ t('settings.name') }}</th>
                                <th>{{ t('settings.workspace') }}</th>
                                <th>{{ t('settings.botToken') }}</th>
                                <th>{{ t('settings.interactive') }}</th>
                                <th><span class="slack-visually-hidden">{{ t('common.edit') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="connection in connections" :key="connection.id">
                                <td>{{ connection.name }}</td>
                                <td>
                                    <div>{{ connection.team_name || '-' }}</div>
                                    <Badge v-if="connection.verified_at" variant="success" size="sm" dot>{{ t('settings.verified') }}</Badge>
                                    <Badge v-else variant="warning" size="sm" dot>{{ t('settings.notVerified') }}</Badge>
                                    <div v-if="connection.last_error" class="slack-error">{{ connection.last_error }}</div>
                                </td>
                                <td><span class="slack-mono">{{ connection.bot_token_mask || t('settings.missing') }}</span></td>
                                <td>
                                    <div>{{ connection.accepts_interactions ? t('common.active') : t('common.inactive') }}</div>
                                    <div v-if="connection.accepts_interactions" class="slack-copy">
                                        <span class="slack-mono">{{ connection.interaction_url }}</span>
                                        <Button size="sm" variant="ghost" :aria-label="t('settings.interactionUrl')" @click="copy(connection.interaction_url)">⧉</Button>
                                    </div>
                                </td>
                                <td>
                                    <div class="slack-row-actions">
                                        <Button size="sm" variant="secondary" @click="verifyConnection(connection)">{{ t('settings.verify') }}</Button>
                                        <Button size="sm" variant="ghost" @click="openConnection(connection)">{{ t('common.edit') }}</Button>
                                        <Button size="sm" variant="ghost" @click="deleteConnection(connection)">{{ t('common.delete') }}</Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <p v-else class="slack-empty">{{ t('settings.noConnections') }}</p>
                </div>
            </section>

            <Modal :show="channelModal" max-width="lg" @close="channelModal = false">
                <form class="slack-form" @submit.prevent="saveChannel">
                    <h2 class="slack-form-title">{{ editingChannel ? t('settings.editChannel') : t('settings.addChannel') }}</h2>

                    <div class="slack-field">
                        <label for="slack-channel-name">{{ t('settings.name') }}</label>
                        <input id="slack-channel-name" v-model="channelForm.name" class="slack-input" required maxlength="120" />
                        <span v-if="channelForm.errors.name" class="slack-field-error">{{ channelForm.errors.name }}</span>
                    </div>

                    <div class="slack-field">
                        <label for="slack-channel-kind">{{ t('settings.kind') }}</label>
                        <select id="slack-channel-kind" v-model="channelForm.kind" class="slack-select">
                            <option value="webhook">{{ t('settings.kindWebhook') }}</option>
                            <option value="bot" :disabled="!botConnections.length">{{ t('settings.kindBot') }}</option>
                        </select>
                    </div>

                    <div v-if="channelForm.kind === 'webhook'" class="slack-field">
                        <label for="slack-channel-url">{{ t('settings.webhookUrl') }}</label>
                        <input id="slack-channel-url" v-model="channelForm.webhook_url" class="slack-input slack-mono" type="url" autocomplete="off" spellcheck="false"
                            :placeholder="editingChannel?.webhook_mask || 'https://hooks.slack.com/services/...'" :required="!editingChannel || editingChannel.kind !== 'webhook'" />
                        <span class="slack-field-help">{{ t('settings.webhookUrlHelp') }}<template v-if="editingChannel?.kind === 'webhook'"> {{ t('common.keepBlank') }}</template></span>
                        <span v-if="channelForm.errors.webhook_url" class="slack-field-error">{{ channelForm.errors.webhook_url }}</span>
                    </div>

                    <div class="slack-field">
                        <label for="slack-channel-connection">{{ t('settings.connection') }}</label>
                        <select id="slack-channel-connection" v-model="channelForm.connection_id" class="slack-select">
                            <option :value="null">{{ t('common.none') }}</option>
                            <option v-for="connection in (channelForm.kind === 'bot' ? botConnections : connections)" :key="connection.id" :value="connection.id">{{ connection.name }}</option>
                        </select>
                        <span v-if="channelForm.kind === 'webhook'" class="slack-field-help">{{ t('settings.connectionWebhookHelp') }}</span>
                        <span v-if="channelForm.errors.connection_id" class="slack-field-error">{{ channelForm.errors.connection_id }}</span>
                    </div>

                    <div v-if="channelForm.kind === 'bot'" class="slack-field">
                        <label for="slack-channel-slack">{{ t('settings.slackChannel') }}</label>
                        <input id="slack-channel-slack" v-model="channelForm.slack_channel" class="slack-input slack-mono" maxlength="80" required placeholder="C0123ABC" />
                        <span class="slack-field-help">{{ t('settings.slackChannelHelp') }}</span>
                        <span v-if="channelForm.errors.slack_channel" class="slack-field-error">{{ channelForm.errors.slack_channel }}</span>
                    </div>

                    <div class="slack-grid">
                        <div class="slack-field">
                            <label for="slack-channel-rate">{{ t('settings.rate') }}</label>
                            <input id="slack-channel-rate" v-model.number="channelForm.rate_per_minute" class="slack-input" type="number" min="1" max="60" />
                            <span class="slack-field-help">{{ t('settings.rateHelp') }}</span>
                        </div>
                        <label class="slack-check">
                            <input v-model="channelForm.is_active" type="checkbox" />
                            <span>{{ t('common.active') }}</span>
                        </label>
                    </div>

                    <div class="slack-form-actions">
                        <Button variant="ghost" @click="channelModal = false">{{ t('common.cancel') }}</Button>
                        <Button type="submit" :loading="channelForm.processing">{{ channelForm.processing ? t('common.saving') : t('common.save') }}</Button>
                    </div>
                </form>
            </Modal>

            <Modal :show="connectionModal" max-width="lg" @close="connectionModal = false">
                <form class="slack-form" @submit.prevent="saveConnection">
                    <h2 class="slack-form-title">{{ editingConnection ? t('settings.editConnection') : t('settings.addConnection') }}</h2>

                    <div class="slack-field">
                        <label for="slack-connection-name">{{ t('settings.name') }}</label>
                        <input id="slack-connection-name" v-model="connectionForm.name" class="slack-input" required maxlength="120" />
                        <span v-if="connectionForm.errors.name" class="slack-field-error">{{ connectionForm.errors.name }}</span>
                    </div>

                    <div class="slack-field">
                        <label for="slack-connection-token">{{ t('settings.botToken') }}</label>
                        <input id="slack-connection-token" v-model="connectionForm.bot_token" class="slack-input slack-mono" type="password" autocomplete="off"
                            :placeholder="editingConnection?.bot_token_mask || 'xoxb-...'" :required="!editingConnection" />
                        <span class="slack-field-help">{{ t('settings.botTokenHelp') }}<template v-if="editingConnection"> {{ t('common.keepBlank') }}</template></span>
                        <span v-if="connectionForm.errors.bot_token" class="slack-field-error">{{ connectionForm.errors.bot_token }}</span>
                    </div>

                    <div class="slack-field">
                        <label for="slack-connection-secret">{{ t('settings.signingSecret') }}</label>
                        <input id="slack-connection-secret" v-model="connectionForm.signing_secret" class="slack-input slack-mono" type="password" autocomplete="off"
                            :placeholder="editingConnection?.has_signing_secret ? t('settings.stored') : t('common.optional')" />
                        <span class="slack-field-help">{{ t('settings.signingSecretHelp') }}<template v-if="editingConnection"> {{ t('common.keepBlank') }}</template></span>
                        <span v-if="connectionForm.errors.signing_secret" class="slack-field-error">{{ connectionForm.errors.signing_secret }}</span>
                    </div>

                    <label class="slack-check">
                        <input v-model="connectionForm.interactive" type="checkbox" />
                        <span>
                            {{ t('settings.interactive') }}
                            <span class="slack-field-help" style="display: block">{{ t('settings.interactiveHelp') }}</span>
                        </span>
                    </label>

                    <div class="slack-form-actions">
                        <Button variant="ghost" @click="connectionModal = false">{{ t('common.cancel') }}</Button>
                        <Button type="submit" :loading="connectionForm.processing">{{ connectionForm.processing ? t('common.saving') : t('common.save') }}</Button>
                    </div>
                </form>
            </Modal>
        </div>
    </AppLayout>
</template>
