<template>

    <Head :title="`${record?.uuid}` + ' details'" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">

                <BCol md="12">
                    <BCard header="Basic Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Date</strong>: {{ record?.date ? formatDate(record?.date) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Company</strong>: {{ record?.company?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>E waste</h5>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>E waste</strong>: {{ record?.e_waste?.full_name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>E waste weight</strong>: {{ record?.e_waste?.weight || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Contact person</h5>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Name</strong>: {{  record?.company?.contact_person_name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Designation</strong>: {{  record?.company?.contact_person_designation || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Email</strong>: {{  record?.company?.contact_person_email || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mobile</strong>: {{  record?.company?.contact_person_mobile || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="12">
                                <BCard>
                                    <h5>Metal composition items</h5>
                                    <MetalCompositionItems :records="metalCompositionItems" :metal-composition="record" />
                                </BCard>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MetalCompositionItems from '@/components/back-office/recycle/metal-composition/MetalCompositionItems.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

import { formatDate } from '@/composables/useDateTime'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")


const { record, metalCompositionItems } = defineProps({
    records: Object,
    metalCompositionItems: Object
})

onMounted(async () => {

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle' },
                { text: 'Metal compositions', href: route('back-office.recycles.metal-compositions.index') },
                { text: `${record?.uuid}` + " details", active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
