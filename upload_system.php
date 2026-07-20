<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Files</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .upload-box {
            transition: all 0.3s ease;
        }
        .upload-box:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen py-10">

<div class="max-w-5xl mx-auto px-4">
    <nav class="text-sm text-gray-500 mb-6">
        Home / <span class="text-gray-700 font-medium">Upload Files</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Upload Image Section -->
        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Upload Image</h2>
            
            <form action="process_upload.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="type" value="images">

                <!-- Category -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select Category</option>
                        <option value="images">Image Gallary</option>
                        <option value="duc_images">Document Gallary</option>
						 <!-- <option value="duc_images">video Gallary</option> -->
                    </select>
                </div>

                <!-- Drag & Drop -->
                <div id="imageDropZone" class="upload-box border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center">
                    <div class="mx-auto w-24 h-24 mb-4">
                        <img src="https://cdn-icons-png.flaticon.com/512/3340/3340474.png" alt="Image" class="w-full h-full opacity-75">
                    </div>
                    <p class="text-gray-600 mb-3">Drag & drop your image here or</p>
                    <button type="button" onclick="document.getElementById('imageInput').click()" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-medium">
                        Browse Image
                    </button>
                    <input type="file" id="imageInput" name="file" accept="image/jpeg,image/png,image/gif" class="hidden" required>
                </div>

                <p class="text-xs text-gray-500 mt-4 text-center">Accepted formats: JPG, PNG, GIF</p>

                <!-- Title -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Image Title</label>
                    <input type="text" name="title" placeholder="Enter image title" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3" required>
                </div>

                <button type="submit" 
                        class="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold">
                    Upload Image
                </button>
            </form>
        </div>

        <!-- Upload PDF Section -->
        <div class="bg-white rounded-2xl shadow-sm p-8">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Upload PDF Document</h2>
            
            <form action="process_upload.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="type" value="pdf">

                <!-- Drag & Drop -->
                <div id="pdfDropZone" class="upload-box border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center">
                    <div class="mx-auto w-20 h-28 mb-6 relative">
                        <div class="absolute inset-0 bg-red-500 rounded-xl rotate-12 shadow-md"></div>
                        <div class="absolute inset-0 bg-red-600 rounded-xl flex items-center justify-center text-white font-bold text-4xl shadow-lg">
                            PDF
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">Drag & drop your PDF here or</p>
                    <button type="button" onclick="document.getElementById('pdfInput').click()" 
                            class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-xl font-medium">
                        Browse PDF
                    </button>
                    <input type="file" id="pdfInput" name="file" accept="application/pdf" class="hidden" required>
                </div>

                <p class="text-xs text-gray-500 mt-4 text-center">Accepted formats: PDF</p>

                <!-- Title -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Document Title</label>
                    <input type="text" name="title" placeholder="Enter document title" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-3" required>
                </div>

                <!-- Description -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" placeholder="Short description (optional)" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-3"></textarea>
                </div>

                <button type="submit" 
                        class="mt-8 w-full bg-red-600 hover:bg-red-700 text-white py-4 rounded-2xl font-semibold">
                    Upload PDF
                </button>
            </form>
        </div>
			<!-- Upload Video Section -->
<div class="bg-white rounded-2xl shadow-sm p-8">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Upload Video</h2>
    
    <form action="process_upload.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="type" value="video">

        <!-- Category -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
            <select name="category" class="w-full border border-gray-300 rounded-lg px-4 py-3" required>
                <!-- <option value="">Select Category</option> -->
                <option value="video">Video Gallery</option>
            </select>
        </div>

        <!-- Drag & Drop -->
        <div id="videoDropZone" class="upload-box border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center">
            <div class="mx-auto w-24 h-24 mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/711/711245.png" class="w-full h-full opacity-75">
            </div>
            <p class="text-gray-600 mb-3">Drag & drop your video here or</p>

            <button type="button" onclick="document.getElementById('videoInput').click()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-medium">
                Browse Video
            </button>

            <input type="file" id="videoInput" name="file" 
                   accept="video/mp4,video/webm,video/ogg" 
                   class="hidden" required>
        </div>

        <p class="text-xs text-gray-500 mt-4 text-center">
            Accepted formats: MP4, WEBM, OGG (Max: 50MB recommended)
        </p>

        <!-- Title -->
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Video Title</label>
            <input type="text" name="title" placeholder="Enter video title" 
                   class="w-full border border-gray-300 rounded-lg px-4 py-3" required>
        </div>

        <button type="submit" 
                class="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-semibold">
            Upload Video
        </button>
    </form>
</div>

    </div>
</div>


<script>
// Drag & Drop functionality
function setupDropZone(dropId, inputId) {
    const zone = document.getElementById(dropId);
    const input = document.getElementById(inputId);

    zone.addEventListener('dragover', e => { e.preventDefault(); zone.style.borderColor = '#3b82f6'; });
    zone.addEventListener('dragleave', () => zone.style.borderColor = '#d1d5db');
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.style.borderColor = '#d1d5db';
        if (e.dataTransfer.files.length) input.files = e.dataTransfer.files;
    });
}

setupDropZone('imageDropZone', 'imageInput');
setupDropZone('pdfDropZone', 'pdfInput');
</script>

</body>
</html>