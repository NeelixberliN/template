<?php
/**
 * The template for displaying the footer
 * @package NeelixberliN
 * @version 2.8.0 (Final Version)
 */
?>
    </div><!-- #content -->

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="site-info">
            <div class="container">
                <div class="site-info-inner">
                    <div class="footer-copyright">&copy; <?php echo date('Y'); ?> <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>.</div>
                    <?php if (has_nav_menu('footer')) : ?>
                        <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer Menu', 'neelixberliN'); ?>">
                            <?php wp_nav_menu(array('theme_location' => 'footer', 'menu_class' => 'footer-menu', 'depth' => 1)); ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<div class="mobile-menu-overlay"></div>

<a href="#top" id="back-to-top" class="back-to-top-button" aria-label="<?php esc_attr_e('Nach oben scrollen', 'neelixberliN'); ?>">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24"><path d="M12 4l8 8h-6v8h-4v-8H4l8-8z"/></svg>
</a>

<script>
/**
 * GLASSMORPHISM MOBILE MENU - FINALE VERSION
 */

console.log('🚀 Glassmorphism Mobile Menu loading...');

// Vanilla JavaScript - funktioniert IMMER
(function() {
    'use strict';
    
    let isMenuOpen = false;
    
    // CSS Injection
    function injectCSS() {
        const style = document.createElement('style');
        style.id = 'glassmorphism-mobile-fix';
        style.innerHTML = `
            /* GLASSMORPHISM MOBILE MENU - FINALE VERSION */

            /* Menu Counter entfernen */
            #primary-menu::after,
            .main-navigation #primary-menu::after {
                display: none !important;
                content: none !important;
            }

            @media (max-width: 768px) {
                /* GLASSMORPHISM TOGGLE BUTTON */
                .menu-toggle {
                    display: flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    position: fixed !important;
                    top: 20px !important;
                    left: 20px !important;
                    z-index: 999999 !important;
                    width: 55px !important;
                    height: 55px !important;
                    background: rgba(79, 172, 254, 0.2) !important;
                    backdrop-filter: blur(15px) !important;
                    -webkit-backdrop-filter: blur(15px) !important;
                    border: 1px solid rgba(255, 255, 255, 0.3) !important;
                    border-radius: 15px !important;
                    cursor: pointer !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    outline: none !important;
                    box-shadow: 0 8px 32px rgba(79, 172, 254, 0.3) !important;
                    transition: all 0.3s ease !important;
                }
                
                .menu-toggle:hover,
                .menu-toggle:focus {
                    background: rgba(79, 172, 254, 0.3) !important;
                    transform: scale(1.05) !important;
                    box-shadow: 0 12px 40px rgba(79, 172, 254, 0.4) !important;
                }
                
                /* GLASSMORPHISM HAMBURGER ICON */
                .hamburger-icon {
                    display: block !important;
                    width: 22px !important;
                    height: 2px !important;
                    background: rgba(255, 255, 255, 0.9) !important;
                    position: relative !important;
                    margin: 0 auto !important;
                    border-radius: 2px !important;
                    transition: all 0.3s ease !important;
                }
                
                .hamburger-icon::before,
                .hamburger-icon::after {
                    content: '' !important;
                    position: absolute !important;
                    left: 0 !important;
                    width: 22px !important;
                    height: 2px !important;
                    background: rgba(255, 255, 255, 0.9) !important;
                    border-radius: 2px !important;
                    transition: all 0.3s ease !important;
                }
                
                .hamburger-icon::before { top: -7px !important; }
                .hamburger-icon::after { top: 7px !important; }
                
                /* GLASSMORPHISM MOBILE MENU PANEL */
                #primary-menu {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 320px !important;
                    max-width: 85vw !important;
                    height: 100vh !important;
                    background: rgba(255, 255, 255, 0.1) !important;
                    backdrop-filter: blur(20px) !important;
                    -webkit-backdrop-filter: blur(20px) !important;
                    border-right: 1px solid rgba(255, 255, 255, 0.2) !important;
                    z-index: 999995 !important;
                    transform: translateX(-100%) !important;
                    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
                    display: flex !important;
                    flex-direction: column !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    list-style: none !important;
                    overflow-y: auto !important;
                    box-shadow: 5px 0 50px rgba(0, 0, 0, 0.15) !important;
                }
                
                /* GLASSMORPHISM MENU HEADER */
                #primary-menu::before {
                    content: '✨ NeelixberliN Navigation' !important;
                    display: flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    height: 80px !important;
                    background: linear-gradient(135deg, 
                        rgba(79, 172, 254, 0.8) 0%, 
                        rgba(0, 242, 254, 0.7) 50%, 
                        rgba(255, 107, 107, 0.6) 100%) !important;
                    backdrop-filter: blur(10px) !important;
                    -webkit-backdrop-filter: blur(10px) !important;
                    color: white !important;
                    font-weight: 700 !important;
                    font-size: 16px !important;
                    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
                }
                
                /* GLASSMORPHISM MENU ITEMS */
                #primary-menu li {
                    width: 100% !important;
                    margin: 0 !important;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
                }
                
                #primary-menu a {
                    display: flex !important;
                    align-items: center !important;
                    width: 100% !important;
                    padding: 18px 25px !important;
                    color: rgba(255, 255, 255, 0.9) !important;
                    text-decoration: none !important;
                    font-size: 15px !important;
                    font-weight: 600 !important;
                    background: transparent !important;
                    backdrop-filter: blur(5px) !important;
                    -webkit-backdrop-filter: blur(5px) !important;
                    min-height: 60px !important;
                    box-sizing: border-box !important;
                    transition: all 0.3s ease !important;
                    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
                    position: relative !important;
                    z-index: 999996 !important;
                    cursor: pointer !important;
                    touch-action: manipulation !important;
                    -webkit-tap-highlight-color: rgba(79, 172, 254, 0.2) !important;
                }
                
                #primary-menu a::before {
                    content: '→' !important;
                    margin-right: 10px !important;
                    opacity: 0 !important;
                    transform: translateX(-10px) !important;
                    transition: all 0.3s ease !important;
                }
                
                #primary-menu a:hover,
                #primary-menu a:focus,
                #primary-menu a:active {
                    background: rgba(79, 172, 254, 0.3) !important;
                    backdrop-filter: blur(15px) !important;
                    -webkit-backdrop-filter: blur(15px) !important;
                    color: white !important;
                    padding-left: 35px !important;
                    box-shadow: inset 0 0 20px rgba(79, 172, 254, 0.2) !important;
                }
                
                #primary-menu a:hover::before,
                #primary-menu a:focus::before {
                    opacity: 1 !important;
                    transform: translateX(0) !important;
                }
                
                /* Current Menu Item - Glassmorphism */
                #primary-menu .current-menu-item > a,
                #primary-menu .current_page_item > a {
                    background: rgba(79, 172, 254, 0.4) !important;
                    backdrop-filter: blur(15px) !important;
                    -webkit-backdrop-filter: blur(15px) !important;
                    color: white !important;
                    border-left: 3px solid rgba(255, 255, 255, 0.8) !important;
                    font-weight: 700 !important;
                    box-shadow: inset 0 0 25px rgba(79, 172, 254, 0.3) !important;
                }
                
                #primary-menu .current-menu-item > a::before,
                #primary-menu .current_page_item > a::before {
                    content: '●' !important;
                    opacity: 1 !important;
                    transform: translateX(0) !important;
                }
                
                /* Menu geöffnet */
                #primary-menu.menu-open {
                    transform: translateX(0) !important;
                }
                
                /* GLASSMORPHISM OVERLAY */
                .mobile-menu-overlay {
                    position: fixed !important;
                    top: 0 !important;
                    left: 0 !important;
                    width: 100% !important;
                    height: 100% !important;
                    background: rgba(0, 0, 0, 0.3) !important;
                    backdrop-filter: blur(5px) !important;
                    -webkit-backdrop-filter: blur(5px) !important;
                    z-index: 999990 !important;
                    opacity: 0 !important;
                    visibility: hidden !important;
                    transition: all 0.4s ease !important;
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
                
                /* GLASSMORPHISM HAMBURGER ANIMATION */
                .menu-toggle.active {
                    background: rgba(255, 107, 107, 0.3) !important;
                    box-shadow: 0 12px 40px rgba(255, 107, 107, 0.4) !important;
                }
                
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
        console.log('✨ Glassmorphism CSS injected');
    }
    
    // Create Overlay
    function createOverlay() {
        if (!document.querySelector('.mobile-menu-overlay')) {
            const overlay = document.createElement('div');
            overlay.className = 'mobile-menu-overlay';
            document.body.appendChild(overlay);
            console.log('📱 Glassmorphism Overlay created');
            return overlay;
        }
        return document.querySelector('.mobile-menu-overlay');
    }
    
    // Toggle Menu
    function toggleMenu() {
        console.log('🔄 Toggle Glassmorphism Menu - Current:', isMenuOpen ? 'OPEN' : 'CLOSED');
        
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
            console.log('📱 Closing glassmorphism menu...');
            toggle.classList.remove('active');
            menu.classList.remove('menu-open');
            overlay.classList.remove('active');
            body.classList.remove('menu-locked');
            isMenuOpen = false;
            console.log('✅ Glassmorphism menu closed');
        } else {
            // Open Menu
            console.log('📱 Opening glassmorphism menu...');
            toggle.classList.add('active');
            menu.classList.add('menu-open');
            overlay.classList.add('active');
            body.classList.add('menu-locked');
            isMenuOpen = true;
            console.log('✅ Glassmorphism menu opened');
        }
    }
    
    // Initialize
    function init() {
        console.log('🚀 Initializing Glassmorphism Mobile Menu...');
        
        // Inject CSS
        injectCSS();
        
        // Create overlay
        const overlay = createOverlay();
        
        // Wait for elements
        setTimeout(() => {
            const toggle = document.querySelector('.menu-toggle');
            const menu = document.querySelector('#primary-menu');
            
            console.log('📋 Glassmorphism Elements found:', {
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
                    console.log('✨ GLASSMORPHISM BUTTON CLICKED!');
                    e.preventDefault();
                    e.stopPropagation();
                    toggleMenu();
                });
                
                // Add touch event
                newToggle.addEventListener('touchend', function(e) {
                    console.log('👆 GLASSMORPHISM BUTTON TOUCHED!');
                    e.preventDefault();
                    toggleMenu();
                });
                
                console.log('✅ Events bound to glassmorphism toggle');
            }
            
            // Overlay click
            if (overlay) {
                overlay.addEventListener('click', function() {
                    console.log('🖱️ Glassmorphism overlay clicked');
                    if (isMenuOpen) toggleMenu();
                });
            }
            
            // Menu links
            if (menu) {
                menu.addEventListener('click', function(e) {
                    if (e.target.tagName === 'A') {
                        console.log('🔗 Glassmorphism menu link clicked');
                        setTimeout(() => {
                            if (isMenuOpen) toggleMenu();
                        }, 200);
                    }
                });
            }
            
            // Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isMenuOpen) {
                    console.log('⌨️ Escape pressed - closing glassmorphism menu');
                    toggleMenu();
                }
            });
            
        }, 500);
        
        console.log('✅ Glassmorphism Mobile Menu ready');
    }
    
    // Global functions
    window.toggleMobileMenu = toggleMenu;
    window.checkMenuState = function() {
        console.log('📊 Glassmorphism Menu State:', {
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

console.log('🏁 Glassmorphism Mobile Menu loaded!');
</script>

<?php wp_footer(); ?>
</body>
</html>