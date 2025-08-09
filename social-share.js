/**
 * NeelixberliN Social Share Functionality
 * 
 * @package NeelixberliN
 * @version 1.0.0
 */

(function($) {
    'use strict';
    
    const NeelixSocial = {
        
        /**
         * Initialize Social Share Functions
         */
        init() {
            this.bindEvents();
            this.setupLazyLoading();
        },
        
        /**
         * Bind Click Events
         */
        bindEvents() {
            $(document).on('click', '.neelixberlin-social-btn', this.handleShare.bind(this));
        },
        
        /**
         * Get Post Data for Sharing
         */
        getPostData() {
            const metaDescription = $('meta[name="description"]').attr('content') || 
                                  $('meta[property="og:description"]').attr('content') || 
                                  'Digitale Suchtberatung von NeelixberliN';
            
            return {
                url: encodeURIComponent(window.location.href),
                title: encodeURIComponent(document.title),
                description: encodeURIComponent(metaDescription),
                hashtags: encodeURIComponent('NeelixberliN,Suchtberatung,DigitalDetox')
            };
        },
        
        /**
         * Handle Share Button Clicks
         */
        handleShare(e) {
            e.preventDefault();
            
            const $button = $(e.currentTarget);
            const platform = $button.data('platform');
            const data = this.getPostData();
            
            // Track Analytics (if available)
            this.trackShare(platform);
            
            switch(platform) {
                case 'facebook':
                    this.shareFacebook(data, $button);
                    break;
                case 'twitter':
                    this.shareTwitter(data, $button);
                    break;
                case 'linkedin':
                    this.shareLinkedIn(data, $button);
                    break;
                case 'whatsapp':
                    this.shareWhatsApp(data, $button);
                    break;
                case 'telegram':
                    this.shareTelegram(data, $button);
                    break;
                case 'email':
                    this.shareEmail(data, $button);
                    break;
                case 'copy':
                    this.copyToClipboard($button);
                    break;
                default:
                    console.warn('Unknown share platform:', platform);
            }
        },
        
        /**
         * Facebook Share
         */
        shareFacebook(data, $button) {
            const url = `https://www.facebook.com/sharer/sharer.php?u=${data.url}`;
            this.openShareWindow(url, 'Facebook');
            this.animateButton($button, 'facebook');
        },
        
        /**
         * Twitter Share
         */
        shareTwitter(data, $button) {
            const url = `https://twitter.com/intent/tweet?url=${data.url}&text=${data.title}&via=neelixberlin&hashtags=${data.hashtags}`;
            this.openShareWindow(url, 'Twitter');
            this.animateButton($button, 'twitter');
        },
        
        /**
         * LinkedIn Share
         */
        shareLinkedIn(data, $button) {
            const url = `https://www.linkedin.com/sharing/share-offsite/?url=${data.url}`;
            this.openShareWindow(url, 'LinkedIn');
            this.animateButton($button, 'linkedin');
        },
        
        /**
         * WhatsApp Share
         */
        shareWhatsApp(data, $button) {
            const text = `${decodeURIComponent(data.title)} - ${decodeURIComponent(data.url)}`;
            const url = `https://wa.me/?text=${encodeURIComponent(text)}`;
            
            if (this.isMobile()) {
                window.location.href = url;
            } else {
                this.openShareWindow(url, 'WhatsApp');
            }
            this.animateButton($button, 'whatsapp');
        },
        
        /**
         * Telegram Share
         */
        shareTelegram(data, $button) {
            const url = `https://t.me/share/url?url=${data.url}&text=${data.title}`;
            this.openShareWindow(url, 'Telegram');
            this.animateButton($button, 'telegram');
        },
        
        /**
         * Email Share
         */
        shareEmail(data, $button) {
            const subject = decodeURIComponent(data.title);
            const body = `Ich habe diesen interessanten Artikel gefunden:\n\n${subject}\n\n${decodeURIComponent(data.url)}\n\nViele Grüße`;
            const mailtoUrl = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            
            window.location.href = mailtoUrl;
            this.animateButton($button, 'email');
        },
        
        /**
         * Copy Link to Clipboard
         */
        async copyToClipboard($button) {
            const url = window.location.href;
            const originalContent = $button.html();
            
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                } else {
                    // Fallback für ältere Browser
                    const textArea = $('<textarea>').val(url).css({
                        position: 'fixed',
                        left: '-999999px',
                        top: '-999999px'
                    }).appendTo('body');
                    textArea[0].focus();
                    textArea[0].select();
                    document.execCommand('copy');
                    textArea.remove();
                }
                
                this.showCopyFeedback($button, originalContent, true);
                this.animateButton($button, 'copy-success');
                
            } catch (err) {
                console.warn('Copy failed:', err);
                this.showCopyFeedback($button, originalContent, false);
            }
        },
        
        /**
         * Show Copy Feedback
         */
        showCopyFeedback($button, originalContent, success) {
            const strings = neelixberlin_ajax.strings;
            
            if (success) {
                $button.addClass('copy-success')
                       .html('<span aria-hidden="true">✅</span><span>' + strings.copied + '</span>')
                       .attr('aria-label', strings.copied);
            } else {
                $button.html('<span aria-hidden="true">❌</span><span>' + strings.copy_failed + '</span>')
                       .attr('aria-label', strings.copy_failed);
            }
            
            setTimeout(() => {
                $button.removeClass('copy-success')
                       .html(originalContent)
                       .attr('aria-label', 'Link kopieren');
            }, 2000);
        },
        
        /**
         * Open Share Window
         */
        openShareWindow(url, platform) {
            const width = 600;
            const height = 400;
            const left = (window.innerWidth - width) / 2;
            const top = (window.innerHeight - height) / 2;
            
            window.open(
                url,
                `share_${platform}`,
                `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes,toolbar=no,menubar=no,location=no,directories=no,status=no`
            );
        },
        
        /**
         * Button Animation
         */
        animateButton($button, type) {
            $button.addClass('sharing');
            
            setTimeout(() => {
                $button.removeClass('sharing');
            }, 300);
        },
        
        /**
         * Check if Mobile Device
         */
        isMobile() {
            return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        },
        
        /**
         * Track Share Analytics
         */
        trackShare(platform) {
            // Google Analytics 4
            if (typeof gtag !== 'undefined') {
                gtag('event', 'share', {
                    method: platform,
                    content_type: 'article',
                    item_id: window.location.pathname
                });
            }
            
            // Facebook Pixel
            if (typeof fbq !== 'undefined') {
                fbq('track', 'Share', {
                    content_name: document.title,
                    content_category: 'Article'
                });
            }
            
            // Custom Analytics
            if (typeof neelixberlin_analytics !== 'undefined') {
                neelixberlin_analytics.track('social_share', {
                    platform: platform,
                    url: window.location.href,
                    title: document.title
                });
            }
        },
        
        /**
         * Setup Lazy Loading for Social Buttons
         */
        setupLazyLoading() {
            const $socialContainer = $('.neelixberlin-social-share');
            
            if ($socialContainer.length && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            $(entry.target).addClass('visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '50px'
                });
                
                $socialContainer.each(function() {
                    observer.observe(this);
                });
            } else {
                // Fallback ohne Intersection Observer
                $socialContainer.addClass('visible');
            }
        },
        
        /**
         * Preload Share Windows
         */
        preloadShareWindows() {
            // DNS Prefetch für Share-Domains
            const domains = [
                'www.facebook.com',
                'twitter.com',
                'www.linkedin.com',
                'wa.me',
                't.me'
            ];
            
            domains.forEach(domain => {
                $('<link>').attr({
                    rel: 'dns-prefetch',
                    href: '//' + domain
                }).appendTo('head');
            });
        }
    };
    
    /**
     * Additional Social Features
     */
    const SocialExtensions = {
        
        /**
         * Add Social Meta Tags
         */
        addMetaTags() {
            if (!$('meta[property="og:title"]').length) {
                $('<meta>').attr({
                    property: 'og:title',
                    content: document.title
                }).appendTo('head');
            }
            
            if (!$('meta[property="og:url"]').length) {
                $('<meta>').attr({
                    property: 'og:url',
                    content: window.location.href
                }).appendTo('head');
            }
            
            if (!$('meta[name="twitter:card"]').length) {
                $('<meta>').attr({
                    name: 'twitter:card',
                    content: 'summary_large_image'
                }).appendTo('head');
            }
        },
        
        /**
         * Social Share Counter (optional)
         */
        loadShareCounts() {
            if (typeof neelixberlin_ajax === 'undefined' || !neelixberlin_ajax.load_share_counts) {
                return;
            }
            
            $.ajax({
                url: neelixberlin_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_share_counts',
                    url: window.location.href,
                    nonce: neelixberlin_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.neelixberlin-social-btn').each(function() {
                            const $btn = $(this);
                            const platform = $btn.data('platform');
                            const count = response.data[platform];
                            
                            if (count && count > 0) {
                                $btn.append(`<span class="share-count">${count}</span>`);
                            }
                        });
                    }
                }
            });
        }
    };
    
    /**
     * Mobile Optimizations
     */
    const MobileOptimizations = {
        
        /**
         * Initialize Mobile Features
         */
        init() {
            if (NeelixSocial.isMobile()) {
                this.optimizeForMobile();
                this.setupTouchEvents();
            }
        },
        
        /**
         * Mobile-specific Optimizations
         */
        optimizeForMobile() {
            // Größere Touch-Targets
            $('.neelixberlin-social-btn').css({
                'min-height': '48px',
                'min-width': '48px'
            });
            
            // Native Share API verwenden (falls verfügbar)
            if (navigator.share) {
                this.setupNativeShare();
            }
        },
        
        /**
         * Setup Native Share API
         */
        setupNativeShare() {
            const $nativeShareBtn = $(`
                <a href="#" class="neelixberlin-social-btn native-share" data-platform="native">
                    <span aria-hidden="true">📤</span>
                    <span>Teilen</span>
                </a>
            `);
            
            $('.neelixberlin-social-buttons').prepend($nativeShareBtn);
            
            $nativeShareBtn.on('click', (e) => {
                e.preventDefault();
                
                if (navigator.share) {
                    navigator.share({
                        title: document.title,
                        text: $('meta[name="description"]').attr('content') || '',
                        url: window.location.href
                    }).catch(err => console.log('Share failed:', err));
                }
            });
        },
        
        /**
         * Setup Touch Events
         */
        setupTouchEvents() {
            $('.neelixberlin-social-btn').on('touchstart', function() {
                $(this).addClass('touch-active');
            }).on('touchend touchcancel', function() {
                $(this).removeClass('touch-active');
            });
        }
    };
    
    /**
     * Accessibility Improvements
     */
    const AccessibilityFeatures = {
        
        /**
         * Initialize Accessibility Features
         */
        init() {
            this.setupKeyboardNavigation();
            this.setupScreenReaderSupport();
            this.setupFocusManagement();
        },
        
        /**
         * Keyboard Navigation
         */
        setupKeyboardNavigation() {
            $('.neelixberlin-social-btn').on('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(this).trigger('click');
                }
            });
        },
        
        /**
         * Screen Reader Support
         */
        setupScreenReaderSupport() {
            $('.neelixberlin-social-share').attr({
                'role': 'region',
                'aria-label': 'Social Media Share Buttons'
            });
            
            $('.neelixberlin-social-buttons').attr({
                'role': 'group',
                'aria-label': 'Social Media Platforms'
            });
        },
        
        /**
         * Focus Management
         */
        setupFocusManagement() {
            $('.neelixberlin-social-btn').on('focus', function() {
                $(this).closest('.neelixberlin-social-share').addClass('has-focus');
            }).on('blur', function() {
                if (!$(this).closest('.neelixberlin-social-share').find(':focus').length) {
                    $(this).closest('.neelixberlin-social-share').removeClass('has-focus');
                }
            });
        }
    };
    
    /**
     * Performance Monitor
     */
    const PerformanceMonitor = {
        
        /**
         * Monitor Performance
         */
        init() {
            this.trackLoadTime();
            this.trackInteractions();
        },
        
        /**
         * Track Load Time
         */
        trackLoadTime() {
            $(window).on('load', () => {
                const loadTime = performance.now();
                
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'timing_complete', {
                        name: 'social_buttons_load',
                        value: Math.round(loadTime)
                    });
                }
            });
        },
        
        /**
         * Track User Interactions
         */
        trackInteractions() {
            let interactionCount = 0;
            
            $('.neelixberlin-social-btn').on('click', () => {
                interactionCount++;
                
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'social_engagement', {
                        engagement_time_msec: performance.now(),
                        interaction_count: interactionCount
                    });
                }
            });
        }
    };
    
    /**
     * Initialize Everything
     */
    $(document).ready(function() {
        NeelixSocial.init();
        SocialExtensions.addMetaTags();
        MobileOptimizations.init();
        AccessibilityFeatures.init();
        PerformanceMonitor.init();
        
        // Preload für bessere Performance
        NeelixSocial.preloadShareWindows();
        
        // Lazy Load Share Counts (optional)
        if (typeof neelixberlin_ajax !== 'undefined' && neelixberlin_ajax.load_share_counts) {
            SocialExtensions.loadShareCounts();
        }
    });
    
    /**
     * Service Worker Registration (optional)
     */
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(registration => {
                    console.log('SW registered: ', registration);
                })
                .catch(registrationError => {
                    console.log('SW registration failed: ', registrationError);
                });
        });
    }

})(jQuery);