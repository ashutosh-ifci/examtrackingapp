<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

let qrCodeScanner = null;
let geolocationWatchId = null;
const scannedCode = ref('');
const currentLocation = ref(null);
const startBtnDisabled = ref(false);
const stopBtnDisabled = ref(true);
const resultVisible = ref(false);
const apiResultVisible = ref(false);
const scannedText = ref('');
const apiResultContent = ref('');
const scannerVisible = ref(false);


const startLocationTracking = () => {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by this browser');
        return false;
    }

    const options = {
        enableHighAccuracy: true,
        timeout: 15000,
        maximumAge: 0
    };

    geolocationWatchId = navigator.geolocation.watchPosition(
        (position) => {
            const { latitude, longitude, accuracy } = position.coords;
            currentLocation.value = { latitude, longitude, accuracy };
            console.log(`Location: ${latitude}, ${longitude} , Accuracy: ${accuracy}`);
        }, (error) => {
            let message = 'Location access required: ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message += 'Permission denied. Please enable location in browser settings';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message += 'Position unavailable. Please check GPS.';
                    break;
                case error.TIMEOUT:
                    message += 'Request timeout. Please try again';
                    break;
            }
            alert(message);
        }, options
    );
    return true;
};

const stopLocationTracking = () => {
    if(geolocationWatchId) {
        navigator.geolocation.clearWatch(geolocationWatchId);
        geolocationWatchId = null;
    }
};

const startCamera = () => {
    scannerVisible.value = true;

    setTimeout(() => {
       qrCodeScanner = new Html5QrcodeScanner("reader", {
        fps: 10,
        qrbox: { width: 250, height: 250 },
        rememberLastUsedCamera: true
       }); 

       qrCodeScanner.render(onScanSuccess, onScanFailure);

    }, 500);
};

const stopCamera = () => {
    const readerDiv = document.getElementById('reader');
    if(readerDiv) {
        const videos = readerDiv.querySelectorAll('video');
        videos.forEach(video => {
            if(video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
                video.srcObject = null;
            }
        });

        readerDiv.innerHTML = '';
    }

    if(qrCodeScanner) {
        try {
            qrCodeScanner.clear();
            qrCodeScanner = null;
        } catch(err) {
            console.log('Error clearing scanner', err);
            qrCodeScanner = null;
        }
    }
    scannerVisible.value = false;
};

// main scanner function

const startScanner = () => {
    resultVisible.value = false;
    scannedCode.value = '';

    if(startLocationTracking()) {
        startCamera();
        startBtnDisabled.value = true;
        stopBtnDisabled.value = false;
    }
};


const stopScanner = () => {
    stopLocationTracking();
    stopCamera();
    startBtnDisabled.value = false;
    stopBtnDisabled.value = true;
};



const onScanSuccess = (decodedText, decodedResult) => {
    scannedCode.value = decodedText;
    scannedText.value = decodedText;
    stopCamera();

    setTimeout(() => {
        resultVisible.value = true;
    }, 100);

};

const onScanFailure = (error) => {
    // console.error(error);
};

const submitScan = () => {
    if (!scannedCode.value || !currentLocation.value) {
        alert("Location not available. Please try scanning again.");
        return;
    }

    const scanData = {
        trackingNumber: scannedCode.value,
        latitude: currentLocation.value.latitude,
        longitude: currentLocation.value.longitude,
        locationCoords: `${currentLocation.value.latitude}, ${currentLocation.value.longitude}`,
        scannedAt: new Date().toISOString(),
        rawCode: scannedCode.value
    };

    router.post('/QRScan/processQrCode', scanData, {
        onSuccess: () => {
            scannedCode.value = '';
            resultVisible.value = false;
        },
        onError: (errors) => {
            console.log('Scan failed:', errors);
        }
    });

};

onMounted(() => {
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
    document.head.appendChild(script);

    window.addEventListener('beforeunload', stopScanner);
});

onUnmounted(() => {
    console.log('Component unmounting - cleaning up scanner');
    stopCamera();

    window.addEventListener('beforeunload', stopScanner);
});

router.on('start', () => {
    stopScanner();
});

</script>

<style scoped>
#reader {
    width: 100%;
    max-width: 500px;
    margin: 20px auto;
}

.result {
    margin: 20px 0;
    padding: 10px;
    background: #f0f0f0;
    border-radius: 5px;
}

.success {
    background: #d4edda;
    color: #155724;
}

.error {
    background: #f8d7da;
    color: #721c24;
}

button {
    padding: 10px 20px;
    margin: 10px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:disabled {
    background: #ccc;
}
</style>

<template>

    <Head title="Scan Package QR" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Scan Package QR
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div v-if="$page.props.flash?.success"
                            class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ $page.props.flash.success }}
                        </div>
                        <div v-if="$page.props.errors?.error"
                            class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            {{ $page.props.errors.error }}
                        </div>

                        <div>
                            <button id="start-btn" @click="startScanner" :disabled="startBtnDisabled">Start
                                Scanner</button>
                            <button id="stop-btn" @click="stopScanner" :disabled="stopBtnDisabled">Stop Scanner</button>
                        </div>


                        <div v-show="scannerVisible" id="reader"></div>
                        <div v-if="resultVisible" class="result-success">
                            <h3>Scanned Code:</h3>
                            <p>{{ scannedText }}</p>
                            <button @click="submitScan">Submit to API</button>
                        </div>



                        <div v-if="apiResultVisible" class="result success" v-html="apiResultContent"></div>



                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>