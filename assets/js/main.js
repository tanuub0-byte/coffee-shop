// AURÉLIA COFFEE LOUNGE - Main JavaScript

// Toastr Configuration
toastr.options = {
    "closeButton": true,
    "progressBar": true,
    "positionClass": "toast-top-right",
    "timeOut": "3000"
};

// Navbar Scroll Effect
$(window).scroll(function() {
    if ($(window).scrollTop() > 100) {
        $('#mainNav').removeClass('transparent');
    } else {
        if ($('body').hasClass('home-page')) {
            $('#mainNav').addClass('transparent');
        }
    }
});

// Initialize navbar transparency on home page
$(document).ready(function() {
    if ($('body').hasClass('home-page') && $(window).scrollTop() < 100) {
        $('#mainNav').addClass('transparent');
    }
});

// Theme Toggle
function toggleTheme() {
    $('body').toggleClass('dark-mode');
    const isDark = $('body').hasClass('dark-mode');
    
    // Save preference
    $.ajax({
        url: 'ajax/theme.php',
        method: 'POST',
        data: { theme: isDark ? 'dark' : 'light' }
    });
    
    // Update icon
    $('.theme-toggle i').toggleClass('fa-moon fa-sun');
}

// Add to Cart with CSRF
function addToCart(productId, quantity = 1) {
    fetch('ajax/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'add',
            product_id: productId,
            quantity: quantity,
            csrf_token: getCSRFToken()
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            toastr.success(data.message);
            updateCartCount(data.count);
        } else {
            toastr.error(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('An error occurred. Please try again.');
    });
}

// Get CSRF Token from meta tag or generate
function getCSRFToken() {
    // Try to get from meta tag first
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    if(metaToken) {
        return metaToken.getAttribute('content');
    }
    
    // Fallback: get from PHP session via hidden input or data attribute
    const tokenInput = document.querySelector('input[name="csrf_token"]');
    if(tokenInput) {
        return tokenInput.value;
    }
    
    // Last resort: get from body data attribute
    return document.body.getAttribute('data-csrf-token') || '';
}

// Update Cart Count
function updateCartCount(count) {
    if(count !== undefined) {
        // Use provided count
        const badge = $('.cart-count-badge');
        if(count > 0) {
            if(badge.length) {
                badge.text(count).show();
            } else {
                $('.nav-link[href*="cart.php"] i').after('<span class="cart-badge cart-count-badge">' + count + '</span>');
            }
        } else {
            badge.hide();
        }
    } else {
        // Fetch count from server
        $.ajax({
            url: 'ajax/cart.php',
            method: 'POST',
            data: { action: 'count' },
            success: function(response) {
                const data = JSON.parse(response);
                updateCartCount(data.count);
            }
        });
    }
}

// Remove from Cart with CSRF
function removeFromCart(productId) {
    if(confirm('Remove this item from cart?')) {
        fetch('ajax/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'remove',
                product_id: productId,
                csrf_token: getCSRFToken()
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                toastr.success(data.message);
                location.reload();
            } else {
                toastr.error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error('An error occurred. Please try again.');
        });
    }
}

// Update Cart Quantity with CSRF
function updateCartQuantity(productId, quantity) {
    fetch('ajax/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'update',
            product_id: productId,
            quantity: quantity,
            csrf_token: getCSRFToken()
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            location.reload();
        } else {
            toastr.error(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        toastr.error('An error occurred. Please try again.');
    });
}

// Apply Coupon
function applyCoupon() {
    const code = $('#couponCode').val();
    
    if(!code) {
        toastr.error('Please enter a coupon code');
        return;
    }
    
    $.ajax({
        url: 'ajax/coupon.php',
        method: 'POST',
        data: { code: code },
        success: function(response) {
            const data = JSON.parse(response);
            if(data.success) {
                toastr.success(data.message);
                location.reload();
            } else {
                toastr.error(data.message);
            }
        }
    });
}

// Quick View Product
function quickView(productId) {
    $.ajax({
        url: 'ajax/product-quick-view.php',
        method: 'POST',
        data: { product_id: productId },
        success: function(response) {
            $('#quickViewModal .modal-body').html(response);
            $('#quickViewModal').modal('show');
        }
    });
}

