@extends('layouts.app')

@section('content')
    <div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        <div style="max-width: 1200px; margin: 0 auto;">
            
            <!-- Welcome Header -->
            <div style="text-align: center; margin-bottom: 50px; animation: fadeInDown 0.8s ease-out;">
                <h2 style="color: #d4af37; font-size: 2.5rem; font-weight: 700; margin-bottom: 10px; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                    Welcome Back, {{ Auth::user()->name }}!
                </h2>
                <p style="color: #b0b0b0; font-size: 1.1rem; margin: 0;">Your personal dashboard awaits</p>
            </div>

            <!-- Dashboard Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; animation: fadeInUp 0.8s ease-out;">
                
                <!-- My Notes Card -->
                <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 60px rgba(212, 175, 55, 0.3), 0 0 0 2px rgba(212, 175, 55, 0.3)';" 
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1)';">
                    
                    <!-- Decorative Corner -->
                    <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15), transparent); border-radius: 50%;"></div>
                    
                    <!-- Icon -->
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);">
                        <svg style="width: 32px; height: 32px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20M10,19L12,15H9V10L7,14H10V19Z"/>
                        </svg>
                    </div>
                    
                    <h5 style="color: #d4af37; font-size: 1.6rem; font-weight: 600; margin-bottom: 15px; letter-spacing: 0.5px;">My Notes</h5>
                    <p style="color: #b0b0b0; font-size: 1rem; line-height: 1.6; margin-bottom: 25px;">Create, view, edit, and manage your personal notes with ease.</p>
                    
                    <a href="{{ route('notes.index') }}" 
                       style="display: inline-block; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 12px 30px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);"
                       onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 7px 25px rgba(212, 175, 55, 0.5)';"
                       onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 5px 15px rgba(212, 175, 55, 0.3)';">
                        Go to Notes →
                    </a>
                </div>

                <!-- Photo Gallery Card -->
                <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); position: relative; overflow: hidden;" 
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 60px rgba(212, 175, 55, 0.3), 0 0 0 2px rgba(212, 175, 55, 0.3)';" 
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1)';">
                    
                    <!-- Decorative Corner -->
                    <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15), transparent); border-radius: 50%;"></div>
                    
                    <!-- Icon -->
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);">
                        <svg style="width: 32px; height: 32px; fill: #1a1a1a;" viewBox="0 0 24 24">
                            <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
                        </svg>
                    </div>
                    
                    <h5 style="color: #d4af37; font-size: 1.6rem; font-weight: 600; margin-bottom: 15px; letter-spacing: 0.5px;">Photo Gallery</h5>
                    <p style="color: #b0b0b0; font-size: 1rem; line-height: 1.6; margin-bottom: 25px;">Upload and manage your photo collection in one beautiful place.</p>
                    
                    <a href="{{ route('photos.index') }}" 
                       style="display: inline-block; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 12px 30px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);"
                       onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 7px 25px rgba(212, 175, 55, 0.5)';"
                       onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 5px 15px rgba(212, 175, 55, 0.3)';">
                        Go to Gallery →
                    </a>
                </div>

            </div>

            <!-- Stats Section (Optional Enhancement) -->
            <div style="margin-top: 50px; text-align: center; animation: fadeIn 1s ease-out;">
                <div style="display: inline-block; background: rgba(212, 175, 55, 0.1); border: 1px solid rgba(212, 175, 55, 0.3); border-radius: 15px; padding: 20px 40px;">
                    <p style="color: #b0b0b0; margin: 0; font-size: 0.9rem;">
                        Last login: <span style="color: #d4af37; font-weight: 600;">{{ now()->format('M d, Y - H:i') }}</span>
                    </p>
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

@endsection