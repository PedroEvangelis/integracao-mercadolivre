<template>
  <AppLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-white">Integrações</h1>
        <p class="text-gray-400">Conecte suas contas Marketplace</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card">
          <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-2xl">ML</span>
            </div>
            <div>
              <h3 class="text-xl font-semibold text-white">Mercado Livre</h3>
              <p :class="getStatusClass(integrations.ml?.is_active)" class="text-sm">
                {{ getStatusText(integrations.ml?.is_active) }}
              </p>
              <p v-if="integrations.ml?.external_user_id" class="text-gray-500 text-xs mt-1">
                ID: {{ integrations.ml.external_user_id }}
              </p>
            </div>
          </div>

          <div class="flex gap-3">
            <button
              v-if="!integrations.ml?.is_active"
              @click="connect('ml')"
              :disabled="loading.ml"
              class="btn-primary"
            >
              {{ loading.ml ? 'Conectando...' : 'Conectar' }}
            </button>
            <button
              v-else
              @click="disconnect('ml')"
              :disabled="loading.ml"
              class="btn-danger"
            >
              {{ loading.ml ? 'Desconectando...' : 'Desconectar' }}
            </button>
          </div>
        </div>

        <div class="card">
          <div class="flex items-center gap-4 mb-4">
            <div class="w-14 h-14 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-2xl">OLX</span>
            </div>
            <div>
              <h3 class="text-xl font-semibold text-white">OLX</h3>
              <p :class="getStatusClass(integrations.olx?.is_active)" class="text-sm">
                {{ getStatusText(integrations.olx?.is_active) }}
              </p>
              <p v-if="integrations.olx?.external_user_id" class="text-gray-500 text-xs mt-1">
                ID: {{ integrations.olx.external_user_id }}
              </p>
            </div>
          </div>

          <div class="flex gap-3">
            <button
              v-if="!integrations.olx?.is_active"
              @click="connect('olx')"
              :disabled="loading.olx"
              class="btn-primary"
            >
              {{ loading.olx ? 'Conectando...' : 'Conectar' }}
            </button>
            <button
              v-else
              @click="disconnect('olx')"
              :disabled="loading.olx"
              class="btn-danger"
            >
              {{ loading.olx ? 'Desconectando...' : 'Desconectar' }}
            </button>
          </div>
        </div>
      </div>

      <div v-if="error" class="p-4 rounded-lg bg-red-900/50 border border-red-600 text-red-300">
        {{ error }}
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const page = usePage();
const auth = ref({ user: null });

const integrations = ref({
  ml: null,
  olx: null,
});

const loading = ref({
  ml: false,
  olx: false,
});

const error = ref('');

onMounted(async () => {
  auth.value = page.props.auth || { user: null };
  await loadIntegrations();
});

async function loadIntegrations() {
  try {
    const response = await fetch('/api/integrations', {
      headers: {
        'Authorization': `Bearer ${getToken()}`,
        'Accept': 'application/json',
      },
    });
    const data = await response.json();
    if (data.data) {
      integrations.value.ml = data.data.find(i => i.provider === 'ml') || null;
      integrations.value.olx = data.data.find(i => i.provider === 'olx') || null;
    }
  } catch (e) {
    console.error('Failed to load integrations:', e);
  }
}

async function connect(provider) {
  loading.value[provider] = true;
  error.value = '';

  try {
    const response = await fetch(`/api/integrations/auth-url?provider=${provider}`, {
      headers: {
        'Authorization': `Bearer ${getToken()}`,
        'Accept': 'application/json',
      },
    });
    const data = await response.json();

    if (data.url) {
      window.location.href = data.url;
    } else {
      error.value = data.message || 'Erro ao gerar URL de autorização';
    }
  } catch (e) {
    error.value = 'Erro de conexão';
  } finally {
    loading.value[provider] = false;
  }
}

async function disconnect(provider) {
  if (!confirm('Tem certeza que deseja desconectar?')) return;

  loading.value[provider] = true;
  error.value = '';

  try {
    const integration = integrations.value[provider];
    if (integration) {
      await fetch(`/api/integrations/${integration.id}`, {
        method: 'DELETE',
        headers: {
          'Authorization': `Bearer ${getToken()}`,
          'Accept': 'application/json',
        },
      });
    }
    await loadIntegrations();
  } catch (e) {
    error.value = 'Erro ao desconectar';
  } finally {
    loading.value[provider] = false;
  }
}

function getToken() {
  return '';
}

function getStatusClass(isActive) {
  if (isActive) return 'text-green-400';
  return 'text-red-400';
}

function getStatusText(isActive) {
  if (isActive) return 'Conectado';
  return 'Não conectado';
}
</script>