    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>RecipeShare</h3>
                    <p>Connecting food lovers worldwide through the joy of cooking and sharing amazing recipes.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">📘</a>
                        <a href="#" aria-label="Twitter">🐦</a>
                        <a href="#" aria-label="Instagram">📷</a>
                        <a href="#" aria-label="YouTube">📺</a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="pages/recipes.php">Browse Recipes</a></li>
                        <li><a href="pages/upload_recipe.php">Share Recipe</a></li>
                        <li><a href="pages/live_sessions.php">Live Sessions</a></li>
                        <li><a href="pages/social.php">Community</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Categories</h3>
                    <ul>
                        <li><a href="pages/recipes.php?category=breakfast">Breakfast</a></li>
                        <li><a href="pages/recipes.php?category=lunch">Lunch</a></li>
                        <li><a href="pages/recipes.php?category=dinner">Dinner</a></li>
                        <li><a href="pages/recipes.php?category=desserts">Desserts</a></li>
                        <li><a href="pages/recipes.php?category=vegetarian">Vegetarian</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="mailto:support@recipeshare.com">Contact Us</a></li>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Report Issue</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> RecipeShare. All rights reserved. Made with ❤️ for food lovers.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js_file): ?>
            <script src="<?php echo $js_file; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

