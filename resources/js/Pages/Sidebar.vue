<template>
    <div
        class="fixed group left-0 top-0 z-20 min-h-screen h-screen lg:w-[calc(14rem)] border-r border-gray-300/40 bg-white w-[calc(3.73rem)] hover:w-56 hover:shadow-2xl overflow-y-auto">
        <div class="flex flex-col justify-between">
            <div>
                <div class="h-16 flex items-center border-b">
                    <Link href="/" method="GET" class="block w-max px-3 hover:text-black">
                    <div class="w-max flex items-center">
                        <img class="h-10" src="/images/koniriau.ico" alt="KONI Riau">
                        <div class="hidden lg:block mx-8 group-hover:block">KONI RIAU</div>
                    </div>
                    </Link>
                </div>
                <div class="mt-6">
                    <ul class="px-1 -ml-px font-medium tracking-wide">
                        <li class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/" method="GET" class="block py-3 w-[52px] group-hover:w-full  lg:w-full"
                                :class="{
                                    'selected': route().current('home'),
                                    'hover:text-sky-600': !route().current('home')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconHome class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Dashboard</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('admin') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/admin" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('admin'),
                                    'hover:text-sky-600': !route().current('admin')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconUserPentagon class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Pengurus</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('sports') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/sports" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('sports'),
                                    'hover:text-sky-600': !route().current('sports')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconOlympics class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Cabor</span>
                            </div>
                            </Link>
                        </li>

                        <li v-if="$page.props.user.permissions.includes('sports-admin') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/sports-admin" method="GET"
                                class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('sports-admin'),
                                    'hover:text-sky-600': !route().current('sports-admin')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconUsersGroup class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Pengurus Cabor</span>
                            </div>
                            </Link>
                        </li>

                        <li v-if="$page.props.user.permissions.includes('athlete') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/athlete" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('athlete'),
                                    'hover:text-sky-600': !route().current('athlete')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconRun class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Atlet KONI</span>
                            </div>
                            </Link>
                        </li>

                        <li aria-controls="dropdown-event" data-collapse-toggle="dropdown-event"
                            class="w-max space-y-4 group-hover:w-full lg:w-full cursor-pointer">
                            <div class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('event')
                                        || route().current('jenisEvent'),
                                    'hover:text-sky-600': !route().current('event')
                                        || !route().current('sportsParticipant')
                                        || !route().current('jenisEvent')
                                }">
                                <div class="w-max flex items-center px-3 gap-4">
                                    <IconConfetti class="h-7 w-7" />
                                    <span class="group-hover:block hidden lg:block">Event</span>
                                    <svg sidebar-toggle-item class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        </li>
                        <ul v-if="$page.props.user.permissions.includes('event') || $page.props.user.permissions.includes('sportsParticipant') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            id="dropdown-event" class="hidden py-2 space-y-2 bg-gray-200">

                            <li v-if="$page.props.user.permissions.includes('jenisEvent') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/jenis-event" method="GET"
                                class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('jenisEvent'),
                                    'hover:text-sky-600': !route().current('jenisEvent')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconCursorText class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Jenis Event</span>
                            </div>
                            </Link>
                        </li>

                            <li v-if="$page.props.user.permissions.includes('event') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                class="w-max space-y-4 group-hover:w-full lg:w-full">
                                <Link href="/event" method="GET"
                                    class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('event'),
                                    'hover:text-sky-600': !route().current('event')
                                }">
                                <div class="w-max flex items-center px-3 gap-4">
                                    <IconLicense class="h-7 w-7" />
                                    <span class="group-hover:block hidden lg:block">Daftar Event</span>
                                </div>
                                </Link>
                            </li>
                        </ul>

                        <li v-if="$page.props.user.permissions.includes('match') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/match" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('match'),
                                    'hover:text-sky-600': !route().current('match')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconCategory class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">No Pertandingan</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('phase') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/phase" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('phase'),
                                    'hover:text-sky-600': !route().current('phase')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconLayersSubtract class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Fase Pertandingan</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('achievement') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/achievement" method="GET"
                                class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('achievement'),
                                    'hover:text-sky-600': !route().current('achievement')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconAward class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Prestasi</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('coach') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/coach" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('coach'),
                                    'hover:text-sky-600': !route().current('coach')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconMeeple class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Pelatih</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('referee') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/referee" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('referee'),
                                    'hover:text-sky-600': !route().current('referee')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconUsers class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Wasit/Juri</span>
                            </div>
                            </Link>
                        </li>

                        <li aria-controls="dropdown-example" data-collapse-toggle="dropdown-example"
                            class="w-max space-y-4 group-hover:w-full lg:w-full cursor-pointer">
                            <div class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('physicalCheck') || route().current('laporan.kesehatan') || route().current('rekapDataCabor'),
                                    'hover:text-sky-600': !route().current('physicalCheck') || !route().current('laporan.kesehatan') || !route().current('rekapDataCabor')
                                }">
                                <div class="w-max flex items-center px-3 gap-4">
                                    <IconReport class="h-7 w-7" />
                                    <span class="group-hover:block hidden lg:block">Laporan</span>
                                    <svg sidebar-toggle-item class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                        </li>
                        <ul v-if="$page.props.user.permissions.includes('physicalCheck') || $page.props.user.permissions.includes('laporan.kesehatan') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            id="dropdown-example" class="hidden py-2 space-y-2 bg-gray-200">
                            <li v-if="$page.props.user.permissions.includes('rekapDataCabor') || $page.props.auth.user.email === 'admin@koniriau.org'"
                                class="w-max space-y-4 group-hover:w-full lg:w-full">
                                <Link href="/rekap-cabor" method="GET"
                                    class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('rekapDataCabor'),
                                    'hover:text-sky-600': !route().current('rekapDataCabor')
                                }">
                                <div class="w-max flex items-center px-3 gap-4">
                                    <IconFileText class="h-7 w-7" />
                                    <span class="group-hover:block hidden lg:block">Rekap Data Cabor</span>
                                </div>
                                </Link>
                            </li>
                        </ul>
                        <li v-if="$page.props.user.permissions.includes('users') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/users" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('users'),
                                    'hover:text-sky-600': !route().current('users')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconUser class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Users</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('profile') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/profile" method="GET" class="block py-3 w-[52px]  group-hover:w-full lg:w-full"
                                :class="{
                                    'selected': route().current('profile.show'),
                                    'hover:text-sky-600': !route().current('profile.show')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconUserCircle class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Profil</span>
                            </div>
                            </Link>
                        </li>
                        <li v-if="$page.props.user.permissions.includes('activityLog') || $page.props.auth.user.email === 'admin@koniriau.org'"
                            class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <Link href="/log-activities" method="GET"
                                class="block py-3 w-[52px]  group-hover:w-full lg:w-full" :class="{
                                    'selected': route().current('activityLog'),
                                    'hover:text-sky-600': !route().current('activityLog')
                                }">
                            <div class="w-max flex items-center px-3 gap-4">
                                <IconRefreshAlert class="h-7 w-7" />
                                <span class="group-hover:block hidden lg:block">Aktivitas User</span>
                            </div>
                            </Link>
                        </li>
                        <!-- <li class="w-max space-y-4 group-hover:w-full lg:w-full">
                            <div @click="contactPerson()"
                                class="w-max flex items-center px-3 gap-4 cursor-pointer bg-yellow-50 rounded-md">
                                <IconBrandWhatsapp class="h-7 w-7 text-lime-500 bg-lime-600 rounded-md p-1" />
                                <div class="flex flex-col font-medium">
                                    <span class="group-hover:block hidden lg:block">Contact Person</span>
                                    <small class="text-[8pt]">PULDATA Help Desk</small>
                                    <small class="text-[8pt]">(Services in office hours only)</small>
                                </div>
                            </div>
                        </li> -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Link } from '@inertiajs/vue3';
