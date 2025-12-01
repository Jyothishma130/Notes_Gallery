@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 1400px; margin: 0 auto;">
        
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
            <div>
                <h2 style="color: #d4af37; font-size: 2.5rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                    📸 My Photo Albums
                </h2>
                <p style="color: #b0b0b0; margin: 5px 0 0 0; font-size: 1rem;">Manage your precious memories</p>
            </div>
            
            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <a href="{{ route('photos.create') }}" 
                   style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);"
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 7px 25px rgba(212, 175, 55, 0.5)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(212, 175, 55, 0.3)';">
                    <svg style="width: 20px; height: 20px; fill: #1a1a1a;" viewBox="0 0 24 24">
                        <path d="M9,2V7.38L10.38,8.76C10.94,8.29 11.62,8 12.36,8C13.63,8 14.69,8.71 15.19,9.74L17.79,8.45C17.92,8.39 18.06,8.36 18.21,8.36C18.72,8.36 19.14,8.78 19.14,9.29C19.14,9.5 19.06,9.7 18.92,9.85L18.44,10.33L19.88,11.77L21.28,10.37C21.67,9.97 22.3,9.97 22.7,10.37C23.09,10.76 23.09,11.39 22.7,11.78L21.3,13.18L22,13.88C22.39,14.27 22.39,14.9 22,15.29C21.61,15.68 20.98,15.68 20.59,15.29L19.88,14.58L18.47,16L19.17,16.7C19.56,17.09 19.56,17.72 19.17,18.12C18.78,18.51 18.15,18.51 17.76,18.12L17.06,17.41L15.65,18.82C15.26,19.22 14.63,19.22 14.24,18.82C13.84,18.43 13.84,17.8 14.24,17.41L15.64,16L14.23,14.59L12.83,16C12.44,16.39 11.81,16.39 11.42,16C11.03,15.61 11.03,14.97 11.42,14.58L12.82,13.18L11.42,11.77C11.03,11.38 11.03,10.75 11.42,10.36C11.81,9.96 12.44,9.96 12.83,10.36L14.24,11.77L14.72,11.29C14.94,11.07 15,10.76 14.94,10.47C14.81,9.89 14.29,9.5 13.69,9.5C13.39,9.5 13.12,9.62 12.92,9.82L10.83,11.91L9,10.08V22H20C21.11,22 22,21.11 22,20V4C22,2.89 21.1,2 20,2H9M16,11.91L13.91,14L16,16.09L18.09,14L16,11.91Z"/>
                    </svg>
                    Upload Photo
                </a>
                
                <a href="{{ route('albums.create') }}" 
                   style="display: inline-flex; align-items: center; gap: 8px; background: rgba(212, 175, 55, 0.15); color: #d4af37; padding: 12px 25px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.95rem; border: 2px solid rgba(212, 175, 55, 0.3); transition: all 0.3s ease;"
                   onmouseover="this.style.background='rgba(212, 175, 55, 0.25)'; this.style.borderColor='rgba(212, 175, 55, 0.5)';"
                   onmouseout="this.style.background='rgba(212, 175, 55, 0.15)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';">
                    <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                        <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                    </svg>
                    Create New Album
                </a>
            </div>
        </div>

        <!-- Albums Section -->
        @forelse($albums as $album)
            <div style="margin-bottom: 60px; animation: fadeInUp 0.6s ease-out;">
                
                <!-- Album Header -->
                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px; padding: 20px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 15px; border-left: 4px solid #d4af37;">
                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);">
                        <svg style="width: 28px; height: 28px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h4 style="color: #d4af37; font-size: 1.8rem; font-weight: 600; margin: 0;">{{ $album->name }}</h4>
                        <p style="color: #888; margin: 5px 0 0 0; font-size: 0.9rem;">{{ $album->photos->count() }} {{ $album->photos->count() == 1 ? 'photo' : 'photos' }}</p>
                    </div>
                </div>

                <!-- Photos Grid -->
                @forelse ($album->photos as $photo)
                    @if($loop->first)
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px;">
                    @endif
                    
                    <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4); transition: all 0.4s ease; border: 1px solid rgba(212, 175, 55, 0.1); position: relative;"
                         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(212, 175, 55, 0.3)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.4)'; this.style.borderColor='rgba(212, 175, 55, 0.1)';">
                        
                        <!-- Image Container -->
                        <div style="position: relative; width: 100%; padding-top: 75%; overflow: hidden; background: #1a1a1a;">
                            <img src="{{ asset('storage/' . $photo->file_path) }}" 
                                 style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;"
                                 onmouseover="this.style.transform='scale(1.1)';"
                                 onmouseout="this.style.transform='scale(1)';"
                                 alt="{{ $photo->caption }}">
                            
                            <!-- Overlay gradient -->
                            <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 60%; background: linear-gradient(to top, rgba(26, 26, 26, 0.9), transparent); pointer-events: none;"></div>
                        </div>

                        <!-- Card Body -->
                        <div style="padding: 20px;">
                            @if($photo->caption)
                                <p style="color: #b0b0b0; font-size: 0.95rem; line-height: 1.5; margin: 0 0 15px 0; min-height: 44px;">{{ $photo->caption }}</p>
                            @else
                                <p style="color: #666; font-size: 0.95rem; font-style: italic; margin: 0 0 15px 0; min-height: 44px;">No caption</p>
                            @endif
                            
                            <!-- Delete Button -->
                            <form action="{{ route('photos.destroy', $photo->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="width: 100%; background: linear-gradient(135deg, #c92a2a, #e03131); color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(201, 42, 42, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                                        onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 6px 18px rgba(201, 42, 42, 0.5)';"
                                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(201, 42, 42, 0.3)';"
                                        onclick="return confirm('Are you sure you want to delete this photo?');">
                                    <svg style="width: 18px; height: 18px; fill: white;" viewBox="0 0 24 24">
                                        <path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                    </svg>
                                    Delete Photo
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    @if($loop->last)
                        </div>
                    @endif
                @empty
                    <div style="text-align: center; padding: 60px 20px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 15px; border: 2px dashed rgba(212, 175, 55, 0.3);">
                        <svg style="width: 80px; height: 80px; fill: rgba(212, 175, 55, 0.3); margin-bottom: 20px;" viewBox="0 0 24 24">
                            <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                        </svg>
                        <p style="color: #888; font-size: 1.1rem; margin: 0;">No photos in this album yet.</p>
                        <p style="color: #666; font-size: 0.9rem; margin: 10px 0 0 0;">Upload your first photo to get started!</p>
                    </div>
                @endforelse
            </div>
        @empty
            <!-- Empty State -->
            <div style="text-align: center; padding: 100px 20px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; border: 2px dashed rgba(212, 175, 55, 0.3);">
                <div style="width: 120px; height: 120px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.05)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                    <svg style="width: 60px; height: 60px; fill: rgba(212, 175, 55, 0.5);" viewBox="0 0 24 24">
                        <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                    </svg>
                </div>
                <h3 style="color: #d4af37; font-size: 1.8rem; font-weight: 600; margin: 0 0 15px 0;">No Albums Yet</h3>
                <p style="color: #888; font-size: 1.1rem; margin: 0 0 30px 0; max-width: 500px; margin-left: auto; margin-right: auto;">Create your first album to organize and showcase your beautiful photos.</p>
                <a href="{{ route('albums.create') }}" 
                   style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 15px 35px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);"
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                    <svg style="width: 22px; height: 22px; fill: #1a1a1a;" viewBox="0 0 24 24">
                        <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                    </svg>
                    Create Your First Album
                </a>
            </div>
        @endforelse

    </div>
</div>

<style>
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

@endsection