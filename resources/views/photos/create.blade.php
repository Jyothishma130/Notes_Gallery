@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 700px; margin: 0 auto;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px; animation: fadeInDown 0.6s ease-out;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 20px; margin-bottom: 20px; box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4);">
                <svg style="width: 45px; height: 45px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M9,2V7.38L10.38,8.76C10.94,8.29 11.62,8 12.36,8C13.63,8 14.69,8.71 15.19,9.74L17.79,8.45C17.92,8.39 18.06,8.36 18.21,8.36C18.72,8.36 19.14,8.78 19.14,9.29C19.14,9.5 19.06,9.7 18.92,9.85L18.44,10.33L19.88,11.77L21.28,10.37C21.67,9.97 22.3,9.97 22.7,10.37C23.09,10.76 23.09,11.39 22.7,11.78L21.3,13.18L22,13.88C22.39,14.27 22.39,14.9 22,15.29C21.61,15.68 20.98,15.68 20.59,15.29L19.88,14.58L18.47,16L19.17,16.7C19.56,17.09 19.56,17.72 19.17,18.12C18.78,18.51 18.15,18.51 17.76,18.12L17.06,17.41L15.65,18.82C15.26,19.22 14.63,19.22 14.24,18.82C13.84,18.43 13.84,17.8 14.24,17.41L15.64,16L14.23,14.59L12.83,16C12.44,16.39 11.81,16.39 11.42,16C11.03,15.61 11.03,14.97 11.42,14.58L12.82,13.18L11.42,11.77C11.03,11.38 11.03,10.75 11.42,10.36C11.81,9.96 12.44,9.96 12.83,10.36L14.24,11.77L14.72,11.29C14.94,11.07 15,10.76 14.94,10.47C14.81,9.89 14.29,9.5 13.69,9.5C13.39,9.5 13.12,9.62 12.92,9.82L10.83,11.91L9,10.08V22H20C21.11,22 22,21.11 22,20V4C22,2.89 21.1,2 20,2H9M16,11.91L13.91,14L16,16.09L18.09,14L16,11.91Z"/>
                </svg>
            </div>
            <h2 style="color: #d4af37; font-size: 2.2rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                Upload Photo
            </h2>
            <p style="color: #b0b0b0; margin: 10px 0 0 0; font-size: 1rem;">Add a new photo to your collection</p>
        </div>

        <!-- Form Container -->
        <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); animation: fadeInUp 0.6s ease-out;">
            
            <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Select Album -->
                <div style="margin-bottom: 30px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                        </svg>
                        Select Album
                    </label>
                    <select name="album_id" 
                            style="width: 100%; padding: 14px 18px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 10px; color: #e0e0e0; font-size: 1rem; outline: none; transition: all 0.3s ease; cursor: pointer;"
                            onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)';"
                            onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none';">
                        <option value="">-- No Album (Uncategorized) --</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}">{{ $album->name }}</option>
                        @endforeach
                    </select>
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">Choose an album or leave uncategorized</p>
                </div>

                <!-- Photo Upload -->
                <div style="margin-bottom: 30px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
                        </svg>
                        Photo
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    <div style="position: relative;">
                        <input type="file" 
                               name="photo" 
                               id="photoInput"
                               accept="image/*"
                               required
                               style="width: 100%; padding: 50px 20px; background: #1a1a1a; border: 2px dashed rgba(212, 175, 55, 0.3); border-radius: 10px; color: #e0e0e0; font-size: 1rem; outline: none; transition: all 0.3s ease; cursor: pointer; text-align: center;"
                               onchange="previewImage(event)"
                               onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.parentElement.querySelector('.upload-icon').style.transform='scale(1.1)';"
                               onblur="this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.parentElement.querySelector('.upload-icon').style.transform='scale(1)';"
                               onmouseover="this.style.borderColor='rgba(212, 175, 55, 0.4)'; this.style.background='rgba(212, 175, 55, 0.05)';"
                               onmouseout="this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.style.background='#1a1a1a';">
                        <div class="upload-icon" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); pointer-events: none; transition: transform 0.3s ease;">
                            <svg style="width: 50px; height: 50px; fill: rgba(212, 175, 55, 0.5); display: block; margin: 0 auto 10px;" viewBox="0 0 24 24">
                                <path d="M9,16V10H5L12,3L19,10H15V16H9M5,20V18H19V20H5Z"/>
                            </svg>
                            <p id="fileLabel" style="color: #888; font-size: 0.9rem; margin: 0; text-align: center;">Click to select a photo</p>
                        </div>
                    </div>
                    <!-- Image Preview -->
                    <div id="imagePreview" style="margin-top: 15px; display: none; text-align: center;">
                        <img id="previewImg" style="max-width: 100%; max-height: 300px; border-radius: 10px; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.2);" alt="Preview">
                    </div>
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">Supported formats: JPG, PNG, GIF (Max 10MB)</p>
                </div>

                <!-- Caption -->
                <div style="margin-bottom: 30px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M20,2H4A2,2 0 0,0 2,4V22L6,18H20A2,2 0 0,0 22,16V4A2,2 0 0,0 20,2M6,9H18V11H6M14,14H6V12H14M18,8H6V6H18"/>
                        </svg>
                        Caption
                    </label>
                    <input type="text" 
                           name="caption" 
                           placeholder="Add a caption to describe your photo..."
                           style="width: 100%; padding: 14px 18px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 10px; color: #e0e0e0; font-size: 1rem; outline: none; transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)';"
                           onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none';">
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">Optional: Add a meaningful description</p>
                </div>

                <!-- Category -->
                <div style="margin-bottom: 35px;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6H12L10,4Z"/>
                        </svg>
                        Category
                        <span style="color: #888; font-size: 0.85rem; font-weight: 400;">(Optional)</span>
                    </label>
                    <input type="text" 
                           name="category" 
                           placeholder="e.g., Nature, Travel, Portrait..."
                           style="width: 100%; padding: 14px 18px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 10px; color: #e0e0e0; font-size: 1rem; outline: none; transition: all 0.3s ease;"
                           onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)';"
                           onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none';">
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">Help organize your photos by category</p>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <button type="submit"
                            style="flex: 1; min-width: 150px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; border: none; padding: 16px 30px; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4); display: flex; align-items: center; justify-content: center; gap: 10px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                        <svg style="width: 20px; height: 20px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M9,16V10H5L12,3L19,10H15V16H9M5,20V18H19V20H5Z"/>
                        </svg>
                        Upload Photo
                    </button>
                    
                    <a href="{{ route('photos.index') }}" 
                       style="flex: 1; min-width: 150px; background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 2px solid rgba(212, 175, 55, 0.3); padding: 14px 30px; border-radius: 12px; font-weight: 600; font-size: 1rem; text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 10px; text-align: center;"
                       onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.borderColor='rgba(212, 175, 55, 0.5)';"
                       onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z"/>
                        </svg>
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Help Text -->
        <div style="text-align: center; margin-top: 30px; padding: 20px; background: rgba(212, 175, 55, 0.05); border-radius: 12px; border: 1px solid rgba(212, 175, 55, 0.1);">
            <p style="color: #888; font-size: 0.9rem; margin: 0;">
                💡 <strong style="color: #d4af37;">Tip:</strong> For best results, use high-quality images in JPG or PNG format
            </p>
        </div>

    </div>
</div>

<style>
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Custom file input styling */
    input[type="file"]::file-selector-button {
        display: none;
    }

    select option {
        background: #1a1a1a;
        color: #e0e0e0;
        padding: 10px;
    }
</style>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const fileLabel = document.getElementById('fileLabel');
        const uploadIcon = document.querySelector('.upload-icon svg');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
                fileLabel.textContent = file.name;
                fileLabel.style.color = '#d4af37';
                uploadIcon.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection