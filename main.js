/**
 * EINFACHER MOBILE MENU FIX - Vanilla JavaScript
 * Ersetze den JavaScript-Code in footer.php mit diesem
 */

console.log('🚀 Simple Mobile Menu loading...');

// Vanilla JavaScript - funktioniert IMMER
(function() {
    'use strict';
    
    let isMenuOpen = false;
    
    // CSS Injection
    function injectCSS() {
        const style = document.createElement('style');
        style.id = 'simple-mobile-fix';
        style.innerHTML = `
            /* SIMPLE MOBILE MENU FIX */
            
            /* Menu Counter entfernen */
            #primary-menu::after,
            .main-navigation #primary-menu::after {
                display: none !important;
                content: none !important;
            }
            
            @media (max-width: 768px) {
                /* Toggle Button */
                .menu-toggle {
                    display: block !important;
                    position: fixed !important;
                    top: 15px !important;
                    left: 15px !important;
                    z-index: 999999 !important;
                    background: #ff0000 !important;
                    border: 3px solid #ffff00 !important;
                    padding: 15px !important;
                    border-radius: 8px !important;
                    cursor: pointer !important;
                    min-width: 60px !important;
                    min-height: 60px !important;
                    box-shadow: 0 0 20px rgba(255,0,0,0.8) !important;
                }
                
                /* Hamburger */
                .hamburger-icon {
                    display: block !important;
                    width: 25px !important;
                    height: 3px !important;
                    background: white !important;
                    position: relative !important;
                    margin: 0 auto !important;
                }
                
                .hamburger-icon::before,
                .hamburger-icon::after {
                    content: '' !important;
                    position: absolute !important;
                    left: 0 !important;
                    width: 25px !important;
                    height: 3px !important;
                    background: white !important;
                    transition: all 0.3s ease !important;
                }
                
                .hamburger-icon::before { top: -8px !important; }
                .hamburger-icon::after { top: 8px !important; }
                
                /* Mobile Menu */
                #primary-menu {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 320px !important;
                    height: 100vh !important;
                    background: white !important;
                    z-index: 999995 !important;
                    transform: translateX(-100%) !important;
                    transition: transform 0.4s ease !important;
                    display: flex !important;
                    flex-direction: column !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    list-style: none !important;
                    overflow-y: auto !important;
                    box-shadow: 10px 0 50px rgba(0,0,0,0.5) !important;
                    border: 3px solid lime !important;
                }
                
                /* Menu Header */
                #primary-menu::before {
                    content: '🔴 VANILLA MENU' !important;
                    display: flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    height: 80px !important;
                    background: #ff0000 !important;
                    color: white !important;
                    font-weight: 700 !important;
                    font-size: 18px !important;
                }
                
                /* Menu Items */
                #primary-menu li {
                    width: 100% !important;
                    margin: 0 !important;
                }
                
                #primary-menu a {
                    display: block !important;
                    padding: 20px 25px !important;
                    color: #333 !important;
                    text-decoration: none !important;
                    font-size: 16px !important;
                    font-weight: 600 !important;
                    border-bottom: 1px solid #eee !important;
                    background: rgba(255,255,0,0.1) !important;
                    min-height: 60px !important;
                    display: flex !important;
                    align-items: center !important;
                }
                
                #primary-menu a:hover {
                    background: #4facfe !important;
                    color: white !important;
                }
                
                /* Menu geöffnet */
                #primary-menu.menu-open {
                    transform: translateX(0) !important;
                }
                
                /* Overlay */
                .mobile-menu-overlay {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 100% !important;
                    height: 100% !important;
                    background: rgba(255,0,0,0.5) !important;
                    z-index: 999990 !important;
                    opacity: 0 !important;
                    visibility: hidden !important;
                    transition: all 0.3s ease !important;
                }
                
                .mobile-menu-overlay.active {
                    opacity: 1 !important;
                    visibility: visible !important;
                }
                
                /* Body Lock */
                body.menu-locked {
                    overflow: hidden !important;
                    position: fixed !important;
                    width: 100% !important;
                }
                
                /* Hamburger Animation */
                .menu-toggle.active .hamburger-icon {
                    background: transparent !important;
                }
                
                .menu-toggle.active .hamburger-icon::before {
                    transform: rotate(45deg) !important;
                    top: 0 !important;
                }
                
                .menu-toggle.active .hamburger-icon::after {
                    transform: rotate(-45deg) !important;
                    top: 0 !important;
                }
            }
        `;
        
        document.head.appendChild(style);
        console.log('🎨 CSS injected');
    }
    
    // Create Overlay
    function createOverlay() {
        if (!document.querySelector('.mobile-menu-overlay')) {
            const overlay = document.createElement('div');
            overlay.className = 'mobile-menu-overlay';
            document.body.appendChild(overlay);
            console.log('📱 Overlay created');
            return overlay;
        }
        return document.querySelector('.mobile-menu-overlay');
    }
    
    // Toggle Menu
    function toggleMenu() {
        console.log('🔄 Toggle Menu - Current:', isMenuOpen ? 'OPEN' : 'CLOSED');
        
        const toggle = document.querySelector('.menu-toggle');
        const menu = document.querySelector('#primary-menu');
        const overlay = document.querySelector('.mobile-menu-overlay');
        const body = document.body;
        
        if (!toggle || !menu) {
            console.error('❌ Elements not found');
            return;
        }
        
        if (isMenuOpen) {
            // Close Menu
            console.log('📱 Closing menu...');
            toggle.classList.remove('active');
            menu.classList.remove('menu-open');
            overlay.classList.remove('active');
            body.classList.remove('menu-locked');
            isMenuOpen = false;
            console.log('✅ Menu closed');
        } else {
            // Open Menu
            console.log('📱 Opening menu...');
            toggle.classList.add('active');
            menu.classList.add('menu-open');
            overlay.classList.add('active');
            body.classList.add('menu-locked');
            isMenuOpen = true;
            console.log('✅ Menu opened');
        }
    }
    
    // Initialize
    function init() {
        console.log('🚀 Initializing Simple Mobile Menu...');
        
        // Inject CSS
        injectCSS();
        
        // Create overlay
        const overlay = createOverlay();
        
        // Wait for elements
        setTimeout(() => {
            const toggle = document.querySelector('.menu-toggle');
            const menu = document.querySelector('#primary-menu');
            
            console.log('📋 Elements found:', {
                toggle: !!toggle,
                menu: !!menu,
                overlay: !!overlay,
                width: window.innerWidth
            });
            
            if (toggle) {
                // Remove all existing events
                const newToggle = toggle.cloneNode(true);
                toggle.parentNode.replaceChild(newToggle, toggle);
                
                // Add click event
                newToggle.addEventListener('click', function(e) {
                    console.log('🖱️ BUTTON CLICKED!');
                    e.preventDefault();
                    e.stopPropagation();
                    toggleMenu();
                });
                
                // Add touch event
                newToggle.addEventListener('touchend', function(e) {
                    console.log('👆 BUTTON TOUCHED!');
                    e.preventDefault();
                    toggleMenu();
                });
                
                console.log('✅ Events bound to toggle');
            }
            
            // Overlay click
            if (overlay) {
                overlay.addEventListener('click', function() {
                    console.log('🖱️ Overlay clicked');
                    if (isMenuOpen) toggleMenu();
                });
            }
            
            // Menu links
            if (menu) {
                menu.addEventListener('click', function(e) {
                    if (e.target.tagName === 'A') {
                        console.log('🔗 Menu link clicked');
                        setTimeout(() => {
                            if (isMenuOpen) toggleMenu();
                        }, 200);
                    }
                });
            }
            
            // Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isMenuOpen) {
                    console.log('⌨️ Escape pressed');
                    toggleMenu();
                }
            });
            
        }, 500);
        
        console.log('✅ Simple Mobile Menu ready');
    }
    
    // Global functions
    window.toggleMobileMenu = toggleMenu;
    window.checkMenuState = function() {
        console.log('📊 Menu State:', {
            isOpen: isMenuOpen,
            width: window.innerWidth,
            isMobile: window.innerWidth <= 768
        });
    };
    
    // Initialize when ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    // Fallback
    setTimeout(init, 1000);
    
})();

console.log('🏁 Simple Mobile Menu loaded!');