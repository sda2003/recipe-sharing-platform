// Recipe Sharing Platform - Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all components
    initScrollAnimations();
    initFormValidation();
    initAutoSlider();
    initLikeButtons();
    initMobileMenu();
    
    // Scroll animations
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        
        // Observe all elements with fade-in class
        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    }
    
    // Form validation
    function initFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, textarea');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            inputs.forEach(input => {
                input.addEventListener('blur', validateField);
                input.addEventListener('input', validateField);
            });
            
            function validateField(e) {
                const field = e.target;
                const isValid = field.checkValidity();
                
                if (field.value.trim() !== '') {
                    field.classList.toggle('valid', isValid);
                    field.classList.toggle('invalid', !isValid);
                }
                
                // Enable/disable submit button based on form validity
                if (submitBtn) {
                    const allValid = Array.from(inputs).every(input => 
                        input.checkValidity() || input.value.trim() === ''
                    );
                    submitBtn.disabled = !allValid;
                }
            }
        });
    }
    
    // Auto slider functionality
    function initAutoSlider() {
        const sliders = document.querySelectorAll('.auto-slider');
        
        sliders.forEach(slider => {
            const list = slider.querySelector('.slider-list');
            const items = slider.querySelectorAll('.slider-item');
            
            if (items.length === 0) return;
            
            // Clone items for seamless loop
            items.forEach(item => {
                const clone = item.cloneNode(true);
                list.appendChild(clone);
            });
            
            // Pause on hover
            slider.addEventListener('mouseenter', () => {
                list.style.animationPlayState = 'paused';
            });
            
            slider.addEventListener('mouseleave', () => {
                list.style.animationPlayState = 'running';
            });
        });
    }
    
    // Like button functionality
    function initLikeButtons() {
        const likeButtons = document.querySelectorAll('.like-btn');
        
        likeButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const recipeId = this.dataset.recipeId;
                const isLiked = this.classList.contains('liked');
                
                // Toggle visual state immediately
                this.classList.toggle('liked');
                
                // Update like count
                const countEl = this.querySelector('.like-count');
                if (countEl) {
                    const currentCount = parseInt(countEl.textContent);
                    countEl.textContent = isLiked ? currentCount - 1 : currentCount + 1;
                }
                
                // Send AJAX request
                fetch('actions/like_recipe.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        recipe_id: recipeId,
                        action: isLiked ? 'unlike' : 'like'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        // Revert changes on error
                        this.classList.toggle('liked');
                        if (countEl) {
                            const currentCount = parseInt(countEl.textContent);
                            countEl.textContent = isLiked ? currentCount + 1 : currentCount - 1;
                        }
                        showAlert('Error updating like status', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Revert changes on error
                    this.classList.toggle('liked');
                    if (countEl) {
                        const currentCount = parseInt(countEl.textContent);
                        countEl.textContent = isLiked ? currentCount + 1 : currentCount - 1;
                    }
                    showAlert('Error updating like status', 'error');
                });
            });
        });
    }
    
    // Mobile menu functionality
    function initMobileMenu() {
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const navMenu = document.querySelector('.nav-menu');
        
        if (mobileMenuBtn && navMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.classList.toggle('active');
            });
            
            // Close menu when clicking on a link
            navMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navMenu.classList.remove('active');
                    mobileMenuBtn.classList.remove('active');
                });
            });
        }
    }
    
    // Utility function to show alerts
    function showAlert(message, type = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.textContent = message;
        
        // Insert at the top of the page
        const container = document.querySelector('.container') || document.body;
        container.insertBefore(alertDiv, container.firstChild);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
    
    // Image lazy loading
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // Search functionality
    function initSearch() {
        const searchInput = document.querySelector('#search-input');
        const searchResults = document.querySelector('#search-results');
        
        if (searchInput && searchResults) {
            let searchTimeout;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();
                
                if (query.length < 2) {
                    searchResults.style.display = 'none';
                    return;
                }
                
                searchTimeout = setTimeout(() => {
                    performSearch(query);
                }, 300);
            });
            
            function performSearch(query) {
                fetch(`actions/search.php?q=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        displaySearchResults(data.results);
                    })
                    .catch(error => {
                        console.error('Search error:', error);
                    });
            }
            
            function displaySearchResults(results) {
                if (results.length === 0) {
                    searchResults.innerHTML = '<p>No recipes found</p>';
                } else {
                    searchResults.innerHTML = results.map(recipe => `
                        <div class="search-result-item">
                            <img src="${recipe.featured_image}" alt="${recipe.title}">
                            <div>
                                <h4>${recipe.title}</h4>
                                <p>${recipe.description}</p>
                            </div>
                        </div>
                    `).join('');
                }
                searchResults.style.display = 'block';
            }
        }
    }
    
    // Recipe rating system
    function initRating() {
        const ratingStars = document.querySelectorAll('.rating-star');
        
        ratingStars.forEach((star, index) => {
            star.addEventListener('click', function() {
                const rating = index + 1;
                const recipeId = this.dataset.recipeId;
                
                // Update visual state
                ratingStars.forEach((s, i) => {
                    s.classList.toggle('active', i < rating);
                });
                
                // Send rating to server
                fetch('actions/rate_recipe.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        recipe_id: recipeId,
                        rating: rating
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert('Rating saved successfully!', 'success');
                    } else {
                        showAlert('Error saving rating', 'error');
                    }
                })
                .catch(error => {
                    console.error('Rating error:', error);
                    showAlert('Error saving rating', 'error');
                });
            });
            
            star.addEventListener('mouseenter', function() {
                const hoverRating = index + 1;
                ratingStars.forEach((s, i) => {
                    s.classList.toggle('hover', i < hoverRating);
                });
            });
        });
        
        // Remove hover effect when mouse leaves
        document.querySelector('.rating-container')?.addEventListener('mouseleave', function() {
            ratingStars.forEach(star => star.classList.remove('hover'));
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Initialize additional features
    initLazyLoading();
    initSearch();
    initRating();
});

// Global functions for use in PHP templates
window.showAlert = function(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
};

window.confirmDelete = function(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
};
