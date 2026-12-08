<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';

const status = ref(null);
const error = ref(null);

onMounted(async () => {
    try {
        const { data } = await axios.get('/api/status');
        status.value = data;
    } catch (e) {
        error.value = e.message;
    }
});
</script>

<template>
    <h1 class="mb-6 text-2xl font-semibold">Laravel + Vue + MySQL</h1>

    <p v-if="error" class="text-red-600">Could not reach the API: {{ error }}</p>
    <p v-else-if="!status" class="text-gray-500">Loading…</p>

    <dl v-else class="grid grid-cols-[max-content_1fr] gap-x-6 gap-y-2 rounded-lg border border-gray-200 bg-white p-6 text-sm">
        <dt class="text-gray-500">App</dt><dd>{{ status.app }}</dd>
        <dt class="text-gray-500">Laravel</dt><dd>{{ status.laravel }}</dd>
        <dt class="text-gray-500">PHP</dt><dd>{{ status.php }}</dd>
        <dt class="text-gray-500">Database</dt>
        <dd>
            <span v-if="status.database.connected" class="text-green-700">
                Connected — {{ status.database.driver }} / {{ status.database.name }} ({{ status.database.version }})
            </span>
            <span v-else class="text-red-600">Not connected — {{ status.database.error }}</span>
        </dd>
    </dl>
</template>
