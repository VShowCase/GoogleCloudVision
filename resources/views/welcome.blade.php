<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Image OCR</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .preview-img {
            max-width: 100%;
            max-height: 250px;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 6px;
            display: none;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <!-- Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📷 Image OCR – Text Extraction</h5>
                    </div>

                    <div class="card-body">
                        <!-- Upload Form -->
                        <form action="{{ url('/ocr') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Select Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*" onchange="previewImage(this)" required>
                            </div>

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <!-- Image Preview -->
                            <div class="mb-3 text-center">
                                <img id="imagePreview" class="preview-img" alt="Selected Image Preview">
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                🔍 Extract Text
                            </button>
                        </form>

                        <!-- Extracted Raw Text -->
                        {{-- @if (session('text'))
                            <hr>
                            <h6>📝 Extracted Text</h6>
                            <div class="border p-3 bg-white rounded small" style="white-space: pre-wrap;">
                                {{ htmlspecialchars(session('text'), ENT_QUOTES, 'UTF-8') }}
                            </div>
                        @endif --}}
                    </div>
                </div>
                <!-- NID Info Table -->
                @if (session('nidInfo'))
                    <div class="card mt-4 shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <h6 class="mb-0">🆔 NID Information</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0">
                                    <tbody>
                                        <tr>
                                            <th width="40%">Name</th>
                                            <td>{{ session('nidInfo')['eng_name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>নাম</th>
                                            <td>{{ session('nidInfo')['b_name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>পিতা</th>
                                            <td>{{ session('nidInfo')['f_name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>মাতা</th>
                                            <td>{{ session('nidInfo')['m_name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>জন্ম তারিখ</th>
                                            <td>{{ session('nidInfo')['dob'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>NID Number</th>
                                            <td>{{ session('nidInfo')['nid'] ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endisset

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Image Preview Script -->
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>

</html>
