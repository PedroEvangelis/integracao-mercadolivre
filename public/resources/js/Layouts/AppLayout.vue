<template>
  <div class="min-h-screen bg-[#000814]">
    <nav class="bg-[#001d3d] border-b border-[#003566]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center gap-8">
            <Link href="/panel/dashboard" class="text-xl font-bold text-[#ffc300]">
              ML Integration
            </Link>

            <div class="hidden md:flex gap-6">
              <Link
                href="/panel/dashboard"
                class="text-gray-300 hover:text-white transition-colors"
                :class="{ 'text-[#ffc300]': $page.url === '/panel/dashboard' }"
              >
                Dashboard
              </Link>
              <Link
                href="/panel/integrations"
                class="text-gray-300 hover:text-white transition-colors"
                :class="{ 'text-[#ffc300]': $page.url === '/panel/integrations' }"
              >
                Integrações
              </Link>
              <Link
                href="/panel/settings"
                class="text-gray-300 hover:text-white transition-colors"
                :class="{ 'text-[#ffc300]': $page.url === '/panel/settings' }"
              >
                Configurações
              </Link>
            </div>
          </div>

          <div class="flex items-center gap-4">
            <span class="text-gray-400 text-sm hidden sm:block">
              {{ auth?.user?.email }}
            </span>
            <form @submit.prevent="handleLogout">
              <button type="submit" class="text-gray-400 hover:text-white text-sm transition-colors">
                Sair
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <slot />
    </main>

    <footer class="border-t border-[#001d3d] mt-auto">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <p class="text-center text-gray-500 text-sm">
          ML Integration &copy; {{ new Date().getFullYear() }}
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';

const page = usePage();
const auth = ref({ user: null });

onMounted(() => {
  auth.value = page.props.auth || { user: null };
});

const handleLogout = async () => {
  try {
    await fetch('/panel/logout', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': getCsrfToken(),
      },
    });
    window.location.href = '/panel/login';
  } catch (e) {
    window.location.href = '/panel/login';
  }
};

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}
</script>