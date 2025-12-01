@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 1200px; margin: 0 auto;">
        
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; animation: fadeInDown 0.6s ease-out;">
            <div>
                <h2 style="color: #d4af37; font-size: 2.5rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                    📝 Your Notes
                </h2>
                <p style="color: #b0b0b0; margin: 5px 0 0 0; font-size: 1rem;">
                    {{ $notes->count() }} {{ $notes->count() == 1 ? 'note' : 'notes' }} • Organized thoughts
                </p>
            </div>
            
            <a href="{{ route('notes.create') }}" 
               style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 14px 28px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);"
               onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
               onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                <svg style="width: 22px; height: 22px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                </svg>
                Add Note
            </a>
        </div>

        <!-- Notes List -->
        @if($notes->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 20px; animation: fadeInUp 0.6s ease-out;">
                @foreach ($notes as $note)
                    <a href="{{ route('notes.show', $note) }}" 
                       style="text-decoration: none; display: block; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 16px; padding: 28px 32px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4); transition: all 0.4s ease; border: 1px solid rgba(212, 175, 55, 0.1); position: relative; overflow: hidden;"
                       onmouseover="this.style.transform='translateX(8px)'; this.style.boxShadow='0 12px 35px rgba(212, 175, 55, 0.2)'; this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.querySelector('.note-arrow').style.transform='translateX(5px)'; this.querySelector('.note-arrow').style.opacity='1';"
                       onmouseout="this.style.transform='translateX(0)'; this.style.boxShadow='0 8px 25px rgba(0, 0, 0, 0.4)'; this.style.borderColor='rgba(212, 175, 55, 0.1)'; this.querySelector('.note-arrow').style.transform='translateX(0)'; this.querySelector('.note-arrow').style.opacity='0.5';">
                        
                        <!-- Decorative side accent -->
                        <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: linear-gradient(to bottom, #d4af37, #f4d03f); opacity: 0; transition: opacity 0.3s ease;"></div>
                        
                        <!-- Decorative corner element -->
                        <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(212, 175, 55, 0.08), transparent); border-radius: 50%; pointer-events: none;"></div>
                        
                        <div style="display: flex; align-items: start; gap: 20px; position: relative; z-index: 1;">
                            <!-- Note Icon -->
                            <div style="flex-shrink: 0; width: 48px; height: 48px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.1)); border-radius: 12px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(212, 175, 55, 0.2);">
                                <svg style="width: 26px; height: 26px; fill: #d4af37;" viewBox="0 0 24 24">
                                    <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3M12,18L14.5,16.5L17,18L16.16,15.2L18.5,13.25L15.55,13.07L14.5,10.3L13.45,13.07L10.5,13.25L12.84,15.2L12,18Z"/>
                                </svg>
                            </div>

                            <!-- Note Content -->
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; justify-content: space-between; align-items: start; gap: 15px; margin-bottom: 10px;">
                                    <h5 style="color: #d4af37; font-size: 1.4rem; font-weight: 600; margin: 0; line-height: 1.3;">
                                        {{ $note->title }}
                                    </h5>
                                    
                                    <!-- Arrow indicator -->
                                    <svg class="note-arrow" style="width: 24px; height: 24px; fill: #d4af37; flex-shrink: 0; opacity: 0.5; transition: all 0.3s ease;" viewBox="0 0 24 24">
                                        <path d="M8.59,16.58L13.17,12L8.59,7.41L10,6L16,12L10,18L8.59,16.58Z"/>
                                    </svg>
                                </div>
                                
                                <p style="color: #b0b0b0; font-size: 0.95rem; line-height: 1.6; margin: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                    {{ Str::limit($note->description, 150) }}
                                </p>

                                <!-- Metadata footer -->
                                <div style="margin-top: 15px; display: flex; gap: 20px; flex-wrap: wrap;">
                                    <span style="color: #666; font-size: 0.8rem; display: flex; align-items: center; gap: 6px;">
                                        <svg style="width: 14px; height: 14px; fill: #666;" viewBox="0 0 24 24">
                                            <path d="M19,19H5V8H19M16,1V3H8V1H6V3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,5 19,5H18V3M17,12H12V17H17V12Z"/>
                                        </svg>
                                        {{ $note->created_at->format('M d, Y') }}
                                    </span>
                                    <span style="color: #666; font-size: 0.8rem; display: flex; align-items: center; gap: 6px;">
                                        <svg style="width: 14px; height: 14px; fill: #666;" viewBox="0 0 24 24">
                                            <path d="M12,20A8,8 0 0,0 20,12A8,8 0 0,0 12,4A8,8 0 0,0 4,12A8,8 0 0,0 12,20M12,2A10,10 0 0,1 22,12A10,10 0 0,1 12,22C6.47,22 2,17.5 2,12A10,10 0 0,1 12,2M12.5,7V12.25L17,14.92L16.25,16.15L11,13V7H12.5Z"/>
                                        </svg>
                                        {{ $note->created_at->diffForHumans() }}
                                    </span>
                                    <span style="color: #666; font-size: 0.8rem; display: flex; align-items: center; gap: 6px;">
                                        <svg style="width: 14px; height: 14px; fill: #666;" viewBox="0 0 24 24">
                                            <path d="M14.6,16.6L19.2,12L14.6,7.4L16,6L22,12L16,18L14.6,16.6M9.4,16.6L4.8,12L9.4,7.4L8,6L2,12L8,18L9.4,16.6Z"/>
                                        </svg>
                                        {{ str_word_count($note->description) }} words
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination Info (if needed) -->
            <div style="margin-top: 40px; text-align: center;">
                <div style="display: inline-block; background: rgba(212, 175, 55, 0.05); border: 1px solid rgba(212, 175, 55, 0.2); border-radius: 12px; padding: 15px 30px;">
                    <p style="color: #888; font-size: 0.9rem; margin: 0;">
                        Showing {{ $notes->count() }} of {{ $notes->count() }} notes
                    </p>
                </div>
            </div>

        @else
            <!-- Empty State -->
            <div style="text-align: center; padding: 100px 20px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; border: 2px dashed rgba(212, 175, 55, 0.3); animation: fadeIn 0.8s ease-out;">
                <div style="width: 120px; height: 120px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.05)); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px;">
                    <svg style="width: 60px; height: 60px; fill: rgba(212, 175, 55, 0.5);" viewBox="0 0 24 24">
                        <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3M12,18L14.5,16.5L17,18L16.16,15.2L18.5,13.25L15.55,13.07L14.5,10.3L13.45,13.07L10.5,13.25L12.84,15.2L12,18Z"/>
                    </svg>
                </div>
                <h3 style="color: #d4af37; font-size: 1.8rem; font-weight: 600; margin: 0 0 15px 0;">No Notes Yet</h3>
                <p style="color: #888; font-size: 1.1rem; margin: 0 0 30px 0; max-width: 500px; margin-left: auto; margin-right: auto;">Start capturing your thoughts, ideas, and reminders by creating your first note.</p>
                <a href="{{ route('notes.create') }}" 
                   style="display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 15px 35px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);"
                   onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 30px rgba(212, 175, 55, 0.6)';"
                   onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(212, 175, 55, 0.4)';">
                    <svg style="width: 22px; height: 22px; fill: #1a1a1a;" viewBox="0 0 24 24">
                        <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                    </svg>
                    Create Your First Note
                </a>
            </div>
        @endif

        <!-- Quick Tips -->
        @if($notes->count() > 0)
            <div style="margin-top: 50px; background: rgba(212, 175, 55, 0.05); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 15px; padding: 25px; animation: fadeIn 1s ease-out;">
                <div style="display: flex; gap: 20px; align-items: start; flex-wrap: wrap;">
                    <div style="flex-shrink: 0;">
                        <svg style="width: 40px; height: 40px; fill: rgba(212, 175, 55, 0.6);" viewBox="0 0 24 24">
                            <path d="M12,2L15.09,8.26L22,9.27L17,14.14L18.18,21.02L12,17.77L5.82,21.02L7,14.14L2,9.27L8.91,8.26L12,2Z"/>
                        </svg>
                    </div>
                    <div style="flex: 1; min-width: 250px;">
                        <h4 style="color: #d4af37; font-size: 1.1rem; font-weight: 600; margin: 0 0 10px 0;">Quick Tip</h4>
                        <p style="color: #b0b0b0; font-size: 0.9rem; line-height: 1.6; margin: 0;">
                            Click on any note to view its full content, edit details, or delete it. Keep your notes organized and easily accessible!
                        </p>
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

    /* Hover effect for side accent */
    a:hover > div:first-child {
        opacity: 1 !important;
    }
</style>

@endsection