<template>
  <AppLayout>
    <div class="space-y-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-white">Dashboard</h1>
          <p class="text-gray-400">Bem-vindo, {{ auth.user?.name || auth.user?.email }}</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-xl">ML</span>
            </div>
            <div>
              <h3 class="font-semibold text-white">Mercado Livre</h3>
              <p :class="getStatusClass(integrations.ml?.is_active)">
                {{ getStatusText(integrations.ml?.is_active) }}
              </p>
            </div>
          </div>
          <div class="mt-4 flex gap-3">
            <Link href="/panel/integrations" class="btn-primary text-sm">
              Gerenciar
            </Link>
          </div>
        </div>

        <div class="card">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-xl">OLX</span>
            </div>
            <div>
              <h3 class="font-semibold text-white">OLX</h3>
              <p :class="getStatusClass(integrations.olx?.is_active)">
                {{ getStatusText(integrations.olx?.is_active) }}
              </p>
            </div>
          </div>
          <div class="mt-4 flex gap-3">
            <Link href="/panel/integrations" class="btn-primary text-sm">
              Gerenciar
            </Link>
          </div>
        </div>
      </div>

      <div class="card">
        <h2 class="text-lg font-semibold text-white mb-4">Ações Rápidas</h2>
        <div class="flex flex-wrap gap-3">
          <Link href="/panel/integrations" class="btn-secondary">
            Conectar Integrações
          </Link>
          <Link href="/panel/settings" class="btn-secondary">
            Configurações API
          </Link>
        </div>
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

onMounted(async () => {
  auth.value = page.props.auth || { user: null };

  try {
    const response = await fetch('/api/integrations', {
      headers: {
        'Authorization': `Bearer ${getToken()}`,
        'Accept': 'application/json',
      },
    });
    const data = await response.json();
    if (data.data) {
      integrations.value.ml = data.data.find(i => i.provider === 'ml');
      integrations.value.olx = data.data.find(i => i.provider === 'olx');
    }
  } catch (e) {
    console.error('Failed to load integrations:', e);
  }
});

function getToken() {
  const token = sessionStorage.getItem('token');
  return token || '';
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