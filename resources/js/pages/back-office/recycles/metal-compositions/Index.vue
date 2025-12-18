<template>

    <Head title="Recycles" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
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
                        <BTable :items="records?.data" :fields="tableFields" bordered responsive hover
                            small>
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

                            <template #cell(is_active)="data">
                                {{ data.item.is_active ? 'Yes' : "No" }}
                            </template>

                            <template #cell(actions)="data">
                                <BButton size="sm" variant="info"
                                    :href="route('back-office.recycles.metal-compositions.details', { slug: data.item.slug })">
                                    <FontAwesomeIcon icon="info" class="me-1" /> Details
                                </BButton>
                            </template>
                        </BTable>
                        <ModelPagination :pagination="paginationOnly" />
                    </div>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/ModelPagination.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faFilter, faInfo,
} from '@fortawesome/free-solid-svg-icons'

import { formatDate } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

FontAwesomeLibrary.add(faFilter, faInfo)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const { records } = defineProps({
    records: Object,
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'uuid', label: 'Uuid' },
    { key: 'date', label: 'Date' },
    { key: 'company_id', label: 'Company' },
    { key: 'e_waste_id', label: 'E waste' },
    { key: 'actions', label: '' },
]

const paginationOnly = computed(() => {
    if (!records) return {}
    const { data, ...rest } = records
    return rest
})

const filterForm = useForm({
    per_page: null,
    company_id: null,
    e_waste_id: null,
    date: null,
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.recycles.metal-compositions.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.is_active = urlParams.get('is_active') === 'true' ? true : null
    filterForm.is_inactive = urlParams.get('is_inactive') === 'true' ? true : null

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
                { text: 'Recycles', active: false },
                { text: 'Metal compositions', active: true },
            ],
        })
    )
    pageReady.value = true
})
</script>
