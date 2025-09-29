<?php
$page_title = "Live Sessions";
$page_description = "Join live cooking sessions and learn from expert chefs";
require_once '../config/db.php';
include '../includes/header.php';

// Get upcoming sessions
$sessions_query = "SELECT ls.*, r.title as recipe_title, u.full_name as host_name, u.username as host_username 
                   FROM live_sessions ls 
                   LEFT JOIN recipes r ON ls.recipe_id = r.id 
                   LEFT JOIN users u ON ls.host_id = u.id 
                   WHERE ls.status IN ('scheduled', 'live') 
                   ORDER BY ls.scheduled_time ASC";
$sessions_result = mysqli_query($conn, $sessions_query);

// Get user's registered sessions if logged in
$user_sessions = [];
if ($current_user) {
    $user_sessions_query = "SELECT session_id FROM session_participants WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $user_sessions_query);
    mysqli_stmt_bind_param($stmt, "i", $current_user['id']);
    mysqli_stmt_execute($stmt);
    $user_sessions_result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($user_sessions_result)) {
        $user_sessions[] = $row['session_id'];
    }
}
?>

<div class="container">
    <div class="sessions-header">
        <h1>Live Cooking Sessions</h1>
        <p>Join interactive cooking sessions with expert chefs and fellow food enthusiasts</p>
        <?php if ($current_user): ?>
            <a href="pages/schedule_session.php" class="btn btn-primary">Host a Session</a>
        <?php endif; ?>
    </div>
    
    <!-- Featured Session -->
    <div class="featured-session">
        <div class="session-hero">
            <div class="session-content">
                <div class="session-badge">🔴 LIVE NOW</div>
                <h2>Italian Pasta Masterclass</h2>
                <p>Learn to make authentic Italian pasta from scratch with Chef Maria. Join us for an interactive cooking experience!</p>
                <div class="session-meta">
                    <span>👨‍🍳 Hosted by Chef Maria</span>
                    <span>👥 25 participants</span>
                    <span>⏱️ 60 minutes</span>
                </div>
                <div class="session-actions">
                    <a href="#" class="btn btn-primary">Join Live Session</a>
                    <button class="btn btn-secondary">🔔 Get Notified</button>
                </div>
            </div>
            <div class="session-video">
                <div class="video-placeholder">
                    <div class="play-button">▶️</div>
                    <p>Live Video Stream</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Upcoming Sessions -->
    <div class="sessions-section">
        <h2>Upcoming Sessions</h2>
        <div class="sessions-grid">
            <?php while ($session = mysqli_fetch_assoc($sessions_result)): ?>
                <div class="session-card fade-in">
                    <div class="session-image">
                        <img src="<?php echo $session['recipe_title'] ? '../assets/images/placeholder-recipe.jpg' : '../assets/images/placeholder-session.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($session['title']); ?>">
                        <div class="session-status <?php echo strtolower($session['status']); ?>">
                            <?php echo ucfirst($session['status']); ?>
                        </div>
                    </div>
                    
                    <div class="session-info">
                        <h3><?php echo htmlspecialchars($session['title']); ?></h3>
                        <p><?php echo htmlspecialchars($session['description']); ?></p>
                        
                        <div class="session-details">
                            <div class="detail-item">
                                <span class="detail-icon">👨‍🍳</span>
                                <span><?php echo htmlspecialchars($session['host_name']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">📅</span>
                                <span><?php echo date('M j, Y g:i A', strtotime($session['scheduled_time'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">⏱️</span>
                                <span><?php echo $session['duration']; ?> minutes</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-icon">👥</span>
                                <span><?php echo $session['max_participants']; ?> max participants</span>
                            </div>
                        </div>
                        
                        <div class="session-actions">
                            <?php if (in_array($session['id'], $user_sessions)): ?>
                                <span class="btn btn-success">✅ Registered</span>
                            <?php elseif ($session['status'] === 'scheduled'): ?>
                                <button class="btn btn-primary" onclick="registerSession(<?php echo $session['id']; ?>)">
                                    Register
                                </button>
                            <?php elseif ($session['status'] === 'live'): ?>
                                <a href="#" class="btn btn-primary">Join Now</a>
                            <?php endif; ?>
                            <button class="btn btn-secondary" onclick="shareSession(<?php echo $session['id']; ?>)">
                                📤 Share
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            
            <!-- Sample sessions for demo -->
            <div class="session-card fade-in">
                <div class="session-image">
                    <img src="../assets/images/placeholder-recipe.jpg" alt="Asian Fusion Cooking">
                    <div class="session-status scheduled">Scheduled</div>
                </div>
                <div class="session-info">
                    <h3>Asian Fusion Cooking</h3>
                    <p>Explore the flavors of Asia with modern cooking techniques and traditional ingredients.</p>
                    <div class="session-details">
                        <div class="detail-item">
                            <span class="detail-icon">👨‍🍳</span>
                            <span>Chef David</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📅</span>
                            <span>Tomorrow, 6:00 PM</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">⏱️</span>
                            <span>45 minutes</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">👥</span>
                            <span>30 max participants</span>
                        </div>
                    </div>
                    <div class="session-actions">
                        <button class="btn btn-primary" onclick="registerSession(2)">Register</button>
                        <button class="btn btn-secondary" onclick="shareSession(2)">📤 Share</button>
                    </div>
                </div>
            </div>
            
            <div class="session-card fade-in">
                <div class="session-image">
                    <img src="../assets/images/placeholder-recipe.jpg" alt="Baking Basics Workshop">
                    <div class="session-status scheduled">Scheduled</div>
                </div>
                <div class="session-info">
                    <h3>Baking Basics Workshop</h3>
                    <p>Master the fundamentals of baking with step-by-step guidance and professional tips.</p>
                    <div class="session-details">
                        <div class="detail-item">
                            <span class="detail-icon">👨‍🍳</span>
                            <span>Chef Sarah</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📅</span>
                            <span>This Weekend</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">⏱️</span>
                            <span>90 minutes</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">👥</span>
                            <span>20 max participants</span>
                        </div>
                    </div>
                    <div class="session-actions">
                        <button class="btn btn-primary" onclick="registerSession(3)">Register</button>
                        <button class="btn btn-secondary" onclick="shareSession(3)">📤 Share</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- How It Works Section -->
    <div class="how-it-works">
        <h2>How Live Sessions Work</h2>
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-number">1</div>
                <h3>Register</h3>
                <p>Sign up for upcoming sessions that interest you</p>
            </div>
            <div class="step-item">
                <div class="step-number">2</div>
                <h3>Prepare</h3>
                <p>Get your ingredients ready before the session starts</p>
            </div>
            <div class="step-item">
                <div class="step-number">3</div>
                <h3>Cook Together</h3>
                <p>Follow along with the chef in real-time</p>
            </div>
            <div class="step-item">
                <div class="step-number">4</div>
                <h3>Ask Questions</h3>
                <p>Interact with the chef and other participants</p>
            </div>
        </div>
    </div>
</div>

<!-- Live Sessions Page Specific Styles -->
<link rel="stylesheet" href="../styles/live_sessions.css">

<script>
function registerSession(sessionId) {
    <?php if (!$current_user): ?>
        alert('Please login to register for sessions');
        window.location.href = 'login.php';
        return;
    <?php endif; ?>
    
    if (confirm('Register for this cooking session?')) {
        fetch('../actions/register_session.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                session_id: sessionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Successfully registered for the session!');
                location.reload();
            } else {
                alert(data.message || 'Error registering for session');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error registering for session');
        });
    }
}

function shareSession(sessionId) {
    if (navigator.share) {
        navigator.share({
            title: 'Join this cooking session!',
            text: 'Check out this live cooking session on RecipeShare',
            url: window.location.href
        });
    } else {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Session link copied to clipboard!');
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>
