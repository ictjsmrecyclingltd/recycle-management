<template>
    <BRow class="g-3">
        <BCol md="12">
            <BButton class="btn btn-primary" @click="openCreateModal" size="sm">
                <FontAwesomeIcon icon="plus" class="me-2" /> Add Row
            </BButton>
        </BCol>

        <BCol md="12">
            <div class="table-container">
                <BTable :items="props.records?.data" :fields="tableFields" bordered responsive hover small>
                    <template #cell(sl)="data">
                        {{ data.index + 1 }}
                    </template>

                    <template #cell(actions)="data">
                        <BDropdown variant="secondary" size="sm" text="Actions" boundary="document" placement="bottom">
                            <!-- Edit button -->
                            <BDropdownItem>
                                <BButton size="sm" variant="primary" @click="openEditModal(data.item)">
                                    <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                </BButton>
                            </BDropdownItem>

                            <!-- Delete button always shown -->
                            <BDropdownItem>
                                <BButton size="sm" variant="danger" @click="handleDeleteClick(data.item)">
                                    <BSpinner small v-if="deleteProcessing && deletingRow?.slug === data.item.slug"
                                        class="me-1" />
                                    <FontAwesomeIcon icon="trash" /> Delete
                                </BButton>
                            </BDropdownItem>
                        </BDropdown>
                    </template>
                </BTable>
                <Pagination :pagination="paginationOnly" />
            </div>
        </BCol>
    </BRow>

    <!-- Save / Update Modal -->
    <BModal v-model="showSaveModal" :title="isUpdate ? 'Update Row' : 'Add Row'" no-footer>
        <BForm @submit.stop.prevent="handleSave">
            <BRow class="g-3">
                <BCol md="12">
                    <BFormGroup label="Description" label-for="description">
                        <BFormTextarea v-model="saveForm.description"
                            :state="saveForm.errors.description ? false : null" placeholder="Enter description"
                            rows="2" />
                        <BFormInvalidFeedback v-if="saveForm.errors.description">
                            {{ saveForm.errors.description }}
                        </BFormInvalidFeedback>
                    </BFormGroup>
                </BCol>

                <BCol md="12">
                    <BFormGroup>
                        <template #label>
                            Weight <span class="text-danger">*</span>
                        </template>
                        <BFormInput v-model="saveForm.weight" :state="saveForm.errors.weight ? false : null"
                            placeholder="Enter weight" type="number" size="sm" />
                        <BFormInvalidFeedback v-if="saveForm.errors.weight">
                            {{ saveForm.errors.weight }}
                        </BFormInvalidFeedback>
                    </BFormGroup>
                </BCol>

                <BCol md="12">
                    <BFormGroup>
                        <template #label>
                            Quantity <span class="text-danger">*</span>
                        </template>
                        <BFormInput v-model="saveForm.quantity" :state="saveForm.errors.quantity ? false : null"
                            placeholder="Enter quantity" type="number" size="sm" />
                        <BFormInvalidFeedback v-if="saveForm.errors.quantity">
                            {{ saveForm.errors.quantity }}
                        </BFormInvalidFeedback>
                    </BFormGroup>
                </BCol>

                <BCol md="12">
                    <BFormGroup label="Remark" label-for="remark">
                        <BFormTextarea v-model="saveForm.remark" :state="saveForm.errors.remark ? false : null"
                            placeholder="Enter remark" rows="2" />
                        <BFormInvalidFeedback v-if="saveForm.errors.remark">
                            {{ saveForm.errors.remark }}
                        </BFormInvalidFeedback>
                    </BFormGroup>
                </BCol>
            </BRow>

            <!-- Custom footer -->
            <div class="d-flex justify-content-end mt-3">
                <BButton variant="secondary" class="me-2" @click="showSaveModal = false">Cancel</BButton>
                <BButton variant="primary" type="submit" :disabled="saveForm.processing">
                    <BSpinner small v-if="saveForm.processing" class="me-2" />
                    {{ isUpdate ? 'Update' : 'Save' }}
                </BButton>
            </div>
        </BForm>
    </BModal>

    <!-- Delete Confirmation -->
    <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="() => handleDelete(deletingRow)"
        ok-title="Yes, Delete" ok-variant="danger" :ok-disabled="deleteProcessing">
        <p><strong>{{ deletingRow?.name }}</strong></p>
        <p>You are about to delete this category. This action cannot be undone.</p>
        <BListGroup flush>
            <BListGroupItem>Sync medias will be deleted.</BListGroupItem>
            <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
        </BListGroup>
        <p><strong>Are you sure you want to proceed?</strong></p>
    </BModal>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import Pagination from '@/components/common/model/Pagination.vue'
import { ref, computed, onMounted, nextTick } from 'vue'
import { useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faFilter, faInfo, faPlus, faPen } from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen)

defineOptions({ layout: Layout })

const viteMetalComPositionsUnit = import.meta.env.VITE_METAL_COMPOSITIONS_UNIT;

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const showSaveModal = ref(false)
const isUpdate = ref(false)

const props = defineProps({
    records: Object,
    metalComposition: Object,
})

const saveForm = useForm({
    description: '',
    remark: '',
    weight: '',
    quantity: '',
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'description', label: 'Description' },
    { key: 'weight', label: `Weight (${viteMetalComPositionsUnit})` },
    { key: 'quantity', label: 'Quantity' },
    { key: 'remark', label: 'Remark' },
    { key: 'actions', label: '' },
]

const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

function openCreateModal() {
    isUpdate.value = false
    saveForm.reset()
    saveForm.clearErrors()
    showSaveModal.value = true
}

function openEditModal(record) {
    isUpdate.value = true
    saveForm.reset()
    saveForm.clearErrors()
    saveForm.description = record.description
    saveForm.remark = record.remark
    saveForm.weight = record.weight
    saveForm.quantity = record.quantity
    saveForm.slug = record.slug
    showSaveModal.value = true
}

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.weight || saveForm.weight === '') {
        saveForm.setError('weight', 'Weight is required.')
        valid = false
    }

    if (!saveForm.quantity || saveForm.quantity === '') {
        saveForm.setError('quantity', 'Quantity is required.')
        valid = false
    }

    return valid
}

function handleDeleteClick(item) {
    if (!item.slug || !item.id) {
        props.records.data = props.records.data.filter(r => r !== item)
    } else {
        deletingRow.value = item
        showDeleteModal.value = true
    }
}

function handleDelete(record) {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(
        route('back-office.recycle-manager.metal-compositions.metal-composition-items.sync.delete',
            { metalCompositionSlug: props?.metalComposition?.slug, slug: record?.slug }),
        {
            onFinish: () => {
                showDeleteModal.value = false
                deletingRow.value = null
                deleteProcessing.value = false
            },
        }
    )
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    const requestConfig = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.reset()
            saveForm.clearErrors()
            showSaveModal.value = false
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
        },
    }

    if (isUpdate.value) {
        intertiaJsRoute.post(
            route('back-office.recycle-manager.metal-compositions.metal-composition-items.sync.update',
                { metalCompositionSlug: props.metalComposition?.slug, slug: saveForm.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(
            route('back-office.recycle-manager.metal-compositions.metal-composition-items.sync.save',
                { metalCompositionSlug: props.metalComposition?.slug }),
            requestConfig
        )
    }
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    if (urlParams.get('per_page')) filterForm.per_page = urlParams.get('per_page')
    if (urlParams.get('created_by_id')) filterForm.created_by_id = urlParams.get('created_by_id')
    if (urlParams.get('date')) filterForm.date = urlParams.get('date')

    await nextTick()
})
</script>
