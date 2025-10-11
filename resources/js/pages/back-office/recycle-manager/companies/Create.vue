<template>

    <Head :title="isUpdate ? `${props.record?.name}` + ' edit' : 'Company create'" />

    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${props.record?.name}` + ' edit' : 'Company create'" header-tag="header">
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

                    <BCol md="12">
                        <BFormGroup label="Description">
                            <BFormTextarea v-if="pageReady" v-model="saveForm.description" size="sm"
                                placeholder="Enter description" rows="8"
                                :state="saveForm.errors.description ? false : null" />
                            <BFormInvalidFeedback v-if="saveForm.errors.description">
                                {{ saveForm.errors.description }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BFormGroup label="Address">
                            <BFormTextarea v-if="pageReady" v-model="saveForm.address" size="sm"
                                placeholder="Enter address" rows="4"
                                :state="saveForm.errors.address ? false : null" />
                            <BFormInvalidFeedback v-if="saveForm.errors.address">
                                {{ saveForm.errors.adaddress }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Email">
                            <BFormInput v-model="saveForm.email" :state="saveForm.errors.email ? false : null"
                                placeholder="Enter email" size="sm" type="email"/>
                            <BFormInvalidFeedback v-if="saveForm.errors.email">
                                {{ saveForm.errors.email }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Mobile">
                            <VueTelInput v-model="saveForm.mobile"
                                :state="saveForm.errors.mobile ? false : null"
                                :class="{ 'is-invalid': saveForm.errors.mobile }"
                                placeholder="Enter mobile number" mode="international" :autoFormat="true"
                                :disabledFetchingCountry="true" :dropdownOptions="{
                                    showDialCodeInList: true,
                                    showDialCodeInSelection: true,
                                    showFlags: true,
                                    showSearchBox: true,
                                    searchBoxPlaceholder: 'Search country...'
                                }" />
                            <BFormInvalidFeedback v-if="saveForm.errors.mobile">
                                {{ saveForm.errors.mobile }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>


                    <BCol md="6">
                        <BFormGroup label="Url">
                            <BFormInput v-model="saveForm.url" :state="saveForm.errors.url ? false : null"
                                placeholder="Enter url" size="sm" type="url"/>
                            <BFormInvalidFeedback v-if="saveForm.errors.url">
                                {{ saveForm.errors.url}}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <h5>Contact person</h5>
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Name">
                                    <BFormInput v-model="saveForm.contact_person_name" :state="saveForm.errors.contact_person_name ? false : null"
                                        placeholder="Enter name" size="sm" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.contact_person_name">
                                        {{ saveForm.errors.contact_person_name }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Designation">
                                    <BFormInput v-model="saveForm.contact_person_designation" :state="saveForm.errors.contact_person_designation ? false : null"
                                        placeholder="Enter designation" size="sm" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.contact_person_designation">
                                        {{ saveForm.errors.contact_person_designation }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Email">
                                    <BFormInput v-model="saveForm.contact_person_email" :state="saveForm.errors.contact_person_email ? false : null"
                                        placeholder="Enter email" size="sm" type="email"/>
                                    <BFormInvalidFeedback v-if="saveForm.errors.contact_person_email">
                                        {{ saveForm.errors.contact_person_email }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mobile">
                                    <VueTelInput v-model="saveForm.contact_person_mobile"
                                        :state="saveForm.errors.contact_person_mobile ? false : null"
                                        :class="{ 'is-invalid': saveForm.errors.contact_person_mobile }"
                                        placeholder="Enter mobile number" mode="international" :autoFormat="true"
                                        :disabledFetchingCountry="true" :dropdownOptions="{
                                            showDialCodeInList: true,
                                            showDialCodeInSelection: true,
                                            showFlags: true,
                                            showSearchBox: true,
                                            searchBoxPlaceholder: 'Search country...'
                                        }" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.contact_person_mobile">
                                        {{ saveForm.errors.contact_person_mobile }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Upload Thumbnail Image">
                                    <BFormFile v-model="saveForm.upload_thumbnail_image" size="sm" accept="image/*"
                                        :state="saveForm.errors.upload_thumbnail_image ? false : null"
                                        @change="onUploadThumbnailImageChange" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.upload_thumbnail_image }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>

                                <BCard class="mb-2" v-if="previewUploadThumbnailImage">
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure m-0">
                                            <img :src="previewUploadThumbnailImage" class="img-fluid img-thumbnail"
                                                width="325" height="325" />
                                            <figcaption class="figure-caption text-center">Uploaded Image</figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Select form media libery"></BFormGroup>
                                <SelectMediaFromMediaLibery input-prefix="thumbnail_image" :media-type="'image'"
                                    :fetch-url="route('search.medias')" @media-selected="onThumbnailMediaSelected" />
                                <BFormInvalidFeedback>
                                    {{ saveForm.errors.media_selected_thumbnail_image_url }}
                                </BFormInvalidFeedback>

                                <BCard
                                    v-if="saveForm.media_selected_thumbnail_image_url && !previewUploadThumbnailImage"
                                    class="mt-2">
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure">
                                            <img :src="saveForm.media_selected_thumbnail_image_url"
                                                class="img-fluid img-thumbnail" width="325" height="325" />
                                            <figcaption class="figure-caption text-center">Selected from Media
                                            </figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                        </BRow>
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
import SelectMediaFromMediaLibery from '@/components/back-office/media/SelectFromMediaLibery.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

import { VueTelInput } from 'vue-tel-input'

import 'vue-tel-input/vue-tel-input.css'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({ record: Object })

const isUpdate = computed(() => !!props.record?.slug)

const saveForm = useForm({
    name: props.record?.name || null,
    brief: props.record?.brief || null,
    description: props.record?.description || null,
    address: props.record?.address || null,
    email: props.record?.email || null,
    url: props.record?.url || null,
    mobile: props.record?.mobile || null,
    contact_person_name: props.record?.contact_person_name || null,
    contact_person_designation: props.record?.contact_person_designation || null,
    contact_person_email: props.record?.contact_person_email || null,
    contact_person_mobile: props.record?.contact_person_mobile || null,
    is_active: props.record?.is_active ?? true,

    upload_thumbnail_image: null,
    media_selected_thumbnail_image_url: null,
})

const previewUploadThumbnailImage = computed(() =>
    saveForm.upload_thumbnail_image
        ? URL.createObjectURL(saveForm.upload_thumbnail_image)
        : null
)

function onUploadThumbnailImageChange() {
    saveForm.media_selected_thumbnail_image_url = null
}

function onThumbnailMediaSelected(media) {
    saveForm.media_selected_thumbnail_image_url = media.url
    saveForm.upload_thumbnail_image = null
}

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
            route('back-office.recycle-manager.companies.update', { slug: props.record?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.recycle-manager.companies.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Recycle manager', href: route('back-office.recycle-manager.index') },
                { text: 'Companies', href: route('back-office.recycle-manager.companies.index') },
                { text: (isUpdate.value ? `${props.record?.name}` + " edit" : 'Company create'), active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
