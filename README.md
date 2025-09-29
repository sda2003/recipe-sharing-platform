# RecipeShare Platform

A complete recipe sharing platform built with pure PHP, HTML, CSS, and JavaScript. Features a minimalistic design with beautiful animations and a full-featured social cooking community.

## 🚀 Features

### Core Functionality
- **User Authentication**: Secure login/registration system
- **Recipe Management**: Upload, edit, and manage recipes
- **Recipe Discovery**: Browse, search, and filter recipes
- **Social Features**: Like, comment, and share recipes
- **Live Sessions**: Interactive cooking sessions with community
- **Admin Panel**: Complete content management system
- **User Profiles**: Personal recipe collections and activity

### Design & UI
- **Minimalistic Design**: Clean, modern interface
- **Responsive Layout**: Works perfectly on all devices
- **Smooth Animations**: CSS animations and transitions
- **Interactive Elements**: Hover effects and micro-interactions
- **Auto-sliders**: Dynamic content carousels
- **Form Validation**: Real-time input validation with visual feedback

### Technical Features
- **Database Integration**: MySQL with prepared statements
- **Security**: Password hashing, SQL injection prevention
- **File Upload**: Image handling for recipes
- **AJAX Interactions**: Smooth user interactions
- **Session Management**: Secure user sessions
- **Error Handling**: Comprehensive error management

## 📁 Project Structure

```
recipe-platform/
├── actions/                 # PHP action handlers
│   ├── admin_actions.php
│   ├── create_user.php
│   ├── delete_recipe.php
│   ├── like_recipe.php
│   ├── login_user.php
│   ├── logout.php
│   ├── post_comment.php
│   ├── register_session.php
│   ├── schedule_session.php
│   ├── update_profile.php
│   ├── update_recipe.php
│   └── upload_recipe.php
├── assets/                  # Static assets
│   ├── css/
│   │   └── main.css        # Main stylesheet
│   ├── js/
│   │   └── main.js         # Main JavaScript
│   ├── images/             # Images and icons
│   └── videos/             # Video content
├── config/
│   └── db.php              # Database configuration
├── database/
│   └── schema.sql          # Database schema
├── includes/
│   ├── footer.php          # Footer component
│   ├── functions.php       # Utility functions
│   └── header.php          # Header component
├── pages/                  # Page templates
│   ├── admin_panel.php
│   ├── live_sessions.php
│   ├── login.php
│   ├── profile.php
│   ├── recipe_view.php
│   ├── recipes.php
│   ├── register.php
│   ├── social.php
│   └── upload_recipe.php
├── resources/              # External resources
│   ├── 3js/               # 3D animations and effects
│   ├── chakra-ui-main/    # UI components
│   └── ui-main/           # Additional UI elements
└── index.php              # Homepage
```

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd recipe-platform
   ```

2. **Database Setup**
   - Create a MySQL database named `recipe_platform`
   - Import the schema: `mysql -u username -p recipe_platform < database/schema.sql`

3. **Configuration**
   - Update database credentials in `config/db.php`
   - Ensure proper file permissions for uploads

4. **Web Server Configuration**
   - Point your web server to the `recipe-platform` directory
   - Ensure PHP and MySQL extensions are enabled

5. **Access the Platform**
   - Visit your web server URL
   - Register a new account or use admin credentials:
     - Email: `admin@recipeplatform.com`
     - Password: `admin123`

## 🎨 Design Features

### Color Scheme
- **Primary**: Orange (#ff6b35)
- **Secondary**: Dark Blue (#2c3e50)
- **Accent**: Gold (#f39c12)
- **Background**: Light Gray (#f8f9fa)
- **Text**: Dark Gray (#2c3e50)

### Typography
- **Font Family**: Inter (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700
- **Responsive**: Scales appropriately on all devices

### Animations
- **Fade In**: Scroll-triggered animations
- **Hover Effects**: Smooth transitions on interactive elements
- **Auto Sliders**: Continuous content rotation
- **Form Validation**: Real-time visual feedback

## 🔧 Technical Implementation

### Database Schema
- **Users**: Authentication and profile data
- **Recipes**: Recipe content and metadata
- **Categories**: Recipe categorization
- **Comments**: User interactions and feedback
- **Likes**: Recipe appreciation system
- **Live Sessions**: Interactive cooking sessions
- **Session Participants**: User session registrations

### Security Features
- **Prepared Statements**: SQL injection prevention
- **Password Hashing**: Secure password storage
- **Session Management**: Secure user sessions
- **Input Validation**: Server-side validation
- **File Upload Security**: Type and size restrictions

### Performance Optimizations
- **Lazy Loading**: Images load as needed
- **CSS Minification**: Optimized stylesheets
- **Database Indexing**: Efficient queries
- **Caching**: Session and data caching

## 📱 Responsive Design

The platform is fully responsive with breakpoints at:
- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

### Mobile Features
- Touch-friendly interface
- Optimized navigation
- Swipe gestures for sliders
- Mobile-optimized forms

## 🎯 User Features

### For Regular Users
- Browse and search recipes
- Create and manage recipe collections
- Like and comment on recipes
- Join live cooking sessions
- Follow other users
- Share recipes on social media

### For Administrators
- Approve/reject recipes and comments
- Manage user accounts
- Schedule live sessions
- View platform analytics
- Manage categories
- Moderate content

## 🚀 Live Sessions

Interactive cooking sessions allow users to:
- Register for upcoming sessions
- Cook along with expert chefs
- Ask questions in real-time
- Share their cooking progress
- Connect with other participants

## 🔮 Future Enhancements

Potential features for future development:
- Video recipe uploads
- Recipe rating system
- Advanced search filters
- Recipe collections/folders
- Push notifications
- Mobile app development
- Integration with cooking tools
- Recipe scaling calculator

## 📄 License

This project is open source and available under the MIT License.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📞 Support

For support or questions, please contact the development team or create an issue in the repository.

---

**Built with ❤️ for food lovers everywhere!**
