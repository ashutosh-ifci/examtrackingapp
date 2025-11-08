<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';


defineProps({
    routes: Array
});

const viewWaypoints = (routeId) => {
    router.get(`/package/manageRoute/waypoints/${routeId}`);
}

</script>


<template>

    <Head title="Manage Route"></Head>
    <AuthenticatedLayout>

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Manage Route
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <!-- <div class="mb-4">
                            <button @click="showForm = !showForm"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add New Route
                            </button>
                        </div>

                        <div v-if="showForm" class="mb-6 p-4 border rounded-lg bg-gray-50">
                            <form @submit.prevent="submitForm">

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <InputLabel for="name" value="Location Name" />
                                        <TextInput id="name" v-model="form.name" type="text" class="mt-1 block w-full"
                                            required />
                                        <InputError :message="errors.name" class="mt-2" />
                                    </div>
                                    <div>
                                        <InputLabel for="address" value="Address" />
                                        <TextInput id="address" class="mt-1 block w-full" v-model="form.address"
                                            type="text" required @blur="fetchCoordinates" />
                                        <InputError :message="errors.address" class="mt-2" />
                                    </div>
                                    <div>
                                        <InputLabel value="Latitude" />
                                        <input v-model="form.latitude" type="number" step="any" readonly
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100">
                                        <InputError :message="errors.latitude" class="mt-2" />

                                    </div>
                                    <div>
                                        <InputLabel value="Longitude" />
                                        <input v-model="form.longitude" type="number" step="any" readonly
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100">
                                        <InputError :message="errors.longitude" class="mt-2" />
                                    </div>
                                    <div class="mt-4">

                                        <PrimaryButton type="submit" class="mr-2">
                                            Save Location
                                        </PrimaryButton>
                                        <button type="button" @click="showForm = false"
                                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div> -->

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Route Name</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Source - Destination</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Route created at</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="route in routes" :key="route.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ route.id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ route.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ `${route.source_location.name ?? null} - ${route.destination_location.name ?? null}` }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ route.clean_time}}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <SecondaryButton type="button" @click="viewWaypoints(route.id)">
                                            Full Route
                                        </SecondaryButton>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>