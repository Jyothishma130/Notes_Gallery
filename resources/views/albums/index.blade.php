@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 1400px; margin: 0 auto;">
        
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; animation: fadeInDown 0.6s ease-out;">
            <div>
                <h2 style="color: #d4af37; font-size: 2.5rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                    📁 Your Albums
                </h2>
                <p style="color: #b0b0b0; margin: 5px 0 0 0; font-size: 1rem;">
                    {{ $albums->count() }} {{ $albums->count() == 1 ? 'album' : 'albums' }} • Organize your memories
                </p>
            </div>
            
            <a href="{{ route('albums.create') }}" 
               style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 14px 28px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                <svg style="width: 22px; height: 22px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                </svg>
                Create New Album
            </a>
        </div>

        <!-- Albums Grid -->
        @if($albums->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 30px; animation: fadeInUp 0.6s ease-out;">
                @foreach($albums as $album)
                    <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 18px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4); transition: all 0.4s ease; border: 1px solid rgba(212, 175, 55, 0.1); position: relative;"
                         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(212, 175, 55, 0.25)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.4)'; this.style.borderColor='rgba(212, 175, 55, 0.1)';">
                        
                        <!-- Album Header with Icon -->
                        <div style="padding: 30px 25px 20px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(212, 175, 55, 0.05)); border-bottom: 1px solid rgba(212, 175, 55, 0.15); position: relative;">
                            <!-- Decorative element -->
                            <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15), transparent); border-radius: 50%;"></div>
                            
                            <div style="display: flex; align-items: center; gap: 15px; position: relative; z-index: 1;">
                                <div style="width: 55px; height: 55px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4); flex-shrink: 0;">
                                    <svg style="width: 30px; height: 30px; fill: #1a1a1a;" viewBox="0 0 24 24">
                                        <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                                    </svg>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <h5 style="color: #d4af37; font-size: 1.4rem; font-weight: 600; margin: 0 0 5px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $album->name }}
                                    </h5>
                                    <p style="color: #888; font-size: 0.9rem; margin: 0; display: flex; align-items: center; gap: 6px;">
                                        <svg style="width: 16px; height: 16px; fill: #888;" viewBox="0 0 24 24">
                                            <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
                                        </svg>
                                        {{ $album->photos->count() }} {{ $album->photos->count() == 1 ? 'photo' : 'photos' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Album Preview Images (if any photos exist) -->
                        @if($album->photos->count() > 0)
                            <div style="padding: 20px 25px; background: #1a1a1a;">
                                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
                                    @foreach($album->photos->take(3) as $photo)
                                        <div style="aspect-ratio: 1; border-radius: 8px; overflow: hidden; background: #2a2a2a;">
                                            <img src="{{ asset('storage/' . $photo->file_path) }}" 
                                                 style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;"
                                                 onmouseover="this.style.transform='scale(1.1)';"
                                                 onmouseout="this.style.transform='scale(1)';"
                                                 alt="{{ $photo->caption }}">
                                        </div>
                                    @endforeach
                                    
                                    @if($album->photos->count() > 3)
                                        <div style="aspect-ratio: 1; border-radius: 8px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.1)); display: flex; align-items: center; justify-content: center; border: 1px dashed rgba(212, 175, 55, 0.3);">
                                            <span style="color: #d4af37; font-size: 1.2rem; font-weight: 700;">+{{ $album->photos->count() - 3 }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div style="padding: 40px 25px; text-align: center; background: #1a1a1a;">
                                <svg style="width: 60px; height: 60px; fill: rgba(212, 175, 55, 0.2); margin-bottom: 10px;" viewBox="0 0 24 24">
                                    <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
                                </svg>
                                <p style="color: #666; font-size: 0.85rem; margin: 0;">No photos yet</p>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div style="padding: 20px 25px; display: flex; gap: 12px;">
                            <a href="{{ route('photos.index') }}" 
                               style="flex: 1; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 12px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; text-align: center; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;"
                               onmouseover="this.style.transform='scale(1.03)'; this.style.boxShadow='0 6px 18px rgba(212, 175, 55, 0.5)';"
                               onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(212, 175, 55, 0.3)';">
                                <svg style="width: 18px; height: 18px; fill: #1a1a1a;" viewBox="0 0 24 24">
                                    <path d="M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5Z"/>
                                </svg>
                                View Photos
                            </a>

                            <form action="{{ route('albums.destroy', $album->id) }}" 
                                  method="POST" 
                                  style="flex: 0;"
                                  onsubmit="return confirm('⚠️ Delete this album and all its photos?\n\nThis action cannot be undone!');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background: rgba(201, 42, 42, 0.15); color: #e03131; border: 2px solid rgba(201, 42, 42, 0.3); padding: 12px 16px; border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;"
                                        onmouseover="this.style.background='rgba(201, 42, 42, 0.25)'; this.style.borderColor='rgba(201, 42, 42, 0.5)'; this.style.transform='scale(1.03)';"
                                        onmouseout="this.style.background='rgba(201, 42, 42, 0.15)'; this.style.borderColor='rgba(201, 42, 42, 0.3)'; this.style.transform='scale(1)';">
                                    <svg style="width: 18px; height: 18px; fill: #e03131;" viewBox="0 0 24 24">
                                        <path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: 100px 20px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; border: 2px dashed rgba(212, 175, 55, 0.3); animation: fadeIn 0.8s ease-out;">
                <div style="width: 120px; height: 120px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.05)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                    <svg style="width: 60px; height: 60px; fill: rgba(212, 175, 55, 0.5);" viewBox="0 0 24 24">
                        <path d="M20,6H12L10,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V8C22,6.89 21.1,6 20,6Z"/>
                    </svg>
                </div>
                <h3 style="color: #d4af37; font-size: 1.8rem; font-weight: 600; margin: 0 0 15px 0;">No Albums Yet</h3>
                <p style="color: #888; font-size: 1.1rem; margin: 0 0 30px 0; max-width: 500px; margin-left: auto; margin-right: auto;">Create your first album to organize and showcase your beautiful photos in collections.</p>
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
        @endif

        <!-- Quick Stats Footer -->
        @if($albums->count() > 0)
            <div style="margin-top: 50px; text-align: center; animation: fadeIn 1s ease-out;">
                <div style="display: inline-flex; gap: 30px; background: rgba(212, 175, 55, 0.05); border: 1px solid rgba(212, 175, 55, 0.2); border-radius: 15px; padding: 20px 40px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        <p style="color: #d4af37; font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">{{ $albums->count() }}</p>
                        <p style="color: #888; font-size: 0.85rem; margin: 5px 0 0 0; text-transform: uppercase; letter-spacing: 1px;">Albums</p>
                    </div>
                    <div style="width: 1px; background: rgba(212, 175, 55, 0.2);"></div>
                    <div style="text-align: center;">
                        <p style="color: #d4af37; font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">{{ $albums->sum(function($album) { return $album->photos->count(); }) }}</p>
                        <p style="color: #888; font-size: 0.85rem; margin: 5px 0 0 0; text-transform: uppercase; letter-spacing: 1px;">Total Photos</p>
                    </div>
                </div>
            </div>
        @endif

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

@endsection