// Add to Wishlist with Toggle, CSRF, and Animation
function addToWishlist(productId, buttonElement) {
    const heartBtn = buttonElement || document.querySelector(`[data-wishlist-id="${productId}"]`);
    
    fetch('ajax/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'toggle',
            product_id: productId,
            csrf_token: getCSRFToken()
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Show toast notification
            if(data.status === 'added') {
                showToast('Added to wishlist', 'success');
            } else {
                showToast('Removed from wishlist', 'info');
            }
            
            // Update wishlist count
            updateWishlistCount(data.count);
            
            // Animate heart icon
            if(heartBtn) {
                animateHeart(heartBtn, data.in_wishlist);
            }
            
            // Update all heart buttons for this product
            document.querySelectorAll(`[data-wishlist-id="${productId}"]`).forEach(btn => {
                animateHeart(btn, data.in_wishlist);
            });
        } else {
            if(data.login_required) {
                showToast('Please login to use wishlist', 'error');
                setTimeout(() => {
                    window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname);
                }, 1500);
            } else {
                showToast(data.message, 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred. Please try again.', 'error');
    });
}

// Animate heart icon
function animateHeart(button, isActive) {
    const icon = button.querySelector('i') || button;
    
    // Add animation class
    button.classList.add('heart-beat');
    
    // Update state
    if(isActive) {
        button.classList.add('active');
        icon.classList.remove('far');
        icon.classList.add('fas');
    } else {
        button.classList.remove('active');
        icon.classList.remove('fas');
        icon.classList.add('far');
    }
    
    // Remove animation class after animation completes
    setTimeout(() => {
        button.classList.remove('heart-beat');
    }, 600);
}

// Show toast notification
function showToast(message, type = 'success') {
    if(typeof toastr !== 'undefined') {
        toastr[type](message);
    } else {
        // Fallback to alert if toastr not available
        alert(message);
    }
}

// Update Wishlist Count
function updateWishlistCount(count) {
    if(count !== undefined) {
        // Use provided count
        const badge = $('.wishlist-badge');
        if(count > 0) {
            if(badge.length) {
                badge.text(count).show();
            } else {
                $('.nav-link[href*="wishlist"] i').after('<span class="cart-badge wishlist-badge">' + count + '</span>');
            }
        } else {
            badge.hide();
        }
    } else {
        // Fetch count from server
        $.ajax({
            url: 'ajax/wishlist.php',
            method: 'POST',
            data: { action: 'count' },
            success: function(response) {
                const data = JSON.parse(response);
                updateWishlistCount(data.count);
            }
        });
    }
}

// Product Image Zoom
$(document).ready(function() {
    $('.product-image-main').on('mouseenter', function() {
        $(this).css('cursor', 'zoom-in');
    });
    
    $('.product-image-main').on('click', function() {
        const imgSrc = $(this).attr('src');
        $('#imageZoomModal img').attr('src', imgSrc);
        $('#imageZoomModal').modal('show');
    });
});

// Product Image Gallery
function changeProductImage(imageSrc) {
    $('.product-image-main').attr('src', imageSrc);
}

// Filter Products
$('#priceFilter, #categoryFilter, #sortFilter').on('change', function() {
    $('#filterForm').submit();
});

// Search Products
$('#searchForm').on('submit', function(e) {
    e.preventDefault();
    const query = $('#searchInput').val();
    window.location.href = 'shop.php?search=' + encodeURIComponent(query);
});

