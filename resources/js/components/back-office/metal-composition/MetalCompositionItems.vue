<template>

    <BRow class="g-3">
        <BCol md="12">
            <BLink
                :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.create', { metalCompositionSlug: props?.metalComposition?.slug })"
                rel="noopener" class="btn btn-primary">
                <FontAwesomeIcon icon="plus" class="me-2" /> Create
            </BLink>
        </BCol>

        <BCol md="12">
            <BForm @submit.prevent="applyFilter" class="filter-form">
                <BRow class="g-3">
                    <BCol md="4">
                        <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                            :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                            selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                            placeholder="Par page" error="" />
                    </BCol>

                    <BCol md="4">
                        <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')" :multiple="false"
                            fieldName="created_by_id" selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                            apiValueKey="id" placeholder="Created by" selectedItem="" error="" />
                    </BCol>

                    <BCol md="4">
                        <BInputGroup prepend="Date">
                            <BFormInput type="date" v-model="filterForm.date" />
                        </BInputGroup>
                    </BCol>

                    <BCol md="12">
                        <div class="d-flex justify-content-center">
                            <BButton type="submit" variant="primary" :disabled="filterForm.processing">
                                <BSpinner small class="me-2" v-if="filterForm.processing" />
                                <FontAwesomeIcon icon="filter" class="me-2" />
                                Filter
                            </BButton>
                        </div>
                    </BCol>
                </BRow>
            </BForm>
        </BCol>

        <BCol md="12">
            <div class="table-container">
                <BTable :items="props.records?.data" :fields="tableFields" bordered responsive hover small>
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
                                    :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.details', { metalCompositionSlug: props?.metalComposition?.slug, slug: data.item.slug })">
                                    <FontAwesomeIcon icon="info" class="me-1" /> Details
                                </BButton>
                            </BDropdownItem>

                            <BDropdownItem>
                                <BButton size="sm" variant="primary"
                                    :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.edit', { metalCompositionSlug: props?.metalComposition?.slug, slug: data.item.slug })">
                                    <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                </BButton>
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
                <Pagination :pagination="paginationOnly" />
            </div>
        </BCol>
    </BRow>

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
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faFilter, faInfo,
    faPlus, faPen,
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen,)

defineOptions({ layout: Layout })

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const viteMetalComPositionsUnit = import.meta.env.VITE_METAL_COMPOSITIONS_UNIT;

const props = defineProps({
    records: Object,
    metalComposition: Object,
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'description', label: 'Description' },
    { key: 'weight', label: `Weight (${viteMetalComPositionsUnit})` },
    { key: 'quantity', label: 'Quantity' },
    { key: 'remark', label: 'Remark' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: '' },
]

const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

const filterForm = useForm({
    per_page: '',
    created_by_id: '',
    date: '',
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', { metalCompositionSlug: props?.metalComposition?.slug }), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const confirmDelete = (record) => {
    deletingRow.value = record
    showDeleteModal.value = true
}

const handleDelete = (record) => {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.recycle-manager.metal-compositions.metal-composition-items.delete', { metalCompositionSlug: props?.metalComposition?.slug, slug: record?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.created_by_id = urlParams.get('created_by_id') || ''
    filterForm.date = urlParams.get('date') || ''

    if (filterForm.created_by_id) {
        const rCreatedBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.created_by_id })
        )
        filterForm.created_by_id = rCreatedBy || null
    }

    await nextTick()
})
</script>
