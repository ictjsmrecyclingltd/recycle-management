<template>

    <Head title="Metal compositions" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink :href="route('back-office.recycle-manager.metal-compositions.create')" rel="noopener"
                        class="btn btn-primary">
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
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.companies')"
                                    :multiple="false" fieldName="company_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Company"
                                    selectedItem="" error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.e-wastes')"
                                    :multiple="false" fieldName="e_waste_id" selectedLabelKey="full_name"
                                    selectedValueKey="id" apiLabelKey="full_name" apiValueKey="id" placeholder="E waste"
                                    selectedItem="" error="" v-if="pageReady" />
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

                            <BCol md="4">
                                <div class="d-flex gap-3">
                                    <BFormRadio v-model="filterForm.is_active" :value="true">
                                        Active
                                    </BFormRadio>
                                    <BFormRadio v-model="filterForm.is_inactive" :value="true">
                                        Inactive
                                    </BFormRadio>
                                </div>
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

                            <template #cell(date)="data">
                                {{ formatDate(data.item.date) }}
                            </template>

                            <template #cell(company_id)="data">
                                {{ data.item.company?.name || 'N/A' }}
                            </template>

                            <template #cell(e_waste_id)="data">
                                {{ data.item.e_waste?.full_name || 'N/A' }}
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
                                            :href="route('back-office.recycle-manager.metal-compositions.details', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.recycle-manager.metal-compositions.edit', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BForm v-if="data.item.is_active" @submit.prevent="handleInactive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="inactiveProcessing === data.item.slug">
                                                <BSpinner small v-if="inactiveProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye-slash" /> Inactive
                                            </BButton>
                                        </BForm>

                                        <BForm v-else @submit.prevent="handleActive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="activeProcessing === data.item.slug">
                                                <BSpinner small v-if="activeProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye" /> Active
                                            </BButton>
                                        </BForm>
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

                                    <BDropdownItem>
                                        <BButton size="sm" variant="dark"
                                            :href="route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', { metalCompositionSlug: data.item?.slug })">
                                            <FontAwesomeIcon icon="list" class="me-2" /> Metal composition items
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

import { formatDate, formatDateTime } from '@/composables/useDateTime'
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

const activeProcessing = ref(null)
const inactiveProcessing = ref(null)

const props = defineProps({
    records: Object,
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'uuid', label: 'Uuid' },
    { key: 'date', label: 'Date' },
    { key: 'company_id', label: 'Company' },
    { key: 'e_waste_id', label: 'E waste' },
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
    company_id: null,
    e_waste_id: null,
    date: null,
    search: null,
    is_active: null,
    is_inactive: null,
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

const confirmDelete = (record) => {
    deletingRow.value = record
    showDeleteModal.value = true
}

const handleDelete = (record) => {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.recycle-manager.metal-compositions.delete', { slug: record?.slug }), {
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

    intertiaJsRoute.patch(route('back-office.recycle-manager.metal-compositions.inactive', { slug: record?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        },
    })
}

const handleActive = (record) => {
    if (activeProcessing.value) return
    activeProcessing.value = true

    intertiaJsRoute.patch(route('back-office.recycle-manager.metal-compositions.active', { slug: record?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.created_by_id = urlParams.get('created_by_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.search = urlParams.get('search') || null
    filterForm.is_active = urlParams.get('is_active') === 'true' ? true : null
    filterForm.is_inactive = urlParams.get('is_inactive') === 'true' ? true : null

    if (filterForm.created_by_id) {
        const rCreatedBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.created_by_id })
        )
        filterForm.created_by_id = rCreatedBy || null
    }

    if (filterForm.company_id) {
        const rCompanies = await fetchFromApi(
            route('search.companies', { slugOrId: filterForm.company_id })
        )
        filterForm.company_id = rCompanies || null
    }

    if (filterForm.e_waste_id) {
        const rEWastes = await fetchFromApi(
            route('search.e-wastes', { slugOrId: filterForm.e_waste_id })
        )
        filterForm.e_waste_id = rEWastes || null
    }

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle manager', href: route('back-office.recycle-manager.index') },
                { text: 'Metal compositions', active: true },
            ],
        })
    )
    pageReady.value = true
})
</script>
