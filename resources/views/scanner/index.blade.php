@extends('layouts.app')

@section('title','QR Scanner')

@section('content')

<div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
    <h2 class="text-xl font-semibold mb-4">QR Scanner</h2>
    <p class="mb-6 text-gray-600">Scan a guest QR code to mark them as attended.</p>

    <div class="mb-4">
        <video id="preview" class="w-full rounded border"></video>
    </div>

    <div id="scan-result" class="mt-4 text-lg font-medium text-green-600"></div>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.7/html5-qrcode.min.js"></script>
<script>
    const resultDiv = document.getElementById('scan-result');

    function onScanSuccess(decodedText, decodedResult) {
        // Send AJAX POST to mark guest as attended
        fetch(`/admin/guests/${decodedText}/attended`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                resultDiv.textContent = "Guest marked as attended ✅";
            } else {
                resultDiv.textContent = "Error: " + data.message;
            }
        });
    }

    function onScanFailure(error) {
        // optional logging
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "preview", { fps: 10, qrbox: 250 }, false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
@endsection
