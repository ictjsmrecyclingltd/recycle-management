<template>
    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard>
            <BTabs>
                <!-- Media Tab -->
                <BTab title="Media" active>
                    <BCardText class="p-2">
                        <div class="mt-3">
                            <BLink :href="route('back-office.settings.media.storage-link-generate')" class="btn btn-primary">
                                <FontAwesomeIcon icon="star" class="me-2" /> Storage link generate
                            </BLink>
                        </div>
                    </BCardText>
                </BTab>

                <!-- Queue Tab -->
                <BTab title="Queue">
                    <BCardText class="p-2">
                        <div class="mt-3">
                            <BLink :href="route('back-office.settings.queue.start')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="play" class="me-2" /> Start
                            </BLink>

                            <BLink :href="route('back-office.settings.queue.restart')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="rotate-left" class="me-2" /> Restart
                            </BLink>

                            <BLink :href="route('back-office.settings.queue.clear')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="broom" class="me-2" /> Clear
                            </BLink>

                            <BLink :href="route('back-office.settings.queue.flush')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="bolt" class="me-2" /> Flush
                            </BLink>

                            <BLink :href="route('back-office.settings.queue.monitor.stale')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="star" class="me-2" /> Stale
                            </BLink>

                            <BLink :href="route('back-office.settings.queue.monitor.purge')" class="btn btn-primary m-1">
                                <FontAwesomeIcon icon="broom" class="me-2" /> Purge
                            </BLink>
                        </div>
                    </BCardText>
                </BTab>
            </BTabs>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faStar, faPlay, faBroom, faBolt, faRotateLeft } from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(faStar, faPlay, faBroom, faBolt, faRotateLeft)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Settings', active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
