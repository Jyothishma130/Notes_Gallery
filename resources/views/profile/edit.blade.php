@extends('layouts.app')

@section('content')
<div style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); min-height: 100vh; padding: 40px 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div style="max-width: 700px; margin: 0 auto;">
        
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 40px; animation: fadeInDown 0.6s ease-out;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 90px; height: 90px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 50%; margin-bottom: 20px; box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4); position: relative;">
                <!-- Profile Avatar -->
                <div style="width: 80px; height: 80px; background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid #1a1a1a;">
                    <svg style="width: 45px; height: 45px; fill: #d4af37;" viewBox="0 0 24 24">
                        <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                    </svg>
                </div>
                <!-- Online badge -->
                <div style="position: absolute; bottom: 8px; right: 8px; width: 18px; height: 18px; background: #51cf66; border: 3px solid #1a1a1a; border-radius: 50%;"></div>
            </div>
            <h2 style="color: #d4af37; font-size: 2.2rem; font-weight: 700; margin: 0; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                Edit Profile
            </h2>
            <p style="color: #b0b0b0; margin: 10px 0 0 0; font-size: 1rem;">Update your account information</p>
        </div>

        <!-- Form Container -->
        <div style="background: linear-gradient(145deg, #2a2a2a, #1f1f1f); border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.1); animation: fadeInUp 0.6s ease-out; position: relative; overflow: hidden;">
            
            <!-- Decorative elements -->
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: radial-gradient(circle, rgba(212, 175, 55, 0.1), transparent); border-radius: 50%; pointer-events: none;"></div>
            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(212, 175, 55, 0.08), transparent); border-radius: 50%; pointer-events: none;"></div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <!-- Current User Info Display -->
                <div style="background: rgba(212, 175, 55, 0.05); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 12px; padding: 20px; margin-bottom: 30px; position: relative; z-index: 1;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(212, 175, 55, 0.1)); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(212, 175, 55, 0.3);">
                            <span style="color: #d4af37; font-size: 1.5rem; font-weight: 700;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <p style="color: #d4af37; font-size: 1.1rem; font-weight: 600; margin: 0;">{{ $user->name }}</p>
                            <p style="color: #888; font-size: 0.85rem; margin: 5px 0 0 0;">Member since {{ $user->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Name Input -->
                <div style="margin-bottom: 30px; position: relative; z-index: 1;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                        </svg>
                        Full Name
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    
                    <div style="position: relative;">
                        <input type="text" 
                               name="name" 
                               value="{{ $user->name }}"
                               placeholder="Enter your full name..."
                               required
                               style="width: 100%; padding: 16px 20px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 12px; color: #e0e0e0; font-size: 1.05rem; outline: none; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)'; document.querySelector('.name-icon').style.fill='#d4af37'; document.querySelector('.name-icon').style.transform='scale(1.1)';"
                               onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none'; document.querySelector('.name-icon').style.fill='rgba(212, 175, 55, 0.5)'; document.querySelector('.name-icon').style.transform='scale(1)';">
                        
                        <!-- Input Icon -->
                        <svg class="name-icon" style="width: 22px; height: 22px; fill: rgba(212, 175, 55, 0.5); position: absolute; right: 18px; top: 50%; transform: translateY(-50%); pointer-events: none; transition: all 0.3s ease;" viewBox="0 0 24 24">
                            <path d="M20.71,7.04C21.1,6.65 21.1,6 20.71,5.63L18.37,3.29C18,2.9 17.35,2.9 16.96,3.29L15.12,5.12L18.87,8.87M3,17.25V21H6.75L17.81,9.93L14.06,6.18L3,17.25Z"/>
                        </svg>
                    </div>
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">This will be displayed across the app</p>
                </div>

                <!-- Email Input -->
                <div style="margin-bottom: 30px; position: relative; z-index: 1;">
                    <label style="display: flex; align-items: center; gap: 8px; color: #d4af37; font-weight: 600; font-size: 0.95rem; margin-bottom: 12px;">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/>
                        </svg>
                        Email Address
                        <span style="color: #c92a2a; font-size: 1.1rem;">*</span>
                    </label>
                    
                    <div style="position: relative;">
                        <input type="email" 
                               name="email" 
                               value="{{ $user->email }}"
                               placeholder="your.email@example.com"
                               required
                               style="width: 100%; padding: 16px 20px; background: #1a1a1a; border: 2px solid rgba(212, 175, 55, 0.2); border-radius: 12px; color: #e0e0e0; font-size: 1.05rem; outline: none; transition: all 0.3s ease;"
                               onfocus="this.style.borderColor='rgba(212, 175, 55, 0.5)'; this.style.boxShadow='0 0 0 4px rgba(212, 175, 55, 0.1)'; document.querySelector('.email-icon').style.fill='#d4af37'; document.querySelector('.email-icon').style.transform='scale(1.1)';"
                               onblur="this.style.borderColor='rgba(212, 175, 55, 0.2)'; this.style.boxShadow='none'; document.querySelector('.email-icon').style.fill='rgba(212, 175, 55, 0.5)'; document.querySelector('.email-icon').style.transform='scale(1)';">
                        
                        <!-- Input Icon -->
                        <svg class="email-icon" style="width: 22px; height: 22px; fill: rgba(212, 175, 55, 0.5); position: absolute; right: 18px; top: 50%; transform: translateY(-50%); pointer-events: none; transition: all 0.3s ease;" viewBox="0 0 24 24">
                            <path d="M12,15C12.81,15 13.5,14.7 14.11,14.11C14.7,13.5 15,12.81 15,12C15,11.19 14.7,10.5 14.11,9.89C13.5,9.3 12.81,9 12,9C11.19,9 10.5,9.3 9.89,9.89C9.3,10.5 9,11.19 9,12C9,12.81 9.3,13.5 9.89,14.11C10.5,14.7 11.19,15 12,15M12,2C14.75,2 17.1,3 19.05,4.95C21,6.9 22,9.25 22,12V13.45C22,14.45 21.65,15.3 21,16C20.3,16.67 19.5,17 18.5,17C17.3,17 16.31,16.5 15.56,15.5C14.56,16.5 13.38,17 12,17C10.63,17 9.45,16.5 8.46,15.54C7.5,14.55 7,13.38 7,12C7,10.63 7.5,9.45 8.46,8.46C9.45,7.5 10.63,7 12,7C13.38,7 14.55,7.5 15.54,8.46C16.5,9.45 17,10.63 17,12V13.45C17,13.86 17.16,14.22 17.46,14.53C17.76,14.84 18.11,15 18.5,15C18.92,15 19.27,14.84 19.57,14.53C19.87,14.22 20,13.86 20,13.45V12C20,9.81 19.23,7.93 17.65,6.35C16.07,4.77 14.19,4 12,4C9.81,4 7.93,4.77 6.35,6.35C4.77,7.93 4,9.81 4,12C4,14.19 4.77,16.07 6.35,17.65C7.93,19.23 9.81,20 12,20H17V22H12C9.25,22 6.9,21 4.95,19.05C3,17.1 2,14.75 2,12C2,9.25 3,6.9 4.95,4.95C6.9,3 9.25,2 12,2Z"/>
                        </svg>
                    </div>
                    <p style="color: #888; font-size: 0.85rem; margin: 8px 0 0 0;">We'll never share your email with anyone</p>
                </div>

                <!-- Account Stats -->
                <div style="background: rgba(212, 175, 55, 0.05); border-left: 3px solid rgba(212, 175, 55, 0.4); padding: 20px; border-radius: 10px; margin-bottom: 35px;">
                    <p style="color: #d4af37; font-size: 0.9rem; font-weight: 600; margin: 0 0 12px 0; display: flex; align-items: center; gap: 8px;">
                        <svg style="width: 18px; height: 18px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M13,9H11V7H13M13,17H11V11H13M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"/>
                        </svg>
                        Account Information
                    </p>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                        <div>
                            <p style="color: #666; font-size: 0.8rem; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 0.5px;">Status</p>
                            <p style="color: #51cf66; font-size: 0.9rem; font-weight: 600; margin: 0; display: flex; align-items: center; gap: 6px;">
                                <span style="width: 8px; height: 8px; background: #51cf66; border-radius: 50%; display: inline-block;"></span>
                                Active
                            </p>
                        </div>
                        <div>
                            <p style="color: #666; font-size: 0.8rem; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 0.5px;">Joined</p>
                            <p style="color: #b0b0b0; font-size: 0.9rem; font-weight: 600; margin: 0;">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p style="color: #666; font-size: 0.8rem; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 0.5px;">Last Updated</p>
                            <p style="color: #b0b0b0; font-size: 0.9rem; font-weight: 600; margin: 0;">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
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
                        Save Changes
                    </button>
                    
                    <a href="{{ route('dashboard') }}" 
                       style="flex: 1; min-width: 150px; background: rgba(212, 175, 55, 0.1); color: #d4af37; border: 2px solid rgba(212, 175, 55, 0.3); padding: 14px 30px; border-radius: 12px; font-weight: 600; font-size: 1rem; text-decoration: none; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 10px; text-align: center;"
                       onmouseover="this.style.background='rgba(212, 175, 55, 0.2)'; this.style.borderColor='rgba(212, 175, 55, 0.5)';"
                       onmouseout="this.style.background='rgba(212, 175, 55, 0.1)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';">
                        <svg style="width: 20px; height: 20px; fill: #d4af37;" viewBox="0 0 24 24">
                            <path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"/>
                        </svg>
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Security Notice -->
        <div style="margin-top: 30px; text-align: center; padding: 20px; background: rgba(212, 175, 55, 0.05); border-radius: 12px; border: 1px solid rgba(212, 175, 55, 0.1);">
            <p style="color: #888; font-size: 0.9rem; margin: 0;">
                🔒 <strong style="color: #d4af37;">Security:</strong> Your data is encrypted and protected. We take your privacy seriously.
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

@endsection