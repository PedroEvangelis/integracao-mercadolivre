<template>
  <AppLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
        <p class="text-gray-400">Bem-vindo, {{ auth?.user?.name || auth?.user?.email }}</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-[#001d3d] rounded-xl p-6 border border-[#003566]">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-xl">ML</span>
            </div>
            <div>
              <h3 class="font-semibold text-white">Mercado Livre</h3>
              <p :class="integrations.ml?.is_active ? 'text-green-400' : 'text-red-400'">
                {{ integrations.ml?.is_active ? 'Conectado' : 'No conectado' }}
              </p>
            </div>
          </div>
          <div class="mt-4">
            <Link href="/panel/integrations" class="px-4 py-2 rounded-lg bg-[#003566] text-white hover:bg-[#004680] text-sm transition-colors">
              Gerenciar
            </Link>
          </div>
        </div>

        <div class="bg-[#001d3d] rounded-xl p-6 border border-[#003566]">
          <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-[#003566] flex items-center justify-center">
              <span class="text-[#ffc300] font-bold text-xl">OLX</span>
            </div>
            <div>
              <h3 class="font-semibold text-white">OLX</h3>
              <p :class="integrations.olx?.is_active ? 'text-green-400' : 'text-red-400'">
                {{ integrations.olx?.is_active ? 'Conectado' : 'No conectado' }}
              </p>
            </div>
          </div>
          <div class="mt-4">
            <Link href="/panel/integrations" class="px-4 py-2 rounded-lg bg-[#003566] text-white hover:bg-[#004680] text-sm transition-colors">
              Gerenciar
            </Link>
          </div>
        </div>
      </div>

      <div class="bg-[#001d3d] rounded-xl p-6 border border-[#003566]">
        <h2 class="text-lg font-semibold text-white mb-4">Aes Rpidas</h2>
        <div class="flex flex-wrap gap-3">
          <Link href="/panel/integrations" class="px-4 py-2 rounded-lg border border-[#003566] text-[#ffc300] hover:bg-[#001d3d]/50 transition-colors">
            Conectar Integraes
          </Link>
          <Link href="/panel/settings" class="px-4 py-2 rounded-lg border border-[#003566] text-[#ffc300] hover:bg-[#001d3d]/50 transition-colors">
            Configuraes API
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
const integrations = ref({ ml: null, olx: null });

onMounted(async () => {
  auth.value = page.props.auth || { user: null };
  await loadIntegrations();
});

async function loadIntegrations() {
  try {
    const response = await fetch('/api/integrations', {
      headers: { 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' },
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

function getToken() {
  const token = sessionStorage.getItem('token');
  return token || '';
}
</script>