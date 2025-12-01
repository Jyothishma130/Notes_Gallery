@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px; animation: fadeInDown 0.6s ease-out;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 20px; margin-bottom: 20px; box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4);">
                <svg style="width: 45px; height: 45px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6M14,16V14H10V11H14V9L17,12.5L14,16Z"/>
                </svg>
            </div>
            <h2 style="color: #d4af37; font-size: 2.2rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                Create New Album
            </h2>
            <p style="color: #b0b0b0; margin: 10px 0 0 0; font-size: 1rem;">Organize your photos into beautiful collections</p>
        </div>

        <!-- Form Container -->
        <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); animation: fadeInUp 0.6s ease-out; position: relative; overflow: hidden;">
            
            <!-- Decorative elements -->
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(212, 175, 55, 0.1), transparent); border-radius: 50%; pointer-events: none;"></div>
            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(212, 175, 55, 0.08), transparent); border-radius: 50%; pointer-events: none;"></div>

            <form action="{{ route('albums.store') }}" method="POST">
                @csrf

                <!-- Album Name Input -->
                <div style="margin-bottom: 35px; position: relative; z-index: 1;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                        </svg>
                        Album Name
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    
                    <div style="position: relative;">
                        <input type="text" 
                               name="name" 
                               id="albumName"
                               placeholder="Enter a memorable album name..."
                               required
                               maxlength="50"
                               style="width: 100%; padding: 16px 50px 16px 20px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 12px; color: #e0e0e0; font-size: 1.05rem; outline: none; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)'; document.querySelector('.input-icon').style.fill='#d4af37'; document.querySelector('.input-icon').style.transform='scale(1.1)';"
                               onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none'; document.querySelector('.input-icon').style.fill='rgba(212, 175, 55, 0.5)'; document.querySelector('.input-icon').style.transform='scale(1)';"
                               oninput="updateCharCount(this)">
                        
                        <!-- Input Icon -->
                        <svg class="input-icon" style="width: 22px; height: 22px; fill: rgba(212, 175, 55, 0.5); position: absolute; right: 18px; top: 50%; transform: translateY(-50%); pointer-events: none; transition: all 0.3s ease;" viewBox="0 0 24 24">
                            <path d="M17,14H19V17H22V19H19V22H17V19H14V17H17V14M5,3H19C20.11,3 21,3.89 21,5V12.8C20.39,12.45 19.72,12.2 19,12.08V5H5V19H12.08C12.2,19.72 12.45,20.39 12.8,21H5C3.89,21 3,20.11 3,19V5C3,3.89 3.89,3 5,3M12,18L7,13L8.41,11.59L12,15.17L15.59,11.58L17,13L12,18Z"/>
                        </svg>
                    </div>

                    <!-- Character Counter -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                        <p style="color: #888; font-size: 0.85rem; margin: 0;">Give your album a unique and descriptive name</p>
                        <span id="charCount" style="color: #666; font-size: 0.8rem; font-weight: 500;">0/50</span>
                    </div>
                </div>

                <!-- Example Suggestions -->
                <div style="background: rgba(212, 175, 55, 0.05); border-left: 3px solid rgba(212, 175, 55, 0.4); padding: 20px; border-radius: 10px; margin-bottom: 35px;">
                    <p style="color: #d4af37; font-size: 0.9rem; font-weight: 600; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                        <svg style="width: 18px; height: 18px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M12,2L15.09,8.26L22,9.27L17,14.14L18.18,21.02L12,17.77L5.82,21.02L7,14.14L2,9.27L8.91,8.26L12,2Z"/>
                        </svg>
                        Album Name Ideas
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <button type="button" onclick="setAlbumName('Summer Vacation 2024')" style="background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.transform='scale(1)';">Summer Vacation 2024</button>
                        <button type="button" onclick="setAlbumName('Family Moments')" style="background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.transform='scale(1)';">Family Moments</button>
                        <button type="button" onclick="setAlbumName('Travel Adventures')" style="background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.transform='scale(1)';">Travel Adventures</button>
                        <button type="button" onclick="setAlbumName('Wedding Day')" style="background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.transform='scale(1)';">Wedding Day</button>
                        <button type="button" onclick="setAlbumName('Nature Photography')" style="background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 1px solid rgba(212, 175, 55, 0.2); padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.transform='scale(1)';">Nature Photography</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <button type="submit"
                            style="flex: 1; min-width: 150px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; border: none; padding: 16px 30px; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4); display: flex; align-items: center; justify-content: center; gap: 10px;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                        <svg style="width: 20px; height: 20px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z"/>
                        </svg>
                        Create Album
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

        <!-- Info Card -->
        <div style="margin-top: 30px; background: rgba(212, 175, 55, 0.05); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 15px; padding: 25px; animation: fadeIn 0.8s ease-out;">
            <div style="display: flex; gap: 20px; align-items: start;">
                <div style="flex-shrink: 0;">
                    <svg style="width: 40px; height: 40px; fill: rgba(212, 175, 55, 0.6);" viewBox="0 0 24 24">
                        <path d="M11,9H13V7H11M12,20C7.59,20 4,16.41 4,12C4,7.59 7.59,4 12,4C16.41,4 20,7.59 20,12C20,16.41 16.41,20 12,20M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M11,17H13V11H11V17Z"/>
                    </svg>
                </div>
                <div>
                    <h4 style="color: #d4af37; font-size: 1.1rem; font-weight: 600; margin: 0 0 10px 0;">What happens next?</h4>
                    <ul style="color: #b0b0b0; font-size: 0.9rem; line-height: 1.8; margin: 0; padding-left: 20px;">
                        <li>Your new album will be created instantly</li>
                        <li>You can start adding photos to it right away</li>
                        <li>Albums help you organize and find photos easily</li>
                        <li>You can always rename or delete albums later</li>
                    </ul>
                </div>
            </div>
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

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
</style>

<script>
    function updateCharCount(input) {
        const count = input.value.length;
        const counter = document.getElementById('charCount');
        counter.textContent = count + '/50';
        
        if (count > 40) {
            counter.style.color = '#d4af37';
        } else {
            counter.style.color = '#666';
        }
    }

    function setAlbumName(name) {
        const input = document.getElementById('albumName');
        input.value = name;
        updateCharCount(input);
        
        // Add a little animation
        input.style.transform = 'scale(1.02)';
        setTimeout(() => {
            input.style.transform = 'scale(1)';
        }, 200);
        
        // Focus the input
        input.focus();
    }
</script>

@endsection