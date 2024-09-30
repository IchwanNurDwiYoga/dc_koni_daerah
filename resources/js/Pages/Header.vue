<template>
    <div class="h-16 border-b border-gray-300/40">
        <nav class="mx-auto flex items-center justify-between py-5 px-8">
            <div class="mr-1 font-medium">{{ title }}</div>
            <div class="relative">
                <input
                    v-model="searchQuery"
                    @input="search"
                    class="py-1 px-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:border-transparent"
                    placeholder="Cari Atlet"
                />
                <IconSearch class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400" />
            </div>
            <div class="relative" @click="toggleFlyout">
                <button
                    class="flex items-center gap-x-1 text-sm hover:text-black font-semibold leading-6  cursor-pointer"
                >
                    {{ username }}
                    <IconChevronDown />
                </button>
                <div
                    ref="flyoutMenu"
                    class="absolute right-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10"
                    :class="{ hidden: !dropdownOpen, 'flex flex-col': dropdownOpen }"
                >
                    <ul>
                        <li>
                            <Link
                                :href="`/profile/${id}`"
                                class="flex p-2 font-medium  rounded-md hover:bg-gray-100 hover:text-black"
                            >
                                <IconUserCircle class="mr-2" />
                                Profil
                            </Link>
                        </li>
                        <li class="border-t border-gray-300/40">
                            <Link
                                href="/logout"
                                method="POST"
                                as="button"
                                class="flex w-full p-2 font-medium  rounded-md hover:bg-gray-100 hover:text-black"
                            >
                                <IconLogout class="mr-2" />
                                Logout
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>
            <div
                    ref="megaDropdown"
                    class="absolute top-16 w-auto left-40 sm:left-80 md:left-80 right-24 bg-white border border-gray-200 rounded-lg shadow-lg z-10 mega-dropdown-transition"
                    :class="{ hidden: !megaDropdownOpen, 'block': megaDropdownOpen }"
                >
                    <div v-if="loader" class="p-4 flex items-center justify-center">
                        <IconLoader2 class="animate-spin h-12 w-12 text-gray-400" />
                    </div>
                    <div v-else class="p-4">
                        Hasil pencarian untuk <span class="font-semibold">{{ searchQuery }}</span>
                        <div v-if="athletes.length !== 0" class="mt-2">
                                <div class="flow-root">
                                    <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <li v-for="athlete in athletes" :key="athlete.id" class="py-3 sm:py-4">
                                            <Link
                                                :href="`/athlete/detail/${athlete.id}`"
                                                class="flex p-2 font-medium  rounded-md hover:bg-gray-100 hover:text-black"
                                                >
                                                <div class="flex items-center space-x-4">
                                                    <div class="flex-shrink-0">
                                                        <img class="h-8" :src="athlete.profil.foto_image" :alt="athlete.profil.nama">
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                                        {{ athlete.profil.nama }}
                                                        </p>
                                                        <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                                                        {{ athlete.profil.nik }}
                                                        </p>
                                                    </div>
                                                    <div class="flex flex-col">
                                                        <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                                        {{ athlete.cabor.nama }}
                                                        </p>
                                                        <p class="text-sm text-gray-500 truncate dark:text-gray-400">
                                                        Atlet {{ athlete.status_keatletan }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </Link>
                                        </li>
                                    </ul>
                                </div>
                        </div>
                        <div v-else class="mt-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ditemukan</p>
                        </div>
                    </div>
                </div>
        </nav>
    </div>
</template>

<script>
import { Link, router } from '@inertiajs/vue3';
import { IconLoader2, IconSearch } from '@tabler/icons-vue';
import { IconChevronDown, IconLogout, IconUserCircle } from '@tabler/icons-vue';
import { debounce } from 'lodash'
import axios from 'axios';

export default {
    name: "Header",
    components: {
    Link,
    IconChevronDown,
    IconLogout,
    IconUserCircle,
    IconSearch,
    IconLoader2
},
    data() {
        return {
            dropdownOpen: false,
            searchQuery: '',
            megaDropdownOpen: false, // Tambahkan ini
            loader: false,
            athletes: [],
        };
    },
    props: {
        title: String,
    },
    computed: {
        username() {
            return this.$page.props.auth.user.username;
        },
        id() {
            return this.$page.props.auth.user.id;
        },
    },
    methods: {
        toggleFlyout() {
            this.dropdownOpen = !this.dropdownOpen;
            if (this.dropdownOpen) {
                // Add an event listener to detect clicks outside the menu
                document.addEventListener('click', this.closeFlyoutOnClickOutside);
            } else {
                // Remove the event listener when closing the menu
                document.removeEventListener('click', this.closeFlyoutOnClickOutside);
            }
        },
        closeFlyoutOnClickOutside(event) {
            // Check if the click event target is outside of the button and menu
            if (
                !this.$refs.flyoutMenu.contains(event.target) &&
                event.target !== this.$el.querySelector('.cursor-pointer')
            ) {
                this.dropdownOpen = false;
                // Remove the event listener after closing the menu
                document.removeEventListener('click', this.closeFlyoutOnClickOutside);
            }
        },
        search() {
            this.loader = true
            if (this.searchQuery.trim() === '') {
                this.athletes = []
                this.loader = false
                return
            }else{
                this.searchDebounce()
            }
        },

        searchDebounce: debounce(function(){
            axios.get('/athlete/search', {
                params: {
                    search: this.searchQuery
                }
            })
            .then((response) => {
                this.athletes = response.data['data']
                this.loader = false
            })
            .catch((error) => {
                console.log(error)
            })
        },1000)
    },
    watch: {
        searchQuery(newValue) {
            if (newValue.trim() !== '') {
                // Jika searchQuery tidak kosong, buka mega dropdown
                this.megaDropdownOpen = true;
            } else {
                // Jika searchQuery kosong, tutup mega dropdown
                this.megaDropdownOpen = false;
            }
        },
    },
};
</script>

<style>
.mega-dropdown-transition-enter-active, .mega-dropdown-transition-leave-active {
  transition: opacity 0.3s ease-in;
}
.mega-dropdown-transition-enter, .mega-dropdown-transition-leave-to {
  opacity: 0;
}
</style>
