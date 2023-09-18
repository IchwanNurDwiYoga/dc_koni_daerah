<template>
    <Head :title="title" />
        <Layout :title="title">
        <div class="container">
            <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                        <div class="flex-1 flex items-center space-x-2">
                            <h5>
                                <span class="text-gray-500">Semua pengurus: </span>
                                <span class="dark:text-white">{{data.length}}</span>
                            </h5>
                            <!-- <h5 class="text-gray-500 dark:text-gray-400 ml-1">1-100 (436)</h5> -->
                            <!-- <button type="button" class="group" data-tooltip-target="results-tooltip"> -->
                            <!--     <IconInfoCircle class="w-5 h-5 text-gray-400 group-hover:text-gray-500" /> -->
                            <!--     <span class="sr-only">More info</span> -->
                            <!-- </button> -->
                            <!-- <div id="results-tooltip" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip dark:bg-gray-700"> -->
                            <!--     Showing 1-100 of 436 results -->
                            <!--     <div class="tooltip-arrow" data-popper-arrow=""></div> -->
                            <!-- </div> -->
                        </div>
                        <!-- <div class="flex-shrink-0 flex flex-col items-start md:flex-row md:items-center lg:justify-end space-y-3 md:space-y-0 md:space-x-3"> -->
                        <!--     <button type="button" class="flex-shrink-0 inline-flex items-center justify-center py-2 px-3 text-xs font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700"> -->
                        <!--         <IconSettingsFilled class="w-4 h-4 mr-1.5" /> -->
                        <!--         Table settings -->
                        <!--     </button> -->
                        <!-- </div> -->
                    </div>
                    <div class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                        <div class="w-full md:w-1/2">
                            <form class="flex items-center">
                                <label for="simple-search" class="sr-only">Cari</label>
                                <div class="relative w-full">
                                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                        <IconSearch class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <input type="text" id="simple-search" placeholder="Cari pengurus" required="" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                </div>
                            </form>
                        </div>
                        <div class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                            <button @click="openModal" type="button" id="createProductButton" class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
                                <IconPlus class="w-4 h-4 mr-1.5" />
                                Tambah pengurus
                            </button>
                            <button id="filterDropdownButton" data-dropdown-toggle="filterDropdown" class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" type="button">
                                <IconFilterFilled class="w-4 h-4 mr-1.5" />
                                Opsi filter
                                <IconChevronDown class="w-4 h-4 ml-1.5" />
                            </button>
                            <div id="filterDropdown" class="z-10 hidden px-3 pt-1 bg-white rounded-lg shadow w-80 dark:bg-gray-700 right-0">
                                <div class="flex items-center justify-between pt-2">
                                    <h6 class="text-sm font-medium text-black dark:text-white">Filters</h6>
                                    <div class="flex items-center space-x-3">
                                        <a href="#" class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">Save view</a>
                                        <a href="#" class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">Clear all</a>
                                    </div>
                                </div>
                                <div class="pt-3 pb-2">
                                    <label for="input-group-search" class="sr-only">Search</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <IconSearch class="w-5 h-5 text-gray-400" />
                                        </div>
                                        <input type="text" id="input-group-search" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Search keywords...">
                                    </div>
                                </div>
                                <div id="accordion-flush" data-accordion="collapse" data-active-classes="text-black dark:text-white" data-inactive-classes="text-gray-500 dark:text-gray-400">
                                    <!-- Category -->
                                    <h2 id="category-heading">
                                        <button type="button" class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700" data-accordion-target="#category-body" aria-expanded="true" aria-controls="category-body">
                                            <span>Category</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon=""/>
                                        </button>
                                    </h2>
                                    <div id="category-body" class="hidden" aria-labelledby="category-heading">
                                        <div class="py-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <ul class="space-y-2">
                                                <li class="flex items-center">
                                                    <input id="apple" type="checkbox" value="" class="w-4 h-4 bg-gray-100 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                    <label for="apple" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">Ketua (1)</label>
                                                </li>
                                                <a href="#" class="flex items-center text-sm font-medium text-primary-600 dark:text-primary-500 hover:underline">View all</a>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Price -->
                                    <h2 id="price-heading">
                                        <button type="button" class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700" data-accordion-target="#price-body" aria-expanded="true" aria-controls="price-body">
                                            <span>Price</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon=""/>
                                        </button>
                                    </h2>
                                    <div id="price-body" class="hidden" aria-labelledby="price-heading">
                                        <div class="flex items-center py-2 space-x-3 font-light border-b border-gray-200 dark:border-gray-600"><select id="price-from" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"><option disabled="" selected="">From</option><option>$500</option><option>$2500</option><option>$5000</option></select><select id="price-to" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"><option disabled="" selected="">To</option><option>$500</option><option>$2500</option><option>$5000</option></select></div>
                                    </div>
                                    <!-- Worldwide Shipping -->
                                    <h2 id="worldwide-shipping-heading">
                                        <button type="button" class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 border-b border-gray-200 dark:border-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700" data-accordion-target="#worldwide-shipping-body" aria-expanded="true" aria-controls="worldwide-shipping-body">
                                            <span>Worldwide Shipping</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon=""/>
                                        </button>
                                    </h2>
                                    <div id="worldwide-shipping-body" class="hidden" aria-labelledby="worldwide-shipping-heading">
                                        <div class="py-2 space-y-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <label class="relative flex items-center cursor-pointer">
                                                <input type="checkbox" value="" class="sr-only peer" name="shipping" checked="">
                                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300">North America</span>
                                            </label>
                                        </div>
                                    </div>
                                    <!-- Rating -->
                                    <h2 id="rating-heading">
                                        <button type="button" class="flex items-center justify-between w-full py-2 px-1.5 text-sm font-medium text-left text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700" data-accordion-target="#rating-body" aria-expanded="true" aria-controls="rating-body">
                                            <span>Rating</span>
                                            <IconChevronDown class="w-5 h-5 rotate-180 shrink-0" data-accordion-icon=""/>
                                        </button>
                                    </h2>
                                    <div id="rating-body" class="hidden" aria-labelledby="rating-heading">
                                        <div class="py-2 space-y-2 font-light border-b border-gray-200 dark:border-gray-600">
                                            <div class="flex items-center">
                                                <input id="five-stars" type="radio" value="" name="rating" class="w-4 h-4 bg-gray-100 border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="five-stars" class="flex items-center ml-2">
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="four-stars" type="radio" value="" name="rating" class="w-4 h-4 bg-gray-100 border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="four-stars" class="flex items-center ml-2">
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="three-stars" type="radio" value="" name="rating" checked="" class="w-4 h-4 bg-gray-100 border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="three-stars" class="flex items-center ml-2">
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="two-stars" type="radio" value="" name="rating" class="w-4 h-4 bg-gray-100 border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="two-stars" class="flex items-center ml-2">
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                </label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="one-star" type="radio" value="" name="rating" class="w-4 h-4 bg-gray-100 border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                                <label for="one-star" class="flex items-center ml-2">
                                                    <IconStarFilled class="w-5 h-5 text-yellow-400" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                    <IconStarFilled class="w-5 h-5 text-gray-300 dark:text-gray-500" />
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3 w-full md:w-auto">
                                <button id="actionsDropdownButton" data-dropdown-toggle="actionsDropdown" class="w-full md:w-auto flex items-center justify-center py-2 px-4 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700" type="button">
                                    Aksi
                                    <IconChevronDown class="w-4 h-4 ml-1.5" />
                                </button>
                                <div id="actionsDropdown" class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                    <ul class="py-1 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="actionsDropdownButton">
                                        <li>
                                            <a href="#" class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Mass Edit</a>
                                        </li>
                                    </ul>
                                    <div class="py-1">
                                        <a href="#" class="block py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">Delete all</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">
                                        <div class="flex items-center">
                                            <input id="checkbox-all" type="checkbox" class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="checkbox-all" class="sr-only">checkbox</label>
                                        </div>
                                    </th>
                                    <th scope="col" class="p-4">Nama</th>
                                    <th scope="col" class="p-4">Jabatan</th>
                                    <th scope="col" class="p-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="field in data" :key="field.id" class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <td class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input id="checkbox-table-search-1" type="checkbox" onclick="event.stopPropagation()" class="w-4 h-4 text-primary-600 bg-gray-100 rounded border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="checkbox-table-search-1" class="sr-only">checkbox</label>
                                        </div>
                                    </td>
                                    <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center mr-3">
                                            <img :src="field.foto" alt="iMac Front Image" class="h-8 w-auto mr-3">
                                            {{field.nama}}
                                        </div>
                                    </th>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-medium px-2 py-0.5 rounded"
                                            :class="{
                                            'bg-red-400 text-white': field.jabatan == 'Ketua',
                                            'bg-green-400 text-white': field.jabatan !== 'Ketua'
                                            }"
                                            >
                                            {{field.jabatan}}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        <div class="flex items-center space-x-4">
                                            <button @click="updateDrawer(field)" id="btn-drawer-update" type="button"  aria-controls="drawer-update-product" class="py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                                <IconEdit class="w-4 h-4 mr-2 -ml-0.5" />
                                                Edit
                                            </button>
                                            <button @click="previewDrawer(field)" id="btn-drawer-preview" type="button"  aria-controls="drawer-read-product-advanced" class="py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                <IconEyeFilled class="w-4 h-4 mr-2 -ml-0.5" />
                                                Preview
                                            </button>
                                            <button @click="modalHapus(field)" type="button" data-modal-target="delete-modal" data-modal-toggle="delete-modal" class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                <IconTrash class="w-4 h-4 mr-2 -ml-0.5" />
                                                Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4" aria-label="Table navigation">
                        <span class="text-sm font-normal text-gray-500 dark:text-gray-400">
                            Showing
                            <span class="font-semibold text-gray-900 dark:text-white">1-10</span>
                            of
                            <span class="font-semibold text-gray-900 dark:text-white">1000</span>
                        </span>
                        <ul class="inline-flex items-stretch -space-x-px">
                            <li>
                                <a href="#" class="flex items-center justify-center h-full py-1.5 px-3 ml-0 text-gray-500 bg-white rounded-l-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                    <span class="sr-only">Previous</span>
                                    <IconChevronLeft class="w-5 h-5" />
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-center text-sm py-2 px-3 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">1</a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-center h-full py-1.5 px-3 leading-tight text-gray-500 bg-white rounded-r-lg border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                    <span class="sr-only">Next</span>
                                    <IconChevronRight class="w-5 h-5" />
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- End block -->
            <div id="createProductModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] md:h-full">
                <div class="relative p-4 w-full max-w-3xl h-full md:h-full">
                    <!-- Modal content -->
                    <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                        <!-- Modal header -->
                        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tambah Pengurus</h3>
                            <button @click="closeModal" type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" >
                                <IconX class="w-5 h-5" />
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <form @submit.prevent="submit">
                            <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                <div>
                                    <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Pengurus</label>
                                    <input type="text" name="nama" id="nama" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan nama pengurus" v-model="form.nama" required="">
                                </div>
                                <div><label for="jenis-kelamin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis Kelamin</label>
                                    <select v-model="form.jenis_kelamin" id="jenis-kelamin" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                        <option value="" disabled>Pilih jenis kelamin</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="jabatan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jabatan</label>
                                    <input v-model="form.jabatan" type="text" name="jabatan" id="jabatan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan jabatan" required="">
                                </div>
                                <div>
                                    <label for="nik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor Induk Keluarga</label>
                                    <input v-model="form.nik" type="number" name="nik" id="nik" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan NIK" required="">
                                </div>
                                <div>
                                    <label for="nomor-hp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor HP</label>
                                    <input v-model="form.nomor_hp" type="number" name="nomor_hp" id="nomor-hp" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan nomor HP" required="">
                                </div>
                                <div>
                                    <label for="pendidikan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pendidikan</label>
                                    <select v-model="form.pendidikan" id="pendidikan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                                        <option value="" disabled>Pilih tingkat pendidikan</option>
                                        <option v-for="item in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']" :key="item" :value="item">{{item}}</option>
                                    </select>

                                </div>
                                <div>
                                    <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Lahir</label>
                                    <input v-model="form.tanggal_lahir" type="date" name="tanggal_lahir" id="tanggal-lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Pilih tanggal lahir" required="">
                                </div>
                                <div>
                                    <label for="tempat-lahir" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tempat Lahir</label>
                                    <input v-model="form.tempat_lahir" type="text" name="tempat_lahir" id="tempat-lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan tempat lahir" required="">
                                </div>
                                <div class="sm:col-span-2"><label for="alamat" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</label><textarea v-model="form.alamat" id="alamat" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Masukkan alamat"></textarea></div>
                            </div>
                            <!-- <div class="mb-4 space-y-4 sm:flex sm:space-y-0"> -->
                            <!--     <div class="flex items-center mr-4"> -->
                            <!--         <input id="inline-checkbox" type="checkbox" value="" name="sellingType" class="w-4 h-4 bg-gray-100 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"> -->
                            <!--         <label for="inline-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">In-store only</label> -->
                            <!--     </div> -->
                            <!--     <div class="flex items-center mr-4"> -->
                            <!--         <input id="inline-2-checkbox" type="checkbox" value="" name="sellingType" class="w-4 h-4 bg-gray-100 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"> -->
                            <!--         <label for="inline-2-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Online selling only</label> -->
                            <!--     </div> -->
                            <!--     <div class="flex items-center mr-4"> -->
                            <!--         <input checked="" id="inline-checked-checkbox" type="checkbox" value="" name="sellingType" class="w-4 h-4 bg-gray-100 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"> -->
                            <!--         <label for="inline-checked-checkbox" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Both in-store and online</label> -->
                            <!--     </div> -->
                            <!-- </div> -->
                            <div class="mb-4">
                                <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto</span>
                                <div class="flex justify-center items-center w-full">
                                    <label for="dropzone-file-foto" class="flex flex-col justify-center items-center w-full h-64 bg-gray-50 rounded-lg border-2 border-gray-300 border-dashed cursor-pointer dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                        <div class="flex flex-col justify-center items-center pt-5 pb-6">
                                            <IconCloudUpload class="w-8 h-8 text-gray-400" />
                                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold">Klik untuk <i>upload</i></span>
                                            atau '<i>drag and drop</i>'
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG atau GIF (MAX. 800x400px)</p>
                                        </div>
                                        <input required ref="fileupload" multiple @change="upFoto($event)" id="dropzone-file-foto" type="file" class="">
                                    </label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto KTP</span>
                                <div class="flex justify-center items-center w-full">
                                    <label for="dropzone-file-foto-ktp" class="flex flex-col justify-center items-center w-full h-64 bg-gray-50 rounded-lg border-2 border-gray-300 border-dashed cursor-pointer dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                        <div class="flex flex-col justify-center items-center pt-5 pb-6">
                                            <IconCloudUpload class="w-8 h-8 text-gray-400" />
                                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="font-semibold">Klik untuk <i>upload</i></span>
                                            atau '<i>drag and drop</i>'
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG atau GIF (MAX. 800x400px)</p>
                                        </div>
                                        <input required ref="fileupload" multiple @change="upFotoKtp($event)" id="dropzone-file-foto-ktp" type="file" class="">
                                    </label>
                                </div>
                            </div>
                            <div class="items-center space-y-4 sm:flex sm:space-y-0 sm:space-x-4">
                                <button type="submit" class="w-full sm:w-auto justify-center text-white inline-flex bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Simpan Data</button>
                                <!-- <button class="w-full sm:w-auto text-white justify-center inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"> -->
                                <!--     <IconCalendar class="w-4 h-4 mr-2 -ml-1" /> -->
                                <!--     Schedule -->
                                <!-- </button> -->
                                <button data-modal-toggle="createProductModal" type="button" class="w-full justify-center sm:w-auto text-gray-500 inline-flex items-center bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                                    <IconX class="w-4 h-4 mr-2 -ml-1" />
                                    Discard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- drawer component -->
            <form action="#" id="drawer-update-product" class="fixed top-0 left-0 z-40 w-full h-screen max-w-3xl p-4 overflow-y-auto transition-transform -translate-x-full bg-white dark:bg-gray-800" tabindex="-1" aria-labelledby="drawer-update-product-label" aria-hidden="true">
                <h5 id="drawer-label" class="inline-flex items-center mb-6 text-sm font-semibold text-gray-500 uppercase dark:text-gray-400">Edit Data</h5>
                <button @click="closeDrawer()" type="button"  aria-controls="drawer-update-product" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <IconX class="w-5 h-5" />
                    <span class="sr-only">Close menu</span>
                </button>
                <div class="grid gap-4 sm:grid-cols-3 sm:gap-6 ">
                    <div class="space-y-4 sm:col-span-2 sm:space-y-6">
                        <div>
                            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                            <input type="text" name="nama" id="nama" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.nama" placeholder="Masukkan nama pengurus" required="">
                        </div>
                        <!-- <div> -->
                        <!--     <label for="description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label> -->
                        <!--     <div class="w-full border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:border-gray-600"> -->
                        <!--         <div class="flex items-center justify-between px-3 py-2 border-b dark:border-gray-600"> -->
                        <!--             <div class="flex flex-wrap items-center divide-gray-200 sm:divide-x dark:divide-gray-600"> -->
                        <!--                 <div class="flex items-center space-x-1 sm:pr-4"> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconPaperclip class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Attach file</span> -->
                        <!--                     </button> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconMapPinFilled class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Embed map</span> -->
                        <!--                     </button> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconPhotoFilled class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Upload image</span> -->
                        <!--                     </button> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconCode class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Format code</span> -->
                        <!--                     </button> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconMoodSmile class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Add emoji</span> -->
                        <!--                     </button> -->
                        <!--                 </div> -->
                        <!--                 <div class="flex-wrap items-center hidden space-x-1 sm:flex sm:pl-4"> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconList class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Add list</span> -->
                        <!--                     </button> -->
                        <!--                     <button type="button" class="p-2 text-gray-500 rounded cursor-pointer hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                         <IconSettingsFilled class="w-5 h-5" /> -->
                        <!--                         <span class="sr-only">Settings</span> -->
                        <!--                     </button> -->
                        <!--                 </div> -->
                        <!--             </div> -->
                        <!--             <button type="button" data-tooltip-target="tooltip-fullscreen" class="p-2 text-gray-500 rounded cursor-pointer sm:ml-auto hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600"> -->
                        <!--                 <IconMaximize class="w-5 h-5" /> -->
                        <!--                 <span class="sr-only">Full screen</span> -->
                        <!--             </button> -->
                        <!--             <div id="tooltip-fullscreen" role="tooltip" class="absolute z-10 invisible inline-block px-3 py-2 text-sm font-medium text-white transition-opacity duration-300 bg-gray-900 rounded-lg shadow-sm opacity-0 tooltip dark:bg-gray-700" data-popper-reference-hidden="" data-popper-escaped="" data-popper-placement="bottom" style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 335px, 0px);"> -->
                        <!--                 Show full screen -->
                        <!--                 <div class="tooltip-arrow" data-popper-arrow=""></div> -->
                        <!--             </div> -->
                        <!--         </div> -->
                        <!--         <div class="px-4 py-3 bg-white rounded-b-lg dark:bg-gray-800"><textarea id="description" rows="8" class="block w-full px-0 text-sm text-gray-800 bg-white border-0 dark:bg-gray-800 focus:ring-0 dark:text-white dark:placeholder-gray-400" placeholder="Write product description here" required="">Standard glass, 3.8GHz 8-core 10th-generation Intel Core i7 processor, Turbo Boost up to 5.0GHz, 16GB 2666MHz DDR4 memory, Radeon Pro 5500 XT with 8GB of GDDR6 memory, 256GB SSD storage, Gigabit Ethernet, Magic Mouse 2, Magic Keyboard - US</textarea></div> -->
                        <!--     </div> -->
                        <!-- </div> -->
                        <div class="mb-4">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto</span>
                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div class="relative p-2 bg-gray-100 rounded-lg sm:w-36 sm:h-36 dark:bg-gray-700">
                                    <img :src="selectedPengurus.foto" alt="Foto KTP">
                                    <button type="button" @click="removeFoto" class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1">
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto</span>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file-foto" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <IconCloudUpload class="w-8 h-8 text-gray-400" />
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">Klik untuk <i>upload</i></span>
                                        atau '<i>drag and drop</i>' <b>foto anda</b>
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG atau GIF (MAX. 800x400px)</p>
                                    </div>
                                    <input id="dropzone-file-foto" type="file" class="hidden">
                                </label>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Foto KTP</span>
                            <div class="grid grid-cols-3 gap-4 mb-4">
                                <div class="relative p-2 bg-gray-100 rounded-lg sm:w-36 sm:h-36 dark:bg-gray-700">
                                    <img :src="selectedPengurus.foto_ktp" alt="Foto KTP">
                                    <button type="button" @click="removeFotoKtp" class="absolute text-red-600 dark:text-red-500 hover:text-red-500 dark:hover:text-red-400 bottom-1 left-1">
                                        <IconTrash class="w-5 h-5" />
                                        <span class="sr-only">Hapus foto KTP</span>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file-foto-ktp" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <IconCloudUpload class="w-8 h-8 text-gray-400" />
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">Klik untuk <i>upload</i></span>
                                        atau <i>'drag and drop'</i> <b>foto KTP anda</b></p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG atau GIF (MAX. 800x400px)</p>
                                    </div>
                                    <input id="dropzone-file-foto-ktp" type="file" class="hidden">
                                </label>
                            </div>
                        </div>
                        <div class="relative">
                            <span class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</span>
                            <textarea v-model="selectedPengurus.alamat" placeholder="Masukkan alamat" name="alamat" id="alamat" cols="30" rows="10" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 datepicker-input"></textarea>
                        </div>
                    </div>
                    <div class="space-y-4 sm:space-y-6">
                        <div>
                            <label for="jabatan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jabatan</label>
                            <input type="text" id="jabatan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.jabatan" placeholder="Jabatan" required="">
                        </div>
                        <div><label for="jenis-kelamin" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis Kelamin</label>
                            <select v-model="selectedPengurus.jenis_kelamin" id="jenis-kelamin" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih jenis kelamin</option>
                                <option :value="'L'">Laki-laki</option>
                                <option :value="'P'">Perempuan</option>
                            </select>

                        </div>
                        <div>
                            <label for="nik" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">NIK</label>
                            <input type="number" name="nik" id="nik" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.nik" placeholder="Masukkan NIK" required="">
                        </div>
                        <div>
                            <label for="nomor-hp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nomor HP</label>
                            <input type="number" name="nomor_hp" id="nomor-hp" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.nomor_hp" placeholder="Masukkan nomor HP" required="">
                        </div>
                        <div>
                            <label for="pendidikan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pendidikan</label>
                            <select v-model="selectedPengurus.pendidikan" id="pendidikan" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                <option value="" disabled>Pilih pendidikan terakhir</option>
                                <option v-for="pendidikanOption in ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3', 'Lainnya']" :key="pendidikanOption" :value="pendidikanOption">
                                {{ pendidikanOption }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label for="tempat-lahir" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat-lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.tempat_lahir" placeholder="Masukkan tempat lahir" required="">
                        </div>
                        <div>
                            <label for="width" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal-lahir" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" :value="selectedPengurus.tanggal_lahir" placeholder="Pilih tanggal lahir" required="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 sm:w-1/2">
                    <button type="submit" class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Update product</button>
                    <button type="button" class="text-red-600 inline-flex justify-center items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </form>
            <!-- Preview Drawer -->
            <div id="drawer-read-product-advanced" class="overflow-y-auto fixed top-0 left-0 z-40 p-4 w-full max-w-lg h-screen bg-white transition-transform -translate-x-full dark:bg-gray-800" tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">
                <div>
                    <h4 id="read-drawer-label" class="mb-1.5 leading-none text-xl font-semibold text-gray-900 dark:text-white">{{selectedPengurus.nama}}</h4>
                    <h5 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">{{selectedPengurus.jabatan}}</h5>
                </div>
                <button @click="closeDrawer()" type="button" aria-controls="drawer-read-product-advanced" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                    <IconX class="w-5 h-5" />
                    <span class="sr-only">Close menu</span>
                </button>
                <div class="grid grid-cols-3 gap-4 mb-4 sm:mb-5">
                    <div class="p-2 w-auto flex align-middle justify-center items-center bg-gray-100 rounded-lg ">
                        <img :src="selectedPengurus.foto" alt="Foto">
                    </div>
                    <div class="col col-span-2 p-2 w-auto bg-gray-100 rounded-lg flex items-center justify-center">

                        <img :src="selectedPengurus.foto_ktp" alt="Foto KTP">
                    </div>
                </div>
                <!-- <dl class="sm:mb-5"><dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Alamat</dt><dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">{{selectedPengurus.alamat}}</dd></dl> -->
                <dl class="grid grid-cols-2 gap-4 mb-4">
                    <div class="col-span-2 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600">
                        <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Alamat</dt>
                        <dd class="flex items-center text-gray-500 dark:text-gray-400">
                            <IconMapPinFilled class="w-4 h-4 mr-2" />
                            <span>{{selectedPengurus.alamat}}</span>
                        </dd>
                    </div>
                    <div class="col-span-2 p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 sm:col-span-1 dark:border-gray-600">
                        <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">NIK</dt>
                        <dd class="flex items-center space-x-2 font-light text-gray-500 dark:text-gray-400">
                            <span>{{selectedPengurus.nik}}</span>
                        </dd>
                    </div>
                    <div class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                        <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Jenis Kelamin</dt>
                        <dd class="text-gray-500 dark:text-gray-400">
                            <span v-if="selectedPengurus.jenis_kelamin === 'L'" class="bg-primary-100 text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                <IconGenderMale class="w-3 h-3 mr-1.5" />
                                Laki-laki
                            </span>
                            <span v-else class="bg-red-100 text-red-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                <IconGenderFemale class="w-3 h-3 mr-1.5" />
                                Perempuan
                            </span>
                        </dd>
                    </div>
                    <div class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"><dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Nomor HP</dt><dd class="text-gray-500 dark:text-gray-400">{{selectedPengurus.nomor_hp}}</dd></div>
                    <div class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"><dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Pendidikan</dt><dd class="text-gray-500 dark:text-gray-400">{{selectedPengurus.pendidikan}}</dd></div>
                    <div class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"><dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Tanggal Lahir</dt><dd class="text-gray-500 dark:text-gray-400">{{selectedPengurus.tanggal_lahir}}</dd></div>
                    <div class="p-3 bg-gray-100 rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600"><dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Tempat Lahir</dt><dd class="text-gray-500 dark:text-gray-400">{{selectedPengurus.tempat_lahir}}</dd></div>
                </dl>
                <div class="flex bottom-0 left-0 justify-center pb-4 space-x-4 w-full">
                    <button type="button" class="text-white w-full inline-flex items-center justify-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                        <IconEdit class="w-4 h-4 mr-2 -ml-1" />
                        Edit
                    </button>
                    <button type="button" class="inline-flex w-full items-center text-white justify-center bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                        <IconTrash class="w-4 h-4 mr-2 -ml-1" />
                        Delete
                    </button>
                </div>
            </div>
            <!-- Delete Modal -->
            <div id="delete-modal" tabindex="-1" class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative w-full h-auto max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <button type="button" class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white" data-modal-toggle="delete-modal">
                            <IconX class="w-5 h-5" />
                            <span class="sr-only">Close modal</span>
                        </button>
                        <div class="p-6 text-center">
                            <IconInfoCircle class="w-16 h-16 mx-auto text-gray-400" />
                            <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Apakah anda yakin menghapus data {{selectedPengurus.nama}}?</h3>
                            <button @click="hapusData(selectedPengurus.id)" data-modal-toggle="delete-modal" type="button" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">Ya, saya  yakin</button>
                            <button data-modal-toggle="delete-modal" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Tidak, batalkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </Layout>
</template>

<script setup>
    import { Drawer, initFlowbite, Modal } from 'flowbite'
    import { ref, reactive, watch, computed, onMounted } from 'vue'
    import Layout from '../Layouts/App.vue'
    import { Head, router } from '@inertiajs/vue3'
    import {
        IconInfoCircle,
        IconSettingsFilled,
        IconSearch,
        IconPlus,
        IconFilterFilled,
        IconChevronDown,
        IconStarFilled,
        IconShoppingCartFilled,
        IconEdit,
        IconEyeFilled,
        IconTrash,
        IconChevronLeft,
        IconChevronRight,
        IconX,
        IconCloudUpload,
        IconCalendar,
        IconPaperclip,
        IconMapPinFilled,
        IconPhotoFilled,
        IconCode,
        IconMoodSmile,
        IconList,
        IconMaximize,
        IconGenderMale
    } from '@tabler/icons-vue';

    import {IconGenderFemale} from '@tabler/icons-vue';



//     export default {
//         name: "Admin",
//         components: {
//     Layout,
//     Head,
//     IconInfoCircle,
//     IconSettingsFilled,
//     IconSearch,
//     IconPlus,
//     IconFilterFilled,
//     IconChevronDown,
//     IconStarFilled,
//     IconShoppingCartFilled,
//     IconEdit,
//     IconEyeFilled,
//     IconTrash,
//     IconChevronLeft,
//     IconChevronRight,
//     IconX,
//     IconCloudUpload,
//     IconCalendar,
//     IconPaperclip,
//     IconMapPinFilled,
//     IconPhotoFilled,
//     IconCode,
//     IconMoodSmile,
//     IconList,
//     IconMaximize,
//     IconGenderMale,
//     IconGenderFemale
// },
//         data() {
//             return {
//                 selectedPengurus: {},
//                 drawer: null,
//                 nama: '',
//                 alamat: '',
//                 foto: '',
//                 foto_ktp: '',
//                 jabatan: '',
//                 jenis_kelamin: '',
//                 nik: '',
//                 nomor_hp: '',
//                 pendidikan: '',
//                 tanggal_lahir: '',
//                 tempat_lahir: '',
//             };
//         },
//         props: {
//             data: Object,
//         },
//         mounted() {
//             initFlowbite()
//         },
//         created() {
//         },
//         computed: {
//             title() {
//                 return 'Pengurus KONI'
//             }
//         },
//         methods: {
//             createDrawer(targetEl){
//                 this.drawer = new Drawer(targetEl,{
//                     backdrop: true,
//                     keyboard: true,
//                     scroll: true,
//                     backdropClass: 'bg-gray-900 bg-opacity-50',
//                     backdropTransition: 'opacity',
//                     transition: 'transform',
//                     open: true,
//                     closeOnBackdropClick: true,
//                     closeOnKeyboard: true,
//                     closeOnOutsideClick: true,
//                     closeOnEsc: true,
//                     onShow: () => {
//                         console.log('Drawer opened')
//                     },
//                     onHide: () => {
//                         console.log('Drawer closed')
//                     },
//                 })
//                 return this.drawer
//             },
//             updateDrawer(field){
//                 this.selectedPengurus = field
//                 const targetEl = document.querySelector('#drawer-update-product')
//                 const drawer = this.createDrawer(targetEl)
//                 drawer.show()
//             },
//             closeDrawer(){
//                 this.selectedPengurus = {}
//                 this.drawer.hide()
//             },
//             previewDrawer(field){
//                 this.selectedPengurus = field
//                 console.log(this.selectedPengurus)
//                 const targetEl = document.querySelector('#drawer-read-product-advanced')
//                 const drawer = this.createDrawer(targetEl)
//                 drawer.show()
//             },
//             upFoto(event){
//                 console.log(event)
//                 this.foto = event.target.files[0]
//                 console.log(this.foto)
//             },
//             upFotoKtp(event){
//                 this.foto_ktp = event.target.files[0]
//             },
//             addData(){
//                 const formData = new FormData()
//                 formData.append('nama', this.nama)
//                 formData.append('alamat', this.alamat)
//                 formData.append('foto', this.foto)
//                 formData.append('foto_ktp', this.foto_ktp)
//                 formData.append('jabatan', this.jabatan)
//                 formData.append('jenis_kelamin', this.jenis_kelamin)
//                 formData.append('nik', this.nik)
//                 formData.append('nomor_hp', this.nomor_hp)
//                 formData.append('pendidikan', this.pendidikan)
//                 formData.append('tanggal_lahir', this.tanggal_lahir)
//                 formData.append('tempat_lahir', this.tempat_lahir)
//
//                 console.log(formData)
//                 // this.$inertia.post('/admin/pengurus', formData)
//             }
//         },
//     };

defineProps(['data'])

const selectedPengurus = ref({})
const drawer = ref(null)
const modal = ref(null)

const form = reactive({
    nama: '',
    alamat: '',
    foto: '',
    foto_ktp: '',
    jabatan: '',
    jenis_kelamin: '',
    nik: '',
    nomor_hp: '',
    pendidikan: '',
    tanggal_lahir: '',
    tempat_lahir: '',
})

function submit(){
    router.post('/admin/', form,
        {
            onSuccess: () => {
                console.log('success')
                modal.value.hide()
            },
            onError: () => {
                console.log('error')
            }
        }
    )
}

const updateDrawer = (field) => {
    selectedPengurus.value = field
    const targetEl = document.querySelector('#drawer-update-product')
    const drawer = createDrawer(targetEl)
    drawer.show()
}

const createDrawer = (targetEl) => {
    drawer.value = new Drawer(targetEl, {
        backdrop: true,
        keyboard: true,
        scroll: true,
        backdropClass: 'bg-gray-900 bg-opacity-50',
        backdropTransition: 'opacity',
        transition: 'transform',
        open: true,
        closeOnBackdropClick: true,
        closeOnKeyboard: true,
        closeOnOutsideClick: true,
        closeOnEsc: true,
        onShow: () => {
            console.log('Drawer opened')
        },
        onHide: () => {
            console.log('Drawer closed')
        },
    })
    return drawer.value
}

const createModal = (targetEl) => {
    modal.value = new Modal(targetEl, {
        backdrop: true,
        keyboard: true,
        scroll: true,
        backdropClass: 'bg-gray-900 bg-opacity-50',
        backdropTransition: 'opacity',
        transition: 'transform',
        closable: true,
        open: true,
        closeOnBackdropClick: true,
        closeOnKeyboard: true,
        closeOnOutsideClick: true,
        closeOnEsc: true,
        onShow: () => {
            console.log('Modal opened')
        },
        onHide: () => {
            console.log('Modal closed')
        },
    })
    return modal.value
}

const openModal = () => {
    const targetEl = document.querySelector('#createProductModal')
    const modal = createModal(targetEl)
    modal.show()
}

const closeModal = () => {
    modal.value.hide()
}

const closeDrawer = () => {
    selectedPengurus.value = {}
    drawer.value.hide()
}

const previewDrawer = (field) => {
    selectedPengurus.value = field
    console.log(selectedPengurus.value)
    const targetEl = document.querySelector('#drawer-read-product-advanced')
    const drawer = createDrawer(targetEl)
    drawer.show()
}

const upFoto = (event) => {
    form.foto = event.target.files[0]
}

const upFotoKtp = (event) => {
    form.foto_ktp = event.target.files[0]
}

const title = computed(() => {
    return 'Pengurus KONI'
})

const modalHapus = (field) =>{
    selectedPengurus.value = field
}

const hapusData = (id) => {
    console.log(id)
    router.delete(`/admin/${id}`, {
        onSuccess: () => {
            console.log('success')
            // modal.value.hide()
        },
        onError: () => {
            console.log('error')
        }
    })
}

onMounted(() => {
    initFlowbite()
})

</script>
