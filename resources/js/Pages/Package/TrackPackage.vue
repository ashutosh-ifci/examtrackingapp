<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

defineProps({
    searchQuery: String,
    results: Array
});

const form = ref({
    'tracking_number': ''
});

const errors = ref({});

const submitForm = () => {
    if(!form.value.tracking_number) {
        alert('Please enter Tracking Number');
        return;
    }

    const formData = {
        tracking_number: form.value.tracking_number
    };

    router.post(`/package/managePackage/trackPackage`, formData, {
        onSuccess: () => {
            // form.value.tracking_number = '';
            formData.value = {};
            console.log('success');
            console.log(results);
        }
    });
}


</script>

<template>

    <Head title="Track Package by Tracking number"></Head>
    <AuthenticatedLayout>


        <template #head>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Track Package by Tracking number
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        Track status of Package by entering Tracking Number

                        <div class="mb-6 p-4 border rounded-lg bg-gray-50 mt-2">
                            <form @submit.prevent="submitForm">

                                <!-- Validation/error messages -->
                                <div v-if="Object.keys(errors).length > 0"
                                    class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                                    <ul>
                                        <li v-for="(error, field) in errors" :key="field">
                                            <strong>{{ field }}:</strong> {{ Array.isArray(error) ? error[0] : error }}
                                        </li>
                                    </ul>
                                </div>

                                <div class="flex items-end gap-4">
                                    <div class="flex-1">
                                        <InputLabel for="tracking_number" value="Tracking Number" />
                                        <TextInput id="tracking_number" v-model="form.tracking_number" type="text"
                                            class="mt-1 block w-full" required />
                                    </div>
                                    <div>

                                        <PrimaryButton type="submit" class="mr-2">
                                            Track package
                                        </PrimaryButton>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div v-if="results && results.length > 0" class="mb-6 p-4 border rounded-lg bg-gray-50 mt-2">
                            <h3 class="text-lg font-semibold mb-4">Package journey for {{ searchQuery }}</h3>

                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 border-b text-left">Step</th>
                                            <th class="px-4 py-2 border-b text-left">Location</th>
                                            <th class="px-4 py-2 border-b text-left">Address</th>
                                            <th class="px-4 py-2 border-b text-left">Status</th>
                                            <th class="px-4 py-2 border-b text-left">Last updated at</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(result, index) in results" :key="index"
                                            :class="result.is_completed ? 'bg-green-50' : 'bg-gray-50' "    
                                        >

                                            <td class="px-4 py-2 border-b">{{ result.sequence_order === 0 ? 'Start' : result.sequence_order === 999 ? 'End' : `Stop ${result.sequence_order}` }}</td>
                                            <td class="px-4 py-2 border-b font-medium">{{ result.location_name }}</td>
                                            <td class="px-4 py-2 border-b">{{ result.location_address }}</td>
                                            <td class="px-4 py-2 border-b">
                                                <span :class="result.is_completed ? 'text-green-600 font-semibold' : 'text-gray-500' ">
                                                    {{ result.is_completed ? 'Completed' : 'Pending' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 border-b">
                                                {{ result.last_tracked_at }}
                                            </td>
                                            
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>



</template>