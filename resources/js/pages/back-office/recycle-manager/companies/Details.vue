<template>

    <Head :title="`${props.record?.name}` + ' details'" />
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
                                            <strong>Name</strong>: {{ record?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Unique id</strong>: {{ record?.unique_id || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Email</strong>: {{ record?.email || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mobile</strong>: {{ record?.mobile || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Url</strong>: {{ record?.url || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Active</strong>: {{ record?.is_active ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6" v-if="record?.thumbnail_image">
                                <BCard>
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure">
                                            <img :src="record?.thumbnail_image?.media_url"
                                                class="img-fluid img-thumbnail" width="325" height="325" />
                                            <figcaption class="figure-caption text-center">{{ record?.name }}
                                            </figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Description</h5>
                                    {{ record?.description || 'Not added.' }}
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Contact person</h5>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Name</strong>: {{ record?.contact_person_name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Designation</strong>: {{ record?.contact_person_designation || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Email</strong>: {{ record?.contact_person_email || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mobile</strong>: {{ record?.contact_person_mobile || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="System Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Created At</strong>: {{ record?.created_at ?
                                            formatDateTime(record.created_at) : 'Not added' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>: {{ record?.created_by?.name || 'Not added' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>: {{ record?.updated_at ?
                                                formatDateTime(record.updated_at) : 'Not updated.' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>: {{ record?.updated_by?.name || 'Not updated.' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Recent e-wastes" header-tag="header">
                        <RecentEWastes :company="record" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Recent clients" header-tag="header">
                        <RecentClients :company="record" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-slug="'company'" :model="record" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="outline-primary"
                                :href="route('back-office.recycle-manager.companies.edit', { slug: record?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="record?.is_active" variant="outline-secondary" @click="handleInactive"
                                :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-else variant="outline-success" @click="handleActive"
                                :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>

                            <BButton variant="outline-secondary"
                                :href="route('back-office.recycle-manager.companies.e-wastes.index', { companySlug: record?.slug })">
                                <FontAwesomeIcon icon="explosion" class="me-2" /> E Wastes
                            </BButton>

                            <BButton variant="outline-dark"
                                :href="route('back-office.recycle-manager.companies.clients.index', { companySlug: record?.slug })">
                                <FontAwesomeIcon icon="users" class="me-2" /> Clients
                            </BButton>

                        </BButtonGroup>

                        <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this category. This action cannot be undone.</p>
                            <BListGroup flush>
                                <BListGroupItem>Sync medias will be deleted.</BListGroupItem>
                                <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                                <BListGroupItem>Sync e wastes will be deleted.</BListGroupItem>
                            </BListGroup>
                            <p><strong>Are you sure you want to proceed?</strong></p>
                        </BModal>
                    </BCard>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentEWastes from '@/components/back-office/company/RecentEWastes.vue'
import RecentClients from '@/components/back-office/company/RecentClients.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash, faExplosion, faUsers, faInfo } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash, faExplosion, faUsers, faInfo)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const props = defineProps({
    record: Object
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.recycle-manager.companies.delete', { slug: props.record?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.recycle-manager.companies.active', { slug: props.record?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.recycle-manager.companies.inactive', { slug: props.record?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        }
    })
}

onMounted(async () => {

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle manager', href: route('back-office.recycle-manager.index') },
                { text: 'Companies', href: route('back-office.recycle-manager.companies.index') },
                { text: `${props.record?.name}` + " details", active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
