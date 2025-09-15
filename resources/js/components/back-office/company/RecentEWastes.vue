<template>
    <div>
        <div v-if="company?.e_wastes && company?.e_wastes?.length">
            <BTable :items="company?.e_wastes" :fields="tableFields" bordered responsive hover small>
                <template #cell(sl)="data">
                    {{ data.index + 1 }}
                </template>

                <template #cell(created_at)="data">
                    {{ formatDateTime(data.item.created_at) }}
                </template>

                <template #cell(is_active)="data">
                    {{ data.item.is_active ? 'Yes' : "No" }}
                </template>

                <template #cell(actions)="data">
                    <BDropdown variant="secondary" size="sm" right text="Actions" boundary="document">
                        <BDropdownItem>
                            <BButton size="sm" variant="info"
                                :href="route('back-office.recycle-manager.companies.e-wastes.details', { companySlug: company?.slug, slug: data.item.slug })">
                                <FontAwesomeIcon icon="info" class="me-1" /> Details
                            </BButton>
                        </BDropdownItem>

                        <BDropdownItem>
                            <BButton size="sm" variant="primary"
                                :href="route('back-office.recycle-manager.companies.e-wastes.edit', { companySlug: company?.slug, slug: data.item.slug })">
                                <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                            </BButton>
                        </BDropdownItem>

                        <BDropdownItem>
                            <BForm v-if="data.item.is_active" @submit.prevent="handleInactive(data.item)">
                                <BButton type="submit" variant="outline-secondary" size="sm"
                                    :disabled="inactiveProcessing === data.item.slug">
                                    <BSpinner small v-if="inactiveProcessing === data.item.slug" class="me-1" />
                                    <FontAwesomeIcon icon="eye-slash" /> Inactive
                                </BButton>
                            </BForm>

                            <BForm v-else @submit.prevent="handleActive(data.item)">
                                <BButton type="submit" variant="outline-secondary" size="sm"
                                    :disabled="activeProcessing === data.item.slug">
                                    <BSpinner small v-if="activeProcessing === data.item.slug" class="me-1" />
                                    <FontAwesomeIcon icon="eye" /> Active
                                </BButton>
                            </BForm>
                        </BDropdownItem>

                        <BDropdownItem>
                            <BButton size="sm" variant="danger" @click="confirmDelete(data.item)"
                                :disabled="deleteProcessing">
                                <BSpinner small v-if="deleteProcessing && deletingRow?.slug === data.item.slug"
                                    class="me-1" />
                                <FontAwesomeIcon icon="trash" /> Delete
                            </BButton>
                        </BDropdownItem>
                    </BDropdown>
                </template>
            </BTable>

            <div class="d-flex justify-content-center">
                <BButton
                    :href="route('back-office.recycle-manager.companies.e-wastes.index', { companySlug: company?.slug })"
                    variant="outline-secondary" class="d-flex justify-content-center">
                    Show all
                </BButton>
            </div>
        </div>
        <div v-else>
            <BAlert variant="warning" :show="true">E waste is empty</BAlert>
        </div>

        <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="() => handleDelete(deletingRow)"
            ok-title="Yes, Delete" ok-variant="danger" :ok-disabled="deleteProcessing">
            <p><strong>{{ deletingRow?.name }}</strong></p>
            <p>You are about to delete this category. This action cannot be undone.</p>
            <BListGroup flush>
                <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
            </BListGroup>
            <p><strong>Are you sure you want to proceed?</strong></p>
        </BModal>
    </div>
</template>

<script setup>
import { ref } from 'vue'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineProps({
    company: {
        type: Object,
        required: true,
    },
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_active', label: 'Active' },
    { key: 'actions', label: '' },
]

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const activeProcessing = ref(null)
const inactiveProcessing = ref(null)

const confirmDelete = (record) => {
    deletingRow.value = record
    showDeleteModal.value = true
}

const handleDelete = (record) => {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.recycle-manager.companies.e-wastes.delete', { companySlug: company?.slug, slug: record?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

const handleInactive = (record) => {
    if (inactiveProcessing.value) return
    inactiveProcessing.value = true

    intertiaJsRoute.patch(route('back-office.recycle-manager.companies.e-wastes.inactive', { companySlug: company?.slug, slug: record?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        },
    })
}

const handleActive = (record) => {
    if (activeProcessing.value) return
    activeProcessing.value = true

    intertiaJsRoute.patch(route('back-office.recycle-manager.companies.e-wastes.active', { companySlug: company?.slug, slug: record?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        },
    })
}

</script>
