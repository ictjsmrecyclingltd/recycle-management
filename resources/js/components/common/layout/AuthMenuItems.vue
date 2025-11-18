<template>
    <BNav pills vertical>
        <BNavItem :href="route('auth-user.dashboard.index')"
            :link-class="{ active: isCurrentPage('/auth-user/dashboard/*') }">
            <FontAwesomeIcon icon="gauge" />
            Dashboard
        </BNavItem>

        <BNavItem :href="route('back-office.medias.index')"
            :link-class="{ active: isCurrentPage('/back-office/media/*') }" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="photo-film" />
            Media
        </BNavItem>

        <BNavItem :href="route('back-office.recycles.metal-compositions.index')"
            :link-class="{ active: isCurrentPage('/back-office/recycles/*') }">
            <FontAwesomeIcon icon="recycle" />
            Recycles
        </BNavItem>

        <BNavItem role="button" @click.prevent="toggleShowSubMenu('RecycleManager')"
            class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="star" />
            Recycle Manager
            <FontAwesomeIcon :icon="isSubMenuVisible('RecycleManager') ? 'chevron-up' : 'chevron-down'" />
        </BNavItem>

        <BCollapse :visible="isSubMenuVisible('RecycleManager')" class="ms-3" v-if="authUser?.is_administrator">
            <BNav pills vertical>

                <BNavItem :href="route('back-office.recycle-manager.companies.index')"
                    :link-class="{ active: isCurrentPage('/back-office/recycle-manager/companies/*') }">
                    <FontAwesomeIcon icon="building" /> Companies
                </BNavItem>

                <BNavItem :href="route('back-office.recycle-manager.metal-compositions.index')"
                    :link-class="{ active: isCurrentPage('/back-office/recycle-manager/metal-compositions/*') }">
                    <FontAwesomeIcon icon="recycle" /> Metal compositions
                </BNavItem>
            </BNav>
        </BCollapse>

        <!-- User Manager -->
        <BNavItem role="button" @click.prevent="toggleShowSubMenu('UserManager')"
            class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="users" />
            User Manager
            <FontAwesomeIcon :icon="isSubMenuVisible('UserManager') ? 'chevron-up' : 'chevron-down'" />
        </BNavItem>

        <BCollapse :visible="isSubMenuVisible('UserManager')" class="ms-3" v-if="authUser?.is_administrator">
            <BNav pills vertical>
                <BNavItem :href="route('back-office.user-manager.users.index')"
                    :link-class="{ active: isCurrentPage('/back-office/user-manager/users/*') }">
                    <FontAwesomeIcon icon="user" />
                    Users
                </BNavItem>
            </BNav>
        </BCollapse>
    </BNav>
</template>

<script setup>
import { ref } from "vue";
import { usePage } from "@inertiajs/vue3";

import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

import {
    faBed, faBars, faUser, faUsers, faUserTag, faLayerGroup, faPhotoFilm,
    faChartLine, faBox, faGear, faChevronDown, faShop, faRectangleList,
    faMagnifyingGlass, faRightFromBracket, faFileInvoice, faTicket,
    faGauge, faRecycle, faStar,
} from "@fortawesome/free-solid-svg-icons";

library.add(
    faBed, faBars, faUser, faUsers, faUserTag, faLayerGroup, faGauge,
    faPhotoFilm, faChartLine, faBox, faGear, faChevronDown, faShop,
    faRectangleList, faMagnifyingGlass, faRightFromBracket, faFileInvoice,
    faTicket, faRecycle, faStar,
);

defineProps(["authUser"]);
const page = usePage();

const subMenus = ref({
    UserManager: false,
    Shop: false,
    Reports: false,
});

function toggleShowSubMenu(key) {
    subMenus.value[key] = !subMenus.value[key];
}

function isSubMenuVisible(key) {
    const routeMap = {
        UserManager: '/back-office/user-manager/*',
        Shop: '/back-office/shop/*',
        Reports: '/back-office/reports/*',
    };
    const inRoute = isCurrentPage(routeMap[key] || '');
    return subMenus.value[key] || inRoute;
}

function isCurrentPage(url) {
    const currentUrl = typeof page.url === 'string' ? page.url.replace(/\/+$/, '') : '';
    const cleanUrl = url.replace(/\/+$/, '');
    if (cleanUrl.endsWith('/*')) {
        const basePattern = cleanUrl.slice(0, -2);
        return currentUrl === basePattern || currentUrl.startsWith(basePattern + '/');
    }
    return currentUrl === cleanUrl;
}

</script>
