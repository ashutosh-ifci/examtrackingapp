<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';


const props = defineProps({
    route: Object,
    availableLocations: Array
});

const showAddForm = ref(false);

const newWaypoint = ref({
    location_id: '',
    sequence_order: '',
    estimated_arrival_time: ''
});

const addWaypoint = () => {
    router.post(`/package/manageRoute/waypoints/store/${props.route.id}`, newWaypoint.value, {
        onSuccess: () => {
            newWaypoint.value = { location_id: '', sequence_order: '', estimated_arrival_time: '' };
            showAddForm.value = false;
        }
    });
};

const removeWaypoint = (waypointId) => {
    if(confirm('Are you sure you want to remove this waypoint>')) {
        router.delete(`/package/manageRoute/waypoints/${waypointId}`);
    }
};


</script>


<template>
    <!-- <Head title=""></Head> -->

    <Head :title="`Waypoints - ${route.name}`"></Head>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Route Waypoints: {{ route.name }}
                </h2>
                <SecondaryButton @click="router.get('/package/manageRoute/index')">
                    ← Back to Routes
                </SecondaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg-px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">

                    <div class="p-6 bg-blue-50 border-l-4 border-blue-400">
                        <h3 class="text-lg font-medium text-blue-900">Route Information</h3>
                        <p class="text-blue-700">
                            <strong>From:</strong> {{ route.source_location.name }}
                            <strong class="ml-4">To:</strong> {{ route.destination_location.name }}
                        </p>
                    </div>

                    <div class="mb-6">
                        <PrimaryButton @click="showAddForm = !showAddForm">
                            + Add Waypoint
                        </PrimaryButton>
                    </div>


                    <div v-if="showAddForm" class="bg-white shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 border-l-4 border-green-400 bg-green-50">
                            <form @submit.prevent="addWaypoint" class="grid grid-cols-3 gap-4">
                                <div>
                                    <InputLabel value="Location" />
                                    <select v-model="newWaypoint.location_id" required
                                        class="mt-1 block w-full rounded-md border-gray-300">
                                        <option value="">Select Location</option>
                                        <option v-for="location in availableLocations" :key="location.id"
                                            :value="location.id">
                                            {{ location.name }}
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <InputLabel value="Sequence Order" />
                                    <TextInput v-model="newWaypoint.sequence_order" type="number" required
                                        class="mt-1 block w-full" />
                                </div>
                                <div>
                                    <InputLabel value="Arrival Time (minutes)" />
                                    <TextInput v-model="newWaypoint.estimated_arrival_time" type="number" required
                                        class="mt-1 block w-full" />
                                </div>
                                <div class="col-span-3 flex gap-2">
                                    <PrimaryButton type="submit">Add Waypoint</PrimaryButton>
                                    <SecondaryButton @click="showAddForm = false">Cancel</SecondaryButton>
                                </div>
                            </form>
                        </div>
                    </div>


                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Route Timeline</h3>

                            <div class="space-y-4">
                                <!-- Source -->
                                <div class="flex items-center p-4 bg-green-100 rounded-lg border-l-4 border-green-500">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center font-bold">
                                        S
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h4 class="font-medium text-green-900">{{ route.source_location.name }}</h4>
                                        <p class="text-sm text-green-700">Starting Point</p>
                                    </div>
                                    <div class="text-sm text-green-600 font-medium">0 min</div>
                                </div>

                                <!-- Waypoints -->
                                <div v-for="waypoint in route.waypoints" :key="waypoint.id"
                                    class="flex items-center p-4 bg-blue-50 rounded-lg border-l-4 border-blue-400 mt-3">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold">
                                        {{ waypoint.sequence_order }}
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h4 class="font-medium text-blue-900">{{ waypoint.location.name }}</h4>
                                        <p class="text-sm text-blue-700">{{ waypoint.location.address }}</p>
                                    </div>
                                    <div class="text-sm text-blue-600 font-medium mr-4">
                                        {{ waypoint.estimated_arrival_time }} min
                                    </div>
                                    <button @click="removeWaypoint(waypoint.id)"
                                        class="text-red-600 hover:text-red-800 font-medium text-sm ml-3">
                                        Remove
                                    </button>
                                </div>

                                <!-- Destination -->
                                <div class="flex items-center p-4 bg-red-100 rounded-lg border-l-4 border-red-500 mt-3">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center font-bold">
                                        D
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <h4 class="font-medium text-red-900">{{ route.destination_location.name }}</h4>
                                        <p class="text-sm text-red-700">Final Destination</p>
                                    </div>
                                    <div class="text-sm text-red-600 font-medium">End Point</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>