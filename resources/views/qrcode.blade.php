<!DOCTYPE html>
<html>
<head>
    <title>QR Code</title>
</head>
<body>
    <div>
        <input type="file" id="imageInput" accept="image/*">
        <button onclick="generateQr()">Generate QR</button>
        <div id="result"></div>
    </div>

    <div>
        <input type="file" id="scanInput" accept="image/*" onchange="scanQr(this)">
        <div id="decoded"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
    <script>
        // Get CSRF token
        async function getCSRFToken() {
            const response = await fetch('/');
            const text = await response.text();
            const match = text.match(/name="csrf-token" content="([^"]+)"/);
            return match ? match[1] : '';
        }

        async function generateQr() {
            const formData = new FormData();
            formData.append('image', document.getElementById('imageInput').files[0]);
            
            const token = await getCSRFToken();
            
            const response = await fetch('/generate-qr', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': token
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('result').innerHTML = `<img src="${data.qr_code}">`;
            } else {
                document.getElementById('result').innerHTML = `Error: ${data.error}`;
            }
        }

        function scanQr(input) {
            const file = input.files[0];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);
                    
                    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                    const code = jsQR(imageData.data, imageData.width, imageData.height);
                    
                    if (code && code.data.startsWith('data:image/')) {
                        document.getElementById('decoded').innerHTML = `<img src="${code.data}" style="max-width:300px;">`;
                    }
                };
                img.src = e.target.result;
            };
            
            reader.readAsDataURL(file);
        }
    </script>
</body>
</html>
