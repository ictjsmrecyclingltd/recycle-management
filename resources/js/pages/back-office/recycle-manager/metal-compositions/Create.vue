<template>

    <Head :title="isUpdate ? `${props.record?.uuid}` + ' edit' : 'Metal composition create'" />

    <div class="dynamic-page">

        <BCard :header="isUpdate ? `${props.record?.uuid}` + ' edit' : 'Metal composition create'" header-tag="header">
            <BRow class="g-3">
                <BCol md="12">

                    <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Date <span class="text-danger">*</span>
                                    </template>
                                    <BFormInput v-model="saveForm.date" :state="saveForm.errors.date ? false : null"
                                        placeholder="Enter date" type="date" size="sm" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.date">
                                        {{ saveForm.errors.date }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Company <span class="text-danger">*</span>
                                    </template>

                                    <VSelectInfinityLoadingApi :selectedItem="props.record?.company"
                                        fieldName="company_id" :form="saveForm" :apiUrl="route('search.companies')"
                                        :error="saveForm.errors.company_id" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.company_id">
                                        {{ saveForm.errors.company_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        E waste <span class="text-danger">*</span>
                                    </template>

                                    <VSelectInfinityLoadingApi :selectedItem="props.record?.e_waste"
                                        fieldName="e_waste_id" :form="saveForm" :apiUrl="route('search.e-wastes')"
                                        :error="saveForm.errors.e_waste_id" selectedLabelKey="full_name"
                                        selectedValueKey="id" apiLabelKey="full_name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.e_waste_id">
                                        {{ saveForm.errors.e_waste_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6"></BCol>

                            <BCol md="6">
                                <BRow>
                                    <BCol md="4" class="d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Active</label>
                                    </BCol>
                                    <BCol md="8">
                                        <BFormCheckbox v-model="saveForm.is_active" switch size="sm" />
                                    </BCol>
                                </BRow>
                            </BCol>

                            <BCol md="12" class="text-center">
                                <BButton type="submit" variant="outline-success" :disabled="saveForm.processing"
                                    size="sm">
                                    <BSpinner small v-if="saveForm.processing" />
                                    <FontAwesomeIcon icon="save" v-else class="me-1" />
                                    Save
                                </BButton>
                            </BCol>
                        </BRow>
                    </BForm>
                </BCol>

                <BCol md="12">
                    <div class=" border border-1 p-2">
                        <h5>Metal composition item sync</h5>
                        <MetalCompositionItemSync :records="props?.metalCompositionItems" :metal-composition="record" />
                    </div>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'
import MetalCompositionItemSync from '@/components/back-office/metal-composition/MetalCompositionItemSync.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

import { formatDate } from '@/composables/useDateTime'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    record: Object,
    metalCompositionItems: Object
})

const isUpdate = computed(() => !!props.record?.slug)

const saveForm = useForm({
    date: props.record?.date ? formatDate(props.record?.date, 'Y-m-d') : null,
    is_active: props.record?.is_active ?? true,
    company_id: props.record?.company_id || null,
    e_waste_id: props.record?.e_waste_id || null,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.date || saveForm.date.trim() === '') {
        saveForm.setError('date', 'Date is required.')
        valid = false
    }

    if (!saveForm.company_id) {
        saveForm.setError('company_id', 'Company is required.')
        valid = false
    }

    if (!saveForm.e_waste_id) {
        saveForm.setError('e_waste_id', 'E waste is required.')
        valid = false
    }

    return valid
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    saveForm.processing = true

    const requestConfig = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.reset()
            saveForm.clearErrors()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
        },
        onFinish: () => {
            saveForm.processing = false
        }
    }

    if (isUpdate.value) {
        intertiaJsRoute.post(
            route('back-office.recycle-manager.metal-compositions.update', { slug: props.record?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.recycle-manager.metal-compositions.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle manager', href: route('back-office.recycle-manager.index') },
                { text: 'Metal compositions', href: route('back-office.recycle-manager.metal-compositions.index') },
                { text: (isUpdate.value ? `${props.record?.uuid}` + " edit" : 'Metal composition create'), active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
