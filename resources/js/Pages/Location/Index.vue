<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    locations: Array
});

const showForm = ref(false);
const form = ref({
    name: '',
    address: '',
    latitude: '',
    longitude: ''
});

const errors = ref({});
const message = ref('');

const fetchCoordinates = async () => {
    console.log("Inside here");
    console.log(form.value.address);
    if (!form.value.address) return;

    try {
        const response = await fetch(`https://api.opencagedata.com/geocode/v1/json?q=${encodeURIComponent(form.value.address)}&key=2aec74f01881406fbd8934f567e565a1`);
        const data = await response.json();
        console.log("Response from geocoding api is");
        console.log(response);
        console.log(data);
        if (data.results.length > 0) {
            form.value.latitude = data.results[0].geometry.lat;
            form.value.longitude = data.results[0].geometry.lng;
        }

    } catch (err) {
        console.log("Geocoding failed: ", err);
    }
};

const submitForm = () => {
    router.post('/package/manageLocation/store', form.value, {
        onSuccess: () => {
            form.value = { name: '', address: '', latitude: '', longitude: '' };
            showForm.value = false;
            message.value = 'Location saved successfully';
        },
        onError: (serverErrors) => {
            errors.value = serverErrors;
            console.log('Validation Errors: ', serverErrors);
        },
        onFinish: () => {
            console.log('Form submission completed');
        }
    });
};

</script>

<template>

    <Head title="Manage Location" />
    <AuthenticatedLayout>

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Manage Location
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div class="mb-4">
                            <button @click="showForm = !showForm"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add New Location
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
                        </div>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Location Name</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Address</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Latitude / Longitude</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Location created at</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="location in locations" :key="location.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ location.id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ location.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ location.address }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{
                                        `${location.latitude} /
                                        ${location.longitude}` }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ location.clean_time
                                    }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

</template>