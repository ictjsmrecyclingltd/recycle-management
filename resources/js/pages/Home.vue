<template>
    <Head title="Home" />

    <BRow class="justify-content-center mt-5">
        <BCol md="12">
            <BCard class="text-center border-0 shadow">
                <div class="text-center mb-4">
                    <BImg src="/uploads/icons/auth/login.png" alt="Login" width="72" class="mb-3" />
                    <h2 class="h4 text-primary">Welcome</h2>
                    <p class="text-muted small">Please log in to continue.</p>
                </div>

                <div class="d-flex justify-content-center">
                    <BLink :href="route('login')" class="small btn btn-sm btn-primary">Login</BLink>
                </div>
            </BCard>
        </BCol>
    </BRow>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'

import { Head,} from '@inertiajs/vue3'
import { inject, onMounted } from 'vue'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")


onMounted(() => {
    pageReady.value = true
})
</script>
