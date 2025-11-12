<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputError from '@/Components/InputError.vue';


defineProps({
    packages: Array,
    routes: Array,
    TrackPackageRoute: String
});

const showForm = ref(false);

const errors = ref({});
const message = ref('');

const form = ref({
    tracking_number: '',
    route_id: ''
});

const showQrModal = ref(false);
const selectedPackage = ref(null);
const qrCodeUrl = ref('');


const submitForm = () => {
    router.post(`/package/managePackage/store`, form.value, {
        onSuccess: () => {
            form.value = { tracking_number: '', route_id: '' };
            showForm.value = !showForm;
            message.value = 'Package/ Shipment created successfully';
        },
        onError: (err) => {
            errors.value = err;
            console.log('Error: ', err);
        },
        onFinish: () => {
            console.log('Form submission completed');
        }

    })
};

const showQrCode = (pkg) => {
    selectedPackage.value = pkg;
    qrCodeUrl.value = `generateQrCode/${pkg.id}`;
    showQrModal.value = true;
};

const downloadQrCode = (pkg) => {
    window.open(`generateQrCode/${pkg.id}/download`, '_blank');
};

</script>

<template>

    <Head title="Manage Package" />
    <AuthenticatedLayout>

        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Manage Package
            </h2>
        </template>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div class="flex gap-4 mb-4">
                            <button @click="showForm = !showForm"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create shipment/ package
                            </button>

                            <!-- :href for dynamic value and href for static values. By Ashutosh -->
                            <Link href="/package/managePackage/trackPackage"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-block">
                            Track package by Tracking number
                            </Link>
                        </div>

                        <div v-if="message"
                            class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ message }}
                        </div>

                        <div v-if="showForm" class="mb-6 p-4 border rounded-lg bg-gray-50">
                            <form @submit.prevent="submitForm">

                                <div v-if="Object.keys(errors).length > 0"
                                    class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                                    <ul>
                                        <li v-for="(error, field) in errors" :key="field">
                                            <strong>{{ field }}:</strong> {{ Array.isArray(error) ? error[0] : error }}
                                        </li>
                                    </ul>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <InputLabel for="tracking_number" value="Tracking Number" />
                                        <TextInput id="tracking_number" v-model="form.tracking_number" type="text"
                                            class="mt-1 block w-full" required />
                                        <InputError :message="errors.tracking_number" class="mt-2" />
                                    </div>
                                    <div>
                                        <InputLabel for="route_id" value="Select the route to choose from" />
                                        <select v-model="form.route_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300">
                                            <option value="">Select route</option>
                                            <option v-for="route in routes" :key="route.id" :value="route.id">
                                                {{ route.name }}
                                            </option>
                                        </select>
                                        <InputError :message="errors.route_id" class="mt-2" />
                                    </div>
                                    <div class="mt-4">

                                        <PrimaryButton type="submit" class="mr-2">
                                            Save Package/ Shipment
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
                                        Tracking Number</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Package created at</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Action</th>

                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(pkg, index) in packages" :key="pkg.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ pkg.tracking_number
                                    }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ pkg.status.name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ pkg.created_at }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <button @click="showQrCode(pkg)" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Show QR
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code modal -->
        <div v-if="showQrModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3 text-center">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        QR Code for {{ selectedPackage?.tracking_number }}
                    </h3>
                    <div class="flex justify-center mb-4">
                        <img :src="qrCodeUrl" alt="QR code" class="max-w-full h-auto" >
                    </div>
                    <div class="flex gap-2 justify-center">
                                <button @click="downloadQrCode(selectedPackage)"
                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                >
                                Download
                            </button>
                        </div>
                    <button @click="showQrModal = false" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Close
                    </button>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>

</template>