import { IconBusinessplan, IconUserCircle } from '@tabler/icons-vue';
import { IconUser } from '@tabler/icons-vue';
import { IconBrandOauth } from '@tabler/icons-vue';
import { IconCalendar } from '@tabler/icons-vue';
import { IconCertificate } from '@tabler/icons-vue';
import { IconFriends } from '@tabler/icons-vue';
import { IconLayersSubtract } from '@tabler/icons-vue';
import { IconTrafficCone } from '@tabler/icons-vue';
import { IconCategory } from '@tabler/icons-vue';
import {
    IconBuildingWarehouse,
    IconHome,
    IconListNumbers,
    IconUserPentagon,
    IconUsersGroup,
    IconOlympics,
    IconRun,
    IconMeeple,
    IconUsers,
    IconBuildingEstate,
    IconCalendarEvent,
    IconReportMedical,
    IconAward,
    IconAffiliate,
    IconReportAnalytics,
    IconBodyScan,
    IconClipboardHeart,
    IconReport,
    IconBrandWhatsapp,
    IconRefreshAlert,
    IconFileText,
    IconHeartRateMonitor,
    IconConfetti,
    IconLicense,
    IconCursorText,
    IconBuildingStadium,
    IconBuildingSkyscraper,
    IconLocationFilled,
    IconCarSuv,
    IconTrophyFilled
} from '@tabler/icons-vue';

export default {
    name: "Sidebar",
    components: {
        Link,
        IconHome,
        IconListNumbers,
        IconUserPentagon,
        IconUsersGroup,
        IconOlympics,
        IconRun,
        IconMeeple,
        IconUsers,
        IconBuildingEstate,
        IconCalendarEvent,
        IconBuildingWarehouse,
        IconAward,
        IconCategory,
        IconTrafficCone,
        IconBusinessplan,
        IconLayersSubtract,
        IconUser,
        IconBrandOauth,
        IconUserCircle,
        IconFriends,
        IconReportMedical,
        IconCertificate,
        IconReportAnalytics,
        IconBodyScan,
        IconClipboardHeart,
        IconReport,
        IconBrandWhatsapp,
        IconRefreshAlert,
        IconFileText,
        IconHeartRateMonitor,
        IconConfetti,
        IconLicense,
        IconCursorText,
        IconBuildingStadium,
        IconBuildingSkyscraper,
        IconLocationFilled,
        IconCarSuv,
        IconTrophyFilled
    },
    data() {
        return {
        };
    },
    props: {
    },
    computed: {
    },
    methods: {
        contactPerson() {
            window.open('https://wa.me/6282284038459')
        }
    },
};
</script>

<style>
.selected {
    @apply bg-gradient-to-r from-sky-600 to-cyan-400 hover:bg-gradient-to-r hover:from-cyan-400 hover:to-sky-600 text-white;
}
</style>
