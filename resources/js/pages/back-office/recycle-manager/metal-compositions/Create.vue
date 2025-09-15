<template>

    <Head :title="isUpdate ? `${props.record?.name}` + ' edit' : 'Metal composition create'" />

    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${props.record?.name}` + ' edit' : 'Metal composition create'" header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name" :state="saveForm.errors.name ? false : null"
                                placeholder="Enter name" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Company <span class="text-danger">*</span>
                            </template>

                            <VSelectInfinityLoadingApi :selectedItem="props.record?.company" fieldName="company_id"
                                :form="saveForm" :apiUrl="route('search.companies')" :error="saveForm.errors.company_id"
                                selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                :multiple="false" v-if="pageReady" />

                            <BFormInvalidFeedback v-if="saveForm.errors.company_id">
                                {{ saveForm.errors.company_id }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Lot number">
                            <BFormInput v-model="saveForm.lot_number" type="text" size="sm"
                                placeholder="Enter lot number" :state="saveForm.errors.lot_number ? false : null" />
                            <BFormInvalidFeedback>
                                {{ saveForm.errors.lot_number }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup :label="'Weight (' + `${metalConpositionUnit}` + ')'">
                            <BFormInput v-model="saveForm.weight" type="number" size="sm" step="0.001" min="0"
                                placeholder="Enter weight" :state="saveForm.errors.weight ? false : null" />
                            <BFormInvalidFeedback>
                                {{ saveForm.errors.weight }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BFormGroup label="Description">
                            <TinyMCEEditor input-field="description" :form="saveForm" error-field="description"
                                :isSimple="true" />
                            <BFormInvalidFeedback v-if="saveForm.errors.description">
                                {{ saveForm.errors.description }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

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
                        <BButton type="submit" variant="outline-success" :disabled="saveForm.processing" size="sm">
                            <BSpinner small v-if="saveForm.processing" />
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
                            Save
                        </BButton>
                    </BCol>
                </BRow>
            </BForm>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import VSelectInfinityLoadingApi from '@/components/common/form/VSelectInfinityLoadingApi.vue'
import TinyMCEEditor from '@/components/common/tinymce/TinyMCEEditor.vue'

import { computed, ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({ record: Object })

const isUpdate = computed(() => !!props.record?.slug)

const metalConpositionUnit = import.meta.env.VITE_METAL_COMPOSITIONS_UNIT

const saveForm = useForm({
    name: props.record?.name || null,
    description: props.record?.description || null,
    is_active: props.record?.is_active ?? true,
    company_id: props.record?.company_id || null,
    weight: props.record?.weight || null,
    lot_number: props.record?.lot_number || null,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name', 'Name is required.')
        valid = false
    } else if (saveForm.name.length > 200) {
        saveForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!saveForm.company_id) {
        saveForm.setError('company_id', 'Company is required.')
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
                { text: (isUpdate.value ? `${props.record?.name}` + " edit" : 'Metal composition create'), active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
