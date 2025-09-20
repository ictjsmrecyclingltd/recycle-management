<template>

    <Head :title="`Item create`" />

    <div class="dynamic-page">

        <BCard :header="`Item create`" header-tag="header">
            <BRow class="g-3">
                <BCol md="12">

                    <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                        <BRow class="g-3">
                            <BCol md="12">
                                <BFormGroup label="Description" label-for="description">
                                    <TinyMCEEditor input-field="description" :form="saveForm" error-field="description"
                                        :isSimple="true" :textBoxHeight="250" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.description">
                                        {{ saveForm.errors.description }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Weight ({{ viteMetalComPositionsUnit }}) <span class="text-danger">*</span>
                                    </template>
                                    <BFormInput v-model="saveForm.weight" :state="saveForm.errors.weight ? false : null"
                                        placeholder="Enter weight" type="number" size="sm" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.weight">
                                        {{ saveForm.errors.weight }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Quantity <span class="text-danger">*</span>
                                    </template>
                                    <BFormInput v-model="saveForm.quantity"
                                        :state="saveForm.errors.quantity ? false : null" placeholder="Enter quantity"
                                        type="number" size="sm" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.quantity">
                                        {{ saveForm.errors.quantity }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="12">
                                <BFormGroup label="Remark" label-for="remark">
                                    <TinyMCEEditor input-field="remark" :form="saveForm" error-field="remark"
                                        :isSimple="true" :textBoxHeight="250" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.remark">
                                        {{ saveForm.errors.remark }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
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
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import TinyMCEEditor from '@/components/common/tinymce/TinyMCEEditor.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    record: Object,
    metalComposition: Object
})

const viteMetalComPositionsUnit = import.meta.env.VITE_METAL_COMPOSITIONS_UNIT;

const isUpdate = computed(() => !!props.record?.slug)

const saveForm = useForm({
    weight: props.record?.weight || null,
    quantity: props.record?.quantity || null,
    remark: props.record?.remark || null,
    description: props.record?.description || null,
})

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
            route('back-office.recycle-manager.metal-compositions.metal-composition-items.update', { metalCompositionSlug: props.metalComposition?.slug, slug: props.record?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.recycle-manager.metal-compositions.metal-composition-items.save', { metalCompositionSlug: props.metalComposition?.slug }), requestConfig)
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
                { text: `${props.metalComposition?.uuid}`, href: route('back-office.recycle-manager.metal-compositions.details', { slug: props.metalComposition?.slug }) },
                { text: 'Metal composition items', href: route('back-office.recycle-manager.metal-compositions.metal-composition-items.index', { metalCompositionSlug: props.metalComposition?.slug }) },
                { text: `Item create`, active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
