<nav style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 15px 30px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5); border-bottom: 1px solid rgba(212, 175, 55, 0.2); position: sticky; top: 0; z-index: 1000; backdrop-filter: blur(10px);">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        
        <!-- Logo/Brand -->
        <a href="{{ route('dashboard') }}" 
           style="text-decoration: none; display: flex; align-items: center; gap: 12px; transition: transform 0.3s ease;"
           onmouseover="this.style.transform='scale(1.05)';"
           onmouseout="this.style.transform='scale(1)';">
            <div style="width: 45px; height: 45px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);">
                <svg style="width: 26px; height: 26px; fill: #1a1a1a;" viewBox="0 0 24 24">
                    <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                </svg>
            </div>
            <span style="color: #d4af37; font-size: 1.5rem; font-weight: 700; letter-spacing: 0.5px; text-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);">
                NotesGallery
            </span>
        </a>

        <!-- Mobile Menu Toggle -->
        <button id="mobileMenuToggle" 
                onclick="toggleMobileMenu()"
                style="display: none; background: rgba(212, 175, 55, 0.15); border: 2px solid rgba(212, 175, 55, 0.3); border-radius: 10px; padding: 10px; cursor: pointer; transition: all 0.3s ease;"
                onmouseover="this.style.background='rgba(212, 175, 55, 0.25)'; this.style.borderColor='rgba(212, 175, 55, 0.5)';"
                onmouseout="this.style.background='rgba(212, 175, 55, 0.15)'; this.style.borderColor='rgba(212, 175, 55, 0.3)';">
            <svg style="width: 24px; height: 24px; fill: #d4af37;" viewBox="0 0 24 24">
                <path d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z"/>
            </svg>
        </button>

        <!-- Navigation Links -->
        <div id="navMenu" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <ul style="display: flex; align-items: center; gap: 8px; margin: 0; padding: 0; list-style: none; flex-wrap: wrap;">
                @auth
                    <li>
                        <a href="{{ route('notes.index') }}" 
                           style="display: flex; align-items: center; gap: 8px; color: #e0e0e0; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(212, 175, 55, 0.05);"
                           onmouseover="this.style.background='rgba(212, 175, 55, 0.15)'; this.style.color='#d4af37'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.color='#e0e0e0'; this.style.transform='translateY(0)';">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24">
                                <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3Z"/>
                            </svg>
                            Notes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('photos.index') }}" 
                           style="display: flex; align-items: center; gap: 8px; color: #e0e0e0; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(212, 175, 55, 0.05);"
                           onmouseover="this.style.background='rgba(212, 175, 55, 0.15)'; this.style.color='#d4af37'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.color='#e0e0e0'; this.style.transform='translateY(0)';">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24">
                                <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
                            </svg>
                            Photos
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}" 
                           style="display: flex; align-items: center; gap: 8px; color: #e0e0e0; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(212, 175, 55, 0.05);"
                           onmouseover="this.style.background='rgba(212, 175, 55, 0.15)'; this.style.color='#d4af37'; this.style.transform='translateY(-2px)';"
                           onmouseout="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.color='#e0e0e0'; this.style.transform='translateY(0)';">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24">
                                <path d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z"/>
                            </svg>
                            Profile
                        </a>
                    </li>
                    <li style="margin-left: 8px;">
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit"
                                    style="display: flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #c92a2a, #e03131); color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(201, 42, 42, 0.3);"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 18px rgba(201, 42, 42, 0.5)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(201, 42, 42, 0.3)';">
                                <svg style="width: 18px; height: 18px; fill: white;" viewBox="0 0 24 24">
                                    <path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </li>
                @endauth

                @guest
                    <li>
                        <a href="{{ route('login') }}" 
                           style="display: flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; text-decoration: none; padding: 10px 24px; border-radius: 10px; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);"
                           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(212, 175, 55, 0.6)';"
                           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(212, 175, 55, 0.4)';">
                            <svg style="width: 18px; height: 18px; fill: #1a1a1a;" viewBox="0 0 24 24">
                                <path d="M10,17V14H3V10H10V7L15,12L10,17M10,2H19A2,2 0 0,1 21,4V20A2,2 0 0,1 19,22H10A2,2 0 0,1 8,20V18H10V20H19V4H10V6H8V4A2,2 0 0,1 10,2Z"/>
                            </svg>
                            Login
                        </a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        #mobileMenuToggle {
            display: block !important;
        }
        
        #navMenu {
            display: none;
            width: 100%;
            margin-top: 20px;
        }
        
        #navMenu.active {
            display: flex !important;
        }
        
        #navMenu ul {
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }
        
        #navMenu ul li {
            width: 100%;
        }
        
        #navMenu ul li a,
        #navMenu ul li form button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('navMenu');
        menu.classList.toggle('active');
    }
</script>