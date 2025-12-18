<template>

    <BRow class="g-3">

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
                <BTable :items="records?.data" :fields="tableFields" bordered responsive hover small>
                    <template #cell(sl)="data">
                        {{ data.index + 1 }}
                    </template>

                    <template #cell(created_at)="data">
                        {{ formatDateTime(data.item.created_at) }}
                    </template>
                </BTable>
                <ModelPagination :pagination="paginationOnly" />
            </div>
        </BCol>
    </BRow>

</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/ModelPagination.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { computed, onMounted, nextTick,} from 'vue'
import { useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faFilter,
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'

FontAwesomeLibrary.add(faFilter)

defineOptions({ layout: Layout })

const viteMetalComPositionsUnit = import.meta.env.VITE_METAL_COMPOSITIONS_UNIT;


const { records, metalComposition } = defineProps({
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
]

const paginationOnly = computed(() => {
    if (!records) return {}
    const { data, ...rest } = records
    return rest
})

const filterForm = useForm({
    per_page: '',
    date: '',
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.recycles.metal-compositions.details.index', { slug: metalComposition?.slug }), cleanParams, {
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

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.date = urlParams.get('date') || ''

    await nextTick()
})
</script>
