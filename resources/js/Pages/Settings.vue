<template>
  <AppLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-white">Configuraes</h1>
        <p class="text-gray-400">Gerencie suas configuraes de API</p>
      </div>

      <div class="bg-[#001d3d] rounded-xl p-6 border border-[#003566]">
        <h2 class="text-lg font-semibold text-white mb-4">Token Third-Party</h2>
        <p class="text-gray-400 text-sm mb-4">
          Use este token para integrar com sistemas externos.
        </p>
        <div v-if="token" class="space-y-4">
          <div class="p-4 rounded-lg bg-[#000814] border border-[#001d3d]">
            <div class="flex items-center justify-between">
              <code class="text-[#ffc300] font-mono text-sm break-all">{{ token }}</code>
              <button @click="copyToken" class="ml-4 px-3 py-1 rounded-lg border border-[#003566] text-[#ffc300] hover:bg-[#001d3d]/50 text-sm">
                {{ copied ? 'Copiado!' : 'Copiar' }}
              </button>
            </div>
          </div>
          <button @click="regenerateToken" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 text-sm">
            Regenerar Token
          </button>
        </div>
        <div v-else>
          <p class="text-gray-400 text-sm mb-4">Voc ainda no tem um token third-party.</p>
          <button @click="generateToken" class="px-4 py-2 rounded-lg bg-[#003566] text-white hover:bg-[#004680]">
            Gerar Token
          </button>
        </div>
      </div>

      <div v-if="error" class="p-4 rounded-lg bg-red-900/50 border border-red-600 text-red-300">
        {{ error }}
      </div>
      <div v-if="success" class="p-4 rounded-lg bg-green-900/50 border border-green-600 text-green-300">
        {{ success }}
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';

const token = ref('');
const copied = ref(false);
const error = ref('');
const success = ref('');

function copyToken() {
  navigator.clipboard.writeText(token.value);
  copied.value = true;
  setTimeout(() => { copied.value = false; }, 2000);
}

async function generateToken() {
  try {
    const response = await fetch('/api/companies/me', {
      headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' },
    });
    const data = await response.json();
    if (data.third_party_token) {
      token.value = data.third_party_token;
      success.value = 'Token gerado com sucesso!';
    }
  } catch (e) {
    error.value = 'Erro ao gerar token';
  }
}

async function regenerateToken() {
  if (!confirm('Tem certeza? O token anterior ir parar de funcionar.')) return;
  try {
    const response = await fetch('/api/companies/me', {
      method: 'PATCH',
      headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'regenerate_token' }),
    });
    const data = await response.json();
    if (data.third_party_token) {
      token.value = data.third_party_token;
      success.value = 'Token regenerado com sucesso!';
    }
  } catch (e) {
    error.value = 'Erro ao regenerar token';
  }
}

function getToken() {
  return '';
}
</script>