// Smooth Scroll
$('a[href^="#"]').on('click', function(e) {
    e.preventDefault();
    const target = $(this.getAttribute('href'));
    if(target.length) {
        $('html, body').stop().animate({
            scrollTop: target.offset().top - 80
        }, 1000);
    }
});

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if(!form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

// Image Preview
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#' + previewId).attr('src', e.target.result).show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Animate on Scroll
$(window).on('scroll', function() {
    $('.fade-in-scroll').each(function() {
        const elementTop = $(this).offset().top;
        const viewportBottom = $(window).scrollTop() + $(window).height();
        
        if(viewportBottom > elementTop + 100) {
            $(this).addClass('fade-in');
        }
    });
});

// Initialize on page load
$(document).ready(function() {
    updateCartCount();
    updateWishlistCount();
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Quantity Selector
$('.quantity-btn').on('click', function() {
    const input = $(this).siblings('input');
    let value = parseInt(input.val());
    
    if($(this).hasClass('quantity-plus')) {
        value++;
    } else if($(this).hasClass('quantity-minus') && value > 1) {
        value--;
    }
    
    input.val(value);
});

// Star Rating
$('.star-rating .star').on('click', function() {
    const rating = $(this).data('rating');
    $('#ratingInput').val(rating);
    
    $(this).siblings().removeClass('active');
    $(this).addClass('active').prevAll().addClass('active');
});

// Loading Overlay
function showLoading() {
    $('body').append('<div class="loading-overlay"><div class="loading-spinner"></div></div>');
}

function hideLoading() {
    $('.loading-overlay').remove();
}

// Payment Method Selection
$('input[name="payment_method"]').on('change', function() {
    $('.payment-details').hide();
    $('#' + $(this).val() + '-details').show();
});


// ========================================
// HERO SLIDESHOW FUNCTIONALITY
// ========================================
let currentSlide = 0;
let slideInterval;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');

// Initialize slideshow
function initSlideshow() {
    if (slides.length === 0) return;
    
    showSlide(currentSlide);
    startAutoSlide();
    
    // Pause on hover
    const slideshowContainer = document.querySelector('.slideshow-container');
    if (slideshowContainer) {
        slideshowContainer.addEventListener('mouseenter', stopAutoSlide);
        slideshowContainer.addEventListener('mouseleave', startAutoSlide);
    }
}

// Show specific slide
function showSlide(index) {
    // Wrap around
    if (index >= slides.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = slides.length - 1;
    } else {
        currentSlide = index;
    }
    
    // Hide all slides
    slides.forEach(slide => {
        slide.classList.remove('active');
    });
    
    // Remove active from all indicators
    indicators.forEach(indicator => {
        indicator.classList.remove('active');
    });
    
    // Show current slide
    if (slides[currentSlide]) {
        slides[currentSlide].classList.add('active');
    }
    
    // Activate current indicator
    if (indicators[currentSlide]) {
        indicators[currentSlide].classList.add('active');
    }
}

// Change slide (next/prev)
function changeSlide(direction) {
    showSlide(currentSlide + direction);
    resetAutoSlide();
}

// Go to specific slide
function goToSlide(index) {
    showSlide(index);
    resetAutoSlide();
}

// Auto slide functionality
function startAutoSlide() {
    slideInterval = setInterval(() => {
        showSlide(currentSlide + 1);
    }, 6000); // Change slide every 6 seconds
}

function stopAutoSlide() {
    clearInterval(slideInterval);
}

function resetAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initSlideshow();
    
    // Newsletter form submission
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('ajax/newsletter.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Thank you for subscribing!', 'success');
                    newsletterForm.reset();
                } else {
                    showToast(data.message || 'Subscription failed. Please try again.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            });
        });
    }
});

// Keyboard navigation for slideshow
document.addEventListener('keydown', function(e) {
    if (slides.length === 0) return;
    
    if (e.key === 'ArrowLeft') {
        changeSlide(-1);
    } else if (e.key === 'ArrowRight') {
        changeSlide(1);
    }
});

// Touch/Swipe support for mobile
let touchStartX = 0;
let touchEndX = 0;

document.addEventListener('touchstart', function(e) {
    touchStartX = e.changedTouches[0].screenX;
}, false);

document.addEventListener('touchend', function(e) {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
}, false);

function handleSwipe() {
    if (slides.length === 0) return;
    
    const swipeThreshold = 50;
    const diff = touchStartX - touchEndX;
    
    if (Math.abs(diff) > swipeThreshold) {
        if (diff > 0) {
            // Swipe left - next slide
            changeSlide(1);
        } else {
            // Swipe right - previous slide
            changeSlide(-1);
        }
    }
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && href.length > 1) {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});

// Lazy load images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}
