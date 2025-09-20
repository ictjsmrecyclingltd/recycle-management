<template>

    <Head title="Metal compositions" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink
                        :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.create', { metalCompositionSlug: props.metalComposition?.slug })"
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
                                    placeholder="Par page" error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <BInputGroup prepend="Date">
                                    <BFormInput type="date" v-model="filterForm.date" />
                                </BInputGroup>
                            </BCol>

                            <BCol md="4">
                                <BFormInput type="search" v-model="filterForm.search" placeholder="Search logs..." />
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

                            <template #cell(description)="data">
                                <div v-html="extractFirstTwoLinks(data.item?.description)" />
                            </template>

                            <template #cell(weight)="data">
                                {{ data.item.weight || 0 }} {{ viteMetalComPositionsUnit }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(actions)="data">
                                <BDropdown variant="secondary" size="sm" right text="Actions" boundary="document">
                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.details', { metalCompositionSlug: props.metalComposition?.slug, slug: data.item.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.edit', { metalCompositionSlug: props.metalComposition?.slug, slug: data.item.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton size="sm" variant="danger" @click="confirmDelete(data.item)"
                                            :disabled="deleteProcessing">
                                            <BSpinner small
                                                v-if="deleteProcessing && deletingRow?.slug === data.item.slug"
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
                    <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                    <BListGroupItem>Sync e wastes will be deleted.</BListGroupItem>
                </BListGroup>
                <p><strong>Are you sure you want to proceed?</strong></p>
            </BModal>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import Pagination from '@/components/common/model/Pagination.vue'
import VSelectInfinityLoadingApi from '@/components/common/form/VSelectInfinityLoadingApi.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faFilter, faInfo,
    faPlus, faPen, faEye, faEyeSlash, faList
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

import 'vue-select/dist/vue-select.css'


FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash, faList)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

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
    { key: 'weight', label: 'Weight' },
    { key: 'quantity', label: 'Quantity' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_active', label: 'Active' },
    { key: 'actions', label: '' },
]

const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

const filterForm = useForm({
    per_page: null,
    created_by_id: null,
    date: null,
    search: null,
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.recycle-manager.metal-compositions.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

function extractFirstTwoLinks(htmlString) {
    if (!htmlString) return 'N/A'
    const div = document.createElement('div')
    div.innerHTML = htmlString

    const links = Array.from(div.querySelectorAll('a')).slice(0, 2)

    if (links.length === 0) {
        return div.textContent?.trim().substring(0, 100) + '...'
    }
    return links.map(link => link.outerHTML).join(' ')
}

const confirmDelete = (record) => {
    deletingRow.value = record
    showDeleteModal.value = true
}

const handleDelete = (record) => {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.recycle-manager.metal-compositions.metal-composition-items.delete', { metalCompositionSlug: props.metalComposition?.slug, slug: record?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.created_by_id = urlParams.get('created_by_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.search = urlParams.get('search') || null

    if (filterForm.created_by_id) {
        const rCreatedBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.created_by_id })
        )
        filterForm.created_by_id = rCreatedBy || null
    }

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle manager', href: route('back-office.recycle-manager.index') },
                { text: 'Metal compositions', href: route('back-office.recycle-manager.metal-compositions.index') },
                { text: `${props.metalComposition?.uuid}`, href: route('back-office.recycle-manager.metal-compositions.details', { slug: props.metalComposition?.slug }) },
                { text: 'Metal composition items', active: true },
            ],
        })
    )
    pageReady.value = true
})
</script>
