@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 800px; margin: 0 auto;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px; animation: fadeInDown 0.6s ease-out;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 20px; margin-bottom: 20px; box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4);">
                <svg style="width: 45px; height: 45px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3M12,18L14.5,16.5L17,18L16.16,15.2L18.5,13.25L15.55,13.07L14.5,10.3L13.45,13.07L10.5,13.25L12.84,15.2L12,18Z"/>
                </svg>
            </div>
            <h2 style="color: #d4af37; font-size: 2.2rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                Create New Note
            </h2>
            <p style="color: #b0b0b0; margin: 10px 0 0 0; font-size: 1rem;">Capture your thoughts and ideas</p>
        </div>

        <!-- Form Container -->
        <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); animation: fadeInUp 0.6s ease-out; position: relative; overflow: hidden;">
            
            <!-- Decorative elements -->
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(212, 175, 55, 0.1), transparent); border-radius: 50%; pointer-events: none;"></div>
            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(212, 175, 55, 0.08), transparent); border-radius: 50%; pointer-events: none;"></div>

            <form action="{{ route('notes.store') }}" method="POST">
                @csrf

                <!-- Title Input -->
                <div style="margin-bottom: 30px; position: relative; z-index: 1;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M5,3C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V12H19V19H5V5H12V3H5M17.78,4C17.61,4 17.43,4.07 17.3,4.2L16.08,5.41L18.58,7.91L19.8,6.7C20.06,6.44 20.06,6 19.8,5.75L18.25,4.2C18.12,4.07 17.95,4 17.78,4M15.37,6.12L8,13.5V16H10.5L17.87,8.62L15.37,6.12Z"/>
                        </svg>
                        Title
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    
                    <div style="position: relative;">
                        <input type="text" 
                               name="title" 
                               id="noteTitle"
                               placeholder="Enter a descriptive title for your note..."
                               required
                               maxlength="100"
                               style="width: 100%; padding: 16px 50px 16px 20px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 12px; color: #e0e0e0; font-size: 1.05rem; outline: none; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)'; document.querySelector('.title-icon').style.fill='#d4af37'; document.querySelector('.title-icon').style.transform='scale(1.1)';"
                               onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none'; document.querySelector('.title-icon').style.fill='rgba(212, 175, 55, 0.5)'; document.querySelector('.title-icon').style.transform='scale(1)';"
                               oninput="updateTitleCharCount(this)">
                        
                        <!-- Input Icon -->
                        <svg class="title-icon" style="width: 22px; height: 22px; fill: rgba(212, 175, 55, 0.5); position: absolute; right: 18px; top: 50%; transform: translateY(-50%); pointer-events: none; transition: all 0.3s ease;" viewBox="0 0 24 24">
                            <path d="M9,10H7V12H9V10M13,10H11V12H13V10M17,10H15V12H17V10M19,3H18V1H16V3H8V1H6V3H5C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5A2,2 0 0,0 19,3M19,19H5V8H19V19Z"/>
                        </svg>
                    </div>

                    <!-- Character Counter -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                        <p style="color: #888; font-size: 0.85rem; margin: 0;">Make it clear and memorable</p>
                        <span id="titleCharCount" style="color: #666; font-size: 0.8rem; font-weight: 500;">0/100</span>
                    </div>
                </div>

                <!-- Description Textarea -->
                <div style="margin-bottom: 30px; position: relative; z-index: 1;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3M12.5,14.5L15.5,17.5L17.5,15.5L14.5,12.5L12.5,14.5M6,20H11V18H6V20M6,17H9V15H6V17M20,14.24C20,14.09 19.95,13.94 19.86,13.82L18.91,12.86C18.78,12.73 18.59,12.73 18.46,12.86L17.64,13.68L19.23,15.27L20.05,14.45C20.16,14.34 20.21,14.19 20.21,14.05L20,14.24Z"/>
                        </svg>
                        Description
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    
                    <div style="position: relative;">
                        <textarea name="description" 
                                  id="noteDescription"
                                  placeholder="Write your note content here... You can include ideas, reminders, plans, or anything you want to remember."
                                  required
                                  rows="10"
                                  maxlength="5000"
                                  style="width: 100%; padding: 20px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 12px; color: #e0e0e0; font-size: 1rem; line-height: 1.6; outline: none; transition: all 0.3s ease; resize: vertical; min-height: 200px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;"
                                  onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)'; document.querySelector('.desc-icon').style.fill='#d4af37';"
                                  onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none'; document.querySelector('.desc-icon').style.fill='rgba(212, 175, 55, 0.5)';"
                                  oninput="updateDescCharCount(this)"></textarea>
                        
                        <!-- Textarea Icon -->
                        <svg class="desc-icon" style="width: 20px; height: 20px; fill: rgba(212, 175, 55, 0.5); position: absolute; right: 18px; bottom: 18px; pointer-events: none; transition: all 0.3s ease;" viewBox="0 0 24 24">
                            <path d="M17,10H7V8H17V10M17,14H7V12H17V14M17,18H7V16H17V18M19,20H5V4H19V20M19,2H5C3.89,2 3,2.89 3,4V20A2,2 0 0,0 5,22H19A2,2 0 0,0 21,20V4C21,2.89 20.1,2 19,2Z"/>
                        </svg>
                    </div>

                    <!-- Character Counter & Word Count -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; gap: 20px; color: #888; font-size: 0.85rem;">
                            <span id="wordCount">0 words</span>
                            <span id="descCharCount">0/5000 characters</span>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="button" onclick="document.getElementById('noteDescription').value = ''" style="background: rgba(212, 175, 55, 0.1); color: #888; border: 1px solid rgba(212, 175, 55, 0.2); padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.color='#d4af37'; this.style.borderColor='rgba(212, 175, 55, 0.4)';" onmouseout="this.style.color='#888'; this.style.borderColor='rgba(212, 175, 55, 0.2)';">Clear</button>
                        </div>
                    </div>
                </div>

                <!-- Quick Tips -->
                <div style="background: rgba(212, 175, 55, 0.05); border-left: 3px solid rgba(212, 175, 55, 0.4); padding: 20px; border-radius: 10px; margin-bottom: 35px;">
                    <p style="color: #d4af37; font-size: 0.9rem; font-weight: 600; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                        <svg style="width: 18px; height: 18px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M12,2L15.09,8.26L22,9.27L17,14.14L18.18,21.02L12,17.77L5.82,21.02L7,14.14L2,9.27L8.91,8.26L12,2Z"/>
                        </svg>
                        Pro Tips
                    </p>
                    <ul style="color: #b0b0b0; font-size: 0.85rem; line-height: 1.8; margin: 0; padding-left: 20px;">
                        <li>Use a clear, descriptive title to find your notes easily</li>
                        <li>Add dates, tags, or categories in your description for better organization</li>
                        <li>Break long notes into sections for better readability</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <button type="submit"
                            style="flex: 1; min-width: 150px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; border: none; padding: 16px 30px; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4); display: flex; align-items: center; justify-content: center; gap: 10px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                        <svg style="width: 20px; height: 20px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M17,3H5C3.89,3 3,3.9 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V7L17,3M19,19H5V5H16.17L19,7.83V19M12,12C10.34,12 9,13.34 9,15C9,16.66 10.34,18 12,18C13.66,18 15,16.66 15,15C15,13.34 13.66,12 12,12M6,6H15V10H6V6Z"/>
                        </svg>
                        Save Note
                    </button>
                    
                    <a href="{{ route('notes.index') }}" 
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

        <!-- Auto-save Info -->
        <div style="text-align: center; margin-top: 30px; padding: 20px; background: rgba(212, 175, 55, 0.05); border-radius: 12px; border: 1px solid rgba(212, 175, 55, 0.1);">
            <p style="color: #888; font-size: 0.9rem; margin: 0;">
                💡 <strong style="color: #d4af37;">Tip:</strong> Take your time to craft your note. Click "Save Note" when you're ready.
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
</style>

<script>
    function updateTitleCharCount(input) {
        const count = input.value.length;
        const counter = document.getElementById('titleCharCount');
        counter.textContent = count + '/100';
        
        if (count > 80) {
            counter.style.color = '#d4af37';
        } else {
            counter.style.color = '#666';
        }
    }

    function updateDescCharCount(textarea) {
        const text = textarea.value;
        const charCount = text.length;
        const words = text.trim().split(/\s+/).filter(word => word.length > 0).length;
        
        const charCounter = document.getElementById('descCharCount');
        const wordCounter = document.getElementById('wordCount');
        
        charCounter.textContent = charCount + '/5000 characters';
        wordCounter.textContent = words + ' ' + (words === 1 ? 'word' : 'words');
        
        if (charCount > 4500) {
            charCounter.style.color = '#d4af37';
        } else {
            charCounter.style.color = '#888';
        }
    }
</script>

@endsection