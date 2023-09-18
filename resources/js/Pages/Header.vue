<template>
    <div class="h-16 border-b border-gray-300/40">
        <nav class="mx-auto flex items-center justify-between py-5 px-8">
            <div class="mr-1 font-medium ">{{title}}</div>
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
                                <a
                                    href="#"
                                    class="flex p-2 font-medium  rounded-md hover:bg-gray-100 hover:text-black"
                                    >
                                    <IconUserCircle class="mr-2" />
                                    Profil
                                </a>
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
        </nav>
    </div>
</template>

<script>
    import { Link } from '@inertiajs/vue3';
    import { IconChevronDown, IconLogout, IconUserCircle } from '@tabler/icons-vue';

    export default {
        name: "Header",
        components: {
            Link,
            IconChevronDown,
            IconLogout,
            IconUserCircle
        },
        data() {
            return {
                dropdownOpen: false,
            };
        },
        props: {
            title: String,
        },
        computed: {
            username() {
                return this.$page.props.auth.user.username;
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
        },
    };
</script>

