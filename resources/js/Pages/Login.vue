<template>
  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-[#ffc300] mb-2">ML Integration</h1>
        <p class="text-gray-400">Gerencie suas integrais</p>
      </div>

      <form @submit.prevent="handleLogin" class="bg-[#001d3d] rounded-xl p-6 space-y-6 border border-[#003566]">
        <div v-if="errors.email" class="p-3 rounded-lg bg-red-900/50 border border-red-600 text-red-300 text-sm">
          {{ errors.email }}
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
          <input
            v-model="form.email"
            type="email"
            placeholder="seu@email.com"
            class="w-full px-4 py-3 rounded-lg bg-[#001d3d] border border-[#003566] text-gray-100 focus:outline-none focus:border-[#ffc300]"
            required
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Senha</label>
          <input
            v-model="form.password"
            type="password"
            placeholder="••••••••"
            class="w-full px-4 py-3 rounded-lg bg-[#001d3d] border border-[#003566] text-gray-100 focus:outline-none focus:border-[#ffc300]"
            required
          />
        </div>

        <button
          type="submit"
          :disabled="processing"
          class="w-full px-4 py-3 rounded-lg font-semibold bg-[#003566] text-white hover:bg-[#004680] transition-colors disabled:opacity-50"
        >
          {{ processing ? 'Entrando...' : 'Entrar' }}
        </button>
      </form>

      <p class="text-center text-gray-500 text-sm mt-6">
        Mercado Livre & OLX Integration
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const processing = ref(false);
const errors = ref({});

const form = useForm({
  email: '',
  password: '',
});

const handleLogin = () => {
  processing.value = true;
  errors.value = {};

  form.post('/panel/login', {
    onError: (err) => {
      errors.value = err;
    },
    onFinish: () => {
      processing.value = false;
    },
  });
};
